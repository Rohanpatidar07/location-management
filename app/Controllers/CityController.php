<?php

namespace App\Controllers;

use App\Models\CityModel;
use App\Models\StateModel;
use App\Models\CountryModel;
use CodeIgniter\Controller;
use CodeIgniter\HTTP\ResponseInterface;

class CityController extends Controller
{
    protected $cityModel;
    protected $stateModel;
    protected $countryModel;
    protected $helpers = ['form', 'url'];

    public function __construct()
    {
        $this->cityModel = new CityModel();
        $this->stateModel = new StateModel();
        $this->countryModel = new CountryModel();
    }

    public function index()
    {
        $data['countries'] = $this->countryModel->getAllCountries();
        return view('cities/index', $data);
    }

    public function getStatesByCountry($country_id)
    {
        $states = $this->stateModel->getStatesByCountry($country_id);
        return $this->response->setJSON($states);
    }

    public function store()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Invalid request']);
        }

        $id = $this->request->getPost('id');

        $rules = [
            'state_id' => 'required|integer',
            'name' => 'required|min_length[2]|max_length[100]',
            'population' => 'permit_empty|integer',
            'is_active' => 'permit_empty|in_list[0,1]',
        ];

        if (!$this->validate($rules)) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Validation failed',
                'errors' => $this->validator ? $this->validator->getErrors() : []
            ]);
        }

        $stateId = $this->request->getPost('state_id');
        $cityName = $this->request->getPost('name');

        $existingCity = $this->cityModel
            ->where('state_id', $stateId)
            ->where('name', $cityName)
            ->first();

        if ($existingCity && (!$id || $existingCity['id'] != $id)) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'City with this name already exists in the selected state'
            ]);
        }

        $data = [
            'state_id' => $stateId,
            'name' => $cityName,
            'population' => $this->request->getPost('population') ? (int)$this->request->getPost('population') : null,
            'is_active' => $this->request->getPost('is_active') ? 1 : 0,
        ];

        try {
            if ($id) {
                $this->cityModel->update($id, $data);
                return $this->response->setJSON(['status' => 'success', 'message' => 'City updated successfully']);
            } else {
                $this->cityModel->insert($data);
                return $this->response->setJSON(['status' => 'success', 'message' => 'City added successfully']);
            }
        } catch (\Exception $e) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Database error: ' . $e->getMessage()
            ]);
        }
    }

    public function fetchAll()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Invalid request']);
        }

        $draw = $this->request->getPost('draw') ?? 1;
        $start = $this->request->getPost('start') ?? 0;
        $length = $this->request->getPost('length') ?? 10;
        $searchValue = $this->request->getPost('search')['value'] ?? '';
        $orderColumn = $this->request->getPost('order')[0]['column'] ?? 0;
        $orderDir = $this->request->getPost('order')[0]['dir'] ?? 'asc';
        
        $countryFilter = $this->request->getPost('country_filter') ?? '';
        $stateFilter = $this->request->getPost('state_filter') ?? '';

        $columns = ['cities.id', 'countries.name', 'states.name', 'cities.name', 'cities.population', 'cities.is_active'];
        $orderBy = $columns[$orderColumn] ?? 'cities.id';
        $orderDir = strtoupper($orderDir) === 'DESC' ? 'DESC' : 'ASC';

        $db = \Config\Database::connect();
        
        $builderTotal = $db->table('cities')
            ->select('cities.id')
            ->join('states', 'states.id = cities.state_id')
            ->join('countries', 'countries.id = states.country_id');
        
        $totalRecords = $builderTotal->countAllResults(false);

        $builder = $db->table('cities')
            ->select('cities.*, states.name AS state_name, states.country_id, countries.name AS country_name')
            ->join('states', 'states.id = cities.state_id')
            ->join('countries', 'countries.id = states.country_id');

        if (!empty($countryFilter)) {
            $builder->where('countries.id', $countryFilter);
        }
        if (!empty($stateFilter)) {
            $builder->where('states.id', $stateFilter);
        }

        if (!empty($searchValue)) {
            $builder->groupStart()
                ->like('cities.name', $searchValue)
                ->orLike('states.name', $searchValue)
                ->orLike('countries.name', $searchValue)
                ->orLike('cities.population', $searchValue)
                ->groupEnd();
        }

        $filteredRecords = $builder->countAllResults(false);

        $builder->orderBy($orderBy, $orderDir);
        if ($length > 0) {
            $builder->limit($length, $start);
        }

        $cities = $builder->get()->getResultArray();

        $data = [];
        foreach ($cities as $city) {
            $data[] = [
                'id' => $city['id'],
                'country_name' => $city['country_name'] ?? '',
                'state_name' => $city['state_name'] ?? '',
                'name' => $city['name'],
                'population' => $city['population'] ?? 0,
                'is_active' => $city['is_active'],
                'state_id' => $city['state_id'],
            ];
        }

        return $this->response->setJSON([
            'draw' => (int)$draw,
            'recordsTotal' => $totalRecords,
            'recordsFiltered' => $filteredRecords,
            'data' => $data
        ]);
    }

    public function edit($id)
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Invalid request']);
        }

        $city = $this->cityModel->find($id);
        if (!$city) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'City not found']);
        }

        $state = $this->stateModel->find($city['state_id']);
        if ($state) {
            $city['country_id'] = $state['country_id'];
        }

        return $this->response->setJSON(['status' => 'success', 'data' => $city]);
    }

    public function delete($id)
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Invalid request']);
        }

        $city = $this->cityModel->find($id);
        if (!$city) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'City not found']);
        }

        try {
            $this->cityModel->delete($id);
            return $this->response->setJSON(['status' => 'success', 'message' => 'City deleted successfully']);
        } catch (\Exception $e) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Error deleting city: ' . $e->getMessage()
            ]);
        }
    }
}