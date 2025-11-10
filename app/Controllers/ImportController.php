<?php

namespace App\Controllers;

use App\Models\CountryModel;
use App\Models\StateModel;
use App\Models\CityModel;
use CodeIgniter\Controller;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use CodeIgniter\Database\Exceptions\DataException;

class ImportController extends Controller
{
    protected $countryModel;
    protected $stateModel;
    protected $cityModel;

    public function __construct()
    {
        $this->countryModel = new CountryModel();
        $this->stateModel   = new StateModel();
        $this->cityModel    = new CityModel();
        helper(['form', 'url']);
    }

    public function index()
    {
        return view('import/index');
    }

    public function downloadSample()
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Set headers
        $headers = ['Country', 'Country Code', 'State', 'State Code', 'City', 'Population', 'Active (Yes/No)'];
        $sheet->fromArray($headers, null, 'A1');

        // Sample data
        $sampleData = [
            ['United States', 'US', 'California', 'CA', 'Los Angeles', '3971883', 'Yes'],
            ['United States', 'US', 'California', 'CA', 'San Francisco', '873965', 'Yes'],
            ['United States', 'US', 'New York', 'NY', 'New York City', '8336817', 'Yes'],
            ['United States', 'US', 'Texas', 'TX', 'Houston', '2320268', 'Yes'],
            ['United States', 'US', 'Texas', 'TX', 'Dallas', '1343573', 'Yes'],
            ['United Kingdom', 'UK', 'England', 'ENG', 'London', '8982000', 'Yes'],
            ['United Kingdom', 'UK', 'England', 'ENG', 'Manchester', '547627', 'Yes'],
            ['United Kingdom', 'UK', 'Scotland', 'SCT', 'Edinburgh', '506520', 'Yes'],
            ['Canada', 'CA', 'Ontario', 'ON', 'Toronto', '2930000', 'Yes'],
            ['Canada', 'CA', 'Quebec', 'QC', 'Montreal', '1780000', 'Yes'],
            ['India', 'IN', 'Maharashtra', 'MH', 'Mumbai', '12442373', 'Yes'],
            ['India', 'IN', 'Maharashtra', 'MH', 'Pune', '3124458', 'Yes'],
            ['India', 'IN', 'Delhi', 'DL', 'New Delhi', '11034555', 'Yes'],
        ];

        $sheet->fromArray($sampleData, null, 'A2');

        // Style header row
        $sheet->getStyle('A1:G1')->getFont()->setBold(true);
        $sheet->getStyle('A1:G1')->getFill()
            ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
            ->getStartColor()->setARGB('FFE0E0E0');

        // Auto-size columns
        foreach (range('A', 'G') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        $filename = 'sample_locations.xlsx';
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');

        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit;
    }

