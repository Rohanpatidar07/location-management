<?php

namespace App\Models;

use CodeIgniter\Model;

class StateModel extends Model
{
    protected $table            = 'states';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;

    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;

    protected $allowedFields    = ['country_id', 'name', 'code', 'created_at', 'updated_at'];

    protected $useTimestamps    = true;
    protected $dateFormat       = 'datetime';
    protected $createdField     = 'created_at';
    protected $updatedField     = 'updated_at';

    protected $validationRules = [
        'country_id' => 'required|integer',
        'name'       => 'required|min_length[2]|max_length[100]',
        'code'       => 'required|min_length[2]|max_length[10]',
    ];

    protected $validationMessages = [
        'country_id' => [
            'required' => 'Country is required for state',
        ],
        'name' => [
            'required' => 'State name is required',
        ],
    ];

    public function getStatesByCountry($country_id)
    {
        return $this->where('country_id', $country_id)
                    ->orderBy('name', 'ASC')
                    ->findAll();
    }

    public function getWithCountry()
    {
        return $this->select('states.*, countries.name AS country_name')
                    ->join('countries', 'countries.id = states.country_id')
                    ->orderBy('states.name', 'ASC')
                    ->findAll();
    }
}
