<?php

namespace App\Models;

use CodeIgniter\Model;

class CountryModel extends Model
{
    protected $table            = 'countries';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;

    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;

    protected $allowedFields    = ['name', 'code', 'created_at', 'updated_at'];

    protected $useTimestamps    = true;
    protected $dateFormat       = 'datetime';
    protected $createdField     = 'created_at';
    protected $updatedField     = 'updated_at';

    protected $validationRules = [
        'name' => 'required|min_length[2]|max_length[100]',
        'code' => 'required|min_length[2]|max_length[10]',
    ];

    protected $validationMessages = [
        'name' => [
            'required' => 'Country name is required',
        ],
        'code' => [
            'required' => 'Country code is required',
        ],
    ];

    public function getAllCountries()
    {
        return $this->orderBy('name', 'ASC')->findAll();
    }
}
