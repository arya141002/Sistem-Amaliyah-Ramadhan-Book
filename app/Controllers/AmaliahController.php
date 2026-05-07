<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
class AmaliahController extends BaseController
{
    public function index($index = null)
    {
        $data['kelas'] = $this->mkelas->getbranch($index);
        
        // Handle search functionality
        $keyword = $this->request->getGet('keyword');
        $kelasId = $this->request->getGet('kelas');
        
        if (!empty($keyword) || !empty($kelasId)) {
            $data['siswa'] = $this->msiswa->searchSiswaByBranch($keyword, $kelasId, $index);
            $data['search_performed'] = true;
            $data['keyword'] = $keyword;
            $data['selected_kelas'] = $kelasId;
        }
        
        $data['view'] = 'amaliah';
        return view('layout/layout', $data);
    }

    public function amaliah(){
        $data['branch'] = $this->mbranch->get();
        $data['view'] = 'amaliahcampus';
        return view('layout/layout', $data);
        // var_dump($data['branch']);
    }

    public function detail($id)
    {
        $data['siswa'] = $this->msiswa->getid($id);
        // var_dump($data);
        if (!$data['siswa']) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Siswa tidak ditemukan');
        }
        $tahun = $this->mkalender->getActive();
        $data['tanggal'] = $this->mkalender->getDatesByYearId($tahun['id']);
        
        // Get filled dates for this student from new structure
        $amaliahRecordModel = new \App\Models\AmaliahRecord();
        $filledRecords = $amaliahRecordModel->where('id_siswa', $id)->findAll();
        $data['filled_dates'] = array_column($filledRecords, 'id_tanggal');
        
        $data['view'] = 'siswa_detail';
        return view('layout/layout', $data);
    }

    public function form($nis_siswa, $id)
    {
        $data['siswa'] = $this->msiswa->getid2($nis_siswa);
        if (!$data['siswa']) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Siswa tidak ditemukan');
        }
        
        // Get calendar info for this date
        $calendarInfo = $this->mkalender->getById($id);
        $data['tanggal'] = $calendarInfo['tanggal'];
        $data['hari_ke'] = $calendarInfo ? $calendarInfo['hari_ke'] : '';
        $data['id_tanggal'] = $calendarInfo ? $calendarInfo['id'] : '';
        
        // Get dynamic form elements
        $db = \Config\Database::connect();
        $data['formElements'] = $db->table('amaliah_form_elements')->orderBy('order_position', 'ASC')->get()->getResultArray();
        
        // Load existing data if any
        $amaliahRecordModel = new \App\Models\AmaliahRecord();
        $existingRecord = $amaliahRecordModel->getRecordWithFormData($data['siswa']['id'], $id);
        
        if ($existingRecord && isset($existingRecord['form_data'])) {
            $data['amaliah_data'] = $existingRecord['form_data'];
        } else {
            $data['amaliah_data'] = [];
        }
        
        $data['view'] = 'amaliah_form';
        return view('layout/layout', $data);
    }

    public function save()
    {
        $nis_siswa = $this->request->getPost('nis_siswa');
        $tanggal = $this->request->getPost('tanggal');
        
        // Get siswa data by NIS to get the id_siswa
        $siswa = $this->msiswa->getid2($nis_siswa);
        if (!$siswa) {
            session()->setFlashdata('error', 'Siswa tidak ditemukan!');
            return redirect()->back()->withInput();
        }
        
        // Get dynamic form elements
        $db = \Config\Database::connect();
        $formElements = $db->table('amaliah_form_elements')->orderBy('order_position', 'ASC')->get()->getResultArray();
        
        // Use new flexible structure
        $amaliahRecordModel = new \App\Models\AmaliahRecord();
        
        // Prepare form data array
        $formData = [];
        
        // Process dynamic form elements and validate required fields
        $errors = [];
        foreach ($formElements as $element) {
            $fieldName = strtolower(str_replace(' ', '_', $element['label']));
            $fieldValue = $this->request->getPost($fieldName);
            
            // Check if field is required and not filled
            if ($element['required'] == 1) {
                $isEmpty = false;
                
                switch ($element['element_type']) {
                    case 'checkbox':
                        // For checkboxes, if it's not checked, it's empty
                        $isEmpty = !$fieldValue;
                        break;
                    case 'radio':
                    case 'select':
                        $isEmpty = $fieldValue === null || $fieldValue === '' || $fieldValue === '0';
                        break;
                    case 'number':
                        $isEmpty = $fieldValue === null || $fieldValue === '' || (int)$fieldValue === 0;
                        break;
                    case 'text':
                    case 'textarea':
                    case 'date':
                        $isEmpty = $fieldValue === null || trim($fieldValue) === '';
                        break;
                    default:
                        $isEmpty = $fieldValue === null || $fieldValue === '';
                        break;
                }
                
                if ($isEmpty) {
                    $errors[] = $element['label'] . ' wajib diisi';
                }
            }
            
            switch ($element['element_type']) {
                case 'checkbox':
                    $formData[$fieldName] = $fieldValue ? '1' : '0';
                    break;
                case 'radio':
                case 'select':
                    $formData[$fieldName] = $fieldValue ?? '0';
                    break;
                case 'number':
                    $formData[$fieldName] = (string)($fieldValue ?? '0');
                    break;
                case 'text':
                case 'textarea':
                case 'date':
                    $formData[$fieldName] = $fieldValue ?? '';
                    break;
                default:
                    $formData[$fieldName] = $fieldValue ?? '';
                    break;
            }
        }
        
        // If there are validation errors, return back with errors
        if (!empty($errors)) {
            session()->setFlashdata('error', implode(', ', $errors));
            return redirect()->back()->withInput();
        }
        
        try {
            // Save using the new flexible structure
            $amaliahRecordModel->saveWithFormData($siswa['id'], $tanggal, $formData);
            session()->setFlashdata('success', 'Data kegiatan berhasil disimpan!');
            
            // Redirect back to siswa detail page
            return redirect()->to('siswa/detail/' . $siswa['id']);
        } catch (\Exception $e) {
            session()->setFlashdata('error', 'Gagal menyimpan data: ' . $e->getMessage());
            return redirect()->back()->withInput();
        }
    }
}