    public function upload()
    {
        $validation = \Config\Services::validation();
        $validation->setRules([
            'excel_file' => [
                'label' => 'Excel File',
                'rules' => 'uploaded[excel_file]|ext_in[excel_file,xlsx,xls]|max_size[excel_file,5120]',
                'errors' => [
                    'uploaded' => 'Please select an Excel file to upload.',
                    'ext_in' => 'Only .xlsx and .xls files are allowed.',
                    'max_size' => 'File size must be less than 5MB.'
                ]
            ]
        ]);

        if (!$validation->run($this->request->getPost())) {
            return redirect()->back()->with('error', implode('<br>', $validation->getErrors()));
        }

        $file = $this->request->getFile('excel_file');
        if (!$file->isValid()) {
            return redirect()->back()->with('error', 'Invalid file uploaded!');
        }

        try {
            $spreadsheet = IOFactory::load($file->getTempName());
            $sheet       = $spreadsheet->getActiveSheet();
            $rows        = $sheet->toArray();

            if (count($rows) < 2) {
                return redirect()->back()->with('error', 'Excel file is empty or has no data rows!');
            }

            $expected = ['Country', 'Country Code', 'State', 'State Code', 'City', 'Population', 'Active (Yes/No)'];
            $header   = array_map('trim', array_map('strval', $rows[0]));

            if (count($header) < count($expected)) {
                return redirect()->back()->with('error', 'Excel format mismatch! Required columns: ' . implode(', ', $expected));
            }

            $headerLower = array_map('strtolower', $header);
            $expectedLower = array_map('strtolower', $expected);
            
            if ($headerLower !== $expectedLower) {
                return redirect()->back()->with('error', 'Excel format mismatch! Please use the provided sample format. Expected columns: ' . implode(', ', $expected));
            }

            $inserted = $updated = $skipped = 0;
            $errors = [];

            $db = \Config\Database::connect();
            $db->transBegin();

            for ($i = 1; $i < count($rows); $i++) {
                $rowNum = $i + 1; 
                $r = array_map('trim', array_map('strval', $rows[$i]));

                if (empty(array_filter($r))) {
                    continue;
                }

                if (empty($r[0]) || empty($r[1]) || empty($r[2]) || empty($r[3]) || empty($r[4])) {
                    $skipped++;
                    $errors[] = "Row $rowNum: Missing required fields (Country, Country Code, State, State Code, or City)";
                    continue;
                }

                list($countryName, $countryCode, $stateName, $stateCode, $cityName, $population, $active) = $r;

                if (!empty($population) && !is_numeric($population)) {
                    $skipped++;
                    $errors[] = "Row $rowNum: Invalid population value '$population' (must be numeric)";
                    continue;
                }

                $isActive = 1; 
                if (!empty($active)) {
                    $activeLower = strtolower(trim($active));
                    if (in_array($activeLower, ['yes', 'y', '1', 'true', 'active'])) {
                        $isActive = 1;
                    } elseif (in_array($activeLower, ['no', 'n', '0', 'false', 'inactive'])) {
                        $isActive = 0;
                    }
                }

                $population = !empty($population) && is_numeric($population) ? (int)$population : null;

                $country = $this->countryModel->where('code', $countryCode)->first();
                if (!$country) {
                    $existingCountry = $this->countryModel->where('name', $countryName)->first();
                    if ($existingCountry) {
                        $countryId = $existingCountry['id'];
                        if ($existingCountry['code'] != $countryCode) {
                            $this->countryModel->update($countryId, ['code' => $countryCode]);
                            $updated++;
                        }
                    } else {
                        $countryId = $this->countryModel->insert([
                            'name' => $countryName,
                            'code' => $countryCode,
                        ]);
                        if (!$countryId) {
                            $skipped++;
                            $errors[] = "Row $rowNum: Failed to insert country '$countryName'";
                            continue;
                        }
                        $inserted++;
                    }
                } else {
                    $countryId = $country['id'];
                    if ($country['name'] != $countryName) {
                        $this->countryModel->update($countryId, ['name' => $countryName]);
                        $updated++;
                    }
                }

                $state = $this->stateModel
                    ->where('code', $stateCode)
                    ->where('country_id', $countryId)
                    ->first();

                if (!$state) {
                    $existingState = $this->stateModel
                        ->where('name', $stateName)
                        ->where('country_id', $countryId)
                        ->first();
                    
                    if ($existingState) {
                        $stateId = $existingState['id'];
                        if ($existingState['code'] != $stateCode) {
                            $this->stateModel->update($stateId, ['code' => $stateCode]);
                            $updated++;
                        }
                    } else {
                        $stateId = $this->stateModel->insert([
                            'country_id' => $countryId,
                            'name'       => $stateName,
                            'code'       => $stateCode,
                        ]);
                        if (!$stateId) {
                            $skipped++;
                            $errors[] = "Row $rowNum: Failed to insert state '$stateName'";
                            continue;
                        }
                        $inserted++;
                    }
                } else {
                    $stateId = $state['id'];
                    if ($state['name'] != $stateName) {
                        $this->stateModel->update($stateId, ['name' => $stateName]);
                        $updated++;
                    }
                }

                $city = $this->cityModel
                    ->where('name', $cityName)
                    ->where('state_id', $stateId)
                    ->first();

                if (!$city) {
                    $cityId = $this->cityModel->insert([
                        'state_id'   => $stateId,
                        'name'       => $cityName,
                        'population' => $population,
                        'is_active'  => $isActive,
                    ]);
                    if (!$cityId) {
                        $skipped++;
                        $errors[] = "Row $rowNum: Failed to insert city '$cityName'";
                        continue;
                    }
                    $inserted++;
                } else {
                    $this->cityModel->update($city['id'], [
                        'population' => $population,
                        'is_active'  => $isActive,
                    ]);
                    $updated++;
                }
            }

            if ($db->transStatus() === false) {
                $db->transRollback();
                return redirect()->back()->with('error', 'Import failed! Transaction rolled back. ' . $db->error()['message']);
            }

            $db->transCommit();

            $summary = "Inserted: $inserted, Updated: $updated, Skipped: $skipped";
            $message = "Import completed successfully! $summary";
            
            if (!empty($errors) && count($errors) <= 10) {
                $message .= "<br><br><strong>Errors/Warnings:</strong><br>" . implode("<br>", array_slice($errors, 0, 10));
                if (count($errors) > 10) {
                    $message .= "<br>... and " . (count($errors) - 10) . " more errors.";
                }
            }
            
            return redirect()->back()->with('success', $message);
        } catch (\PhpOffice\PhpSpreadsheet\Exception $e) {
            return redirect()->back()->with('error', 'Excel file error: ' . $e->getMessage());
        } catch (DataException $e) {
            if (isset($db)) {
                $db->transRollback();
            }
            return redirect()->back()->with('error', 'Database error: ' . $e->getMessage());
        } catch (\Throwable $e) {
            if (isset($db)) {
                $db->transRollback();
            }
            return redirect()->back()->with('error', 'Error: ' . $e->getMessage());
        }
    }
}
