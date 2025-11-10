<?php

namespace App\Models;

use CodeIgniter\Model;

class CityModel extends Model
{
    protected $table            = 'cities';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;

    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;

    protected $allowedFields    = ['state_id', 'name', 'population', 'is_active', 'created_at', 'updated_at'];

    protected $useTimestamps    = true;
    protected $dateFormat       = 'datetime';
    protected $createdField     = 'created_at';
    protected $updatedField     = 'updated_at';

    protected $validationRules = [
        'state_id'    => 'required|integer',
        'name'        => 'required|min_length[2]|max_length[100]',
        'population'  => 'permit_empty|integer',
        'is_active'   => 'permit_empty|in_list[0,1]',
    ];

    protected $validationMessages = [
        'name' => [
            'required' => 'City name is required',
        ],
    ];

    public function getWithRelations()
    {
        return $this->select('cities.*, states.name AS state_name, countries.name AS country_name')
                    ->join('states', 'states.id = cities.state_id')
                    ->join('countries', 'countries.id = states.country_id');
    }

    public function getCitiesByState($state_id)
    {
        return $this->where('state_id', $state_id)
                    ->where('is_active', 1)
                    ->findAll();
    }
}
