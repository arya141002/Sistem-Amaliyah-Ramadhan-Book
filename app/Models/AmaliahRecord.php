<?php

namespace App\Models;

use CodeIgniter\Model;

class AmaliahRecord extends Model
{
    protected $table            = 'amaliah_records';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_siswa',
        'id_tanggal',
        'created_at',
        'updated_at'
    ];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    protected array $casts = [];
    protected array $castHandlers = [];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    // Validation
    protected $validationRules      = [
        'id_siswa' => 'required|integer',
        'id_tanggal' => 'required|integer'
    ];
    protected $validationMessages   = [];
    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    // Callbacks
    protected $allowCallbacks = true;
    protected $beforeInsert   = [];
    protected $afterInsert    = [];
    protected $beforeUpdate   = [];
    protected $afterUpdate    = [];
    protected $beforeFind     = [];
    protected $afterFind      = [];
    protected $beforeDelete   = [];
    protected $afterDelete    = [];
    
    // Get record with form data
    public function getRecordWithFormData($id_siswa, $id_tanggal)
    {
        $record = $this->where([
            'id_siswa' => $id_siswa,
            'id_tanggal' => $id_tanggal
        ])->first();
        
        if ($record) {
            $formDataModel = new \App\Models\AmaliahFormData();
            $formData = $formDataModel->where('amaliah_record_id', $record['id'])->findAll();
            
            // Convert to associative array for easy access
            $record['form_data'] = [];
            foreach ($formData as $data) {
                $record['form_data'][$data['field_name']] = $data['field_value'];
            }
        }
        
        return $record;
    }
    
    // Save record with form data
    public function saveWithFormData($id_siswa, $id_tanggal, $formData)
    {
        // Start transaction
        $this->db->transBegin();
        
        try {
            // Check if record already exists
            $existingRecord = $this->where([
                'id_siswa' => $id_siswa,
                'id_tanggal' => $id_tanggal
            ])->first();
            
            if ($existingRecord) {
                // Update existing record
                $recordId = $existingRecord['id'];
                $this->update($recordId, [
                    'updated_at' => date('Y-m-d H:i:s')
                ]);
            } else {
                // Create new record
                $this->insert([
                    'id_siswa' => $id_siswa,
                    'id_tanggal' => $id_tanggal
                ]);
                $recordId = $this->getInsertID();
            }
            
            // Save form data
            $formDataModel = new \App\Models\AmaliahFormData();
            
            foreach ($formData as $fieldName => $fieldValue) {
                // Check if form data entry already exists
                $existingData = $formDataModel->where([
                    'amaliah_record_id' => $recordId,
                    'field_name' => $fieldName
                ])->first();
                
                $dataEntry = [
                    'amaliah_record_id' => $recordId,
                    'field_name' => $fieldName,
                    'field_value' => $fieldValue,
                    'field_type' => $this->getFieldType($fieldName)
                ];
                
                if ($existingData) {
                    // Update existing form data
                    $formDataModel->update($existingData['id'], array_merge($dataEntry, [
                        'updated_at' => date('Y-m-d H:i:s')
                    ]));
                } else {
                    // Create new form data
                    $formDataModel->insert(array_merge($dataEntry, [
                        'created_at' => date('Y-m-d H:i:s'),
                        'updated_at' => date('Y-m-d H:i:s')
                    ]));
                }
            }
            
            // Commit transaction
            $this->db->transCommit();
            return true;
            
        } catch (\Exception $e) {
            // Rollback transaction
            $this->db->transRollback();
            throw $e;
        }
    }
    
    // Helper method to determine field type
    private function getFieldType($fieldName)
    {
        // Common field type mappings
        $checkboxFields = ['puasa_sehari', 'baca_quran', 'sahur', 'salam_ortu', 'salam_guru', 
                          'belajar_dirumah', 'bantu_ortu', 'infaq', 'dengar_ceramah',
                          'qobliyah_shubuh', 'qobliyah_dzuhur', 'badiah_dzuhur', 
                          'badiah_magrib', 'badiah_isya', 'dhuha', 'tarawih', 'tahajud', 'witir'];
        
        if (in_array($fieldName, $checkboxFields)) {
            return 'checkbox';
        } elseif (strpos($fieldName, 'sholat_') !== false) {
            return 'radio';
        } else {
            return 'text';
        }
    }
    
    // Dashboard and Report Methods
    public function getRecentActivities($limit = 10, $branchId = null, $kelasId = null)
    {
        $builder = $this->db->table('amaliah_records ar');
        $builder->select('ar.*, s.name_student, s.nis, k.name_class, b.nama_branch, t.tanggal');
        $builder->join('siswa s', 's.id = ar.id_siswa', 'left');
        $builder->join('kelas k', 'k.id = s.id_class', 'left');
        $builder->join('branch b', 'b.id = k.id_school', 'left');
        $builder->join('tanggal t', 't.id = ar.id_tanggal', 'left');
            
        if ($branchId) {
            $builder->where('k.id_school', $branchId);
        }
            
        if ($kelasId) {
            $builder->where('s.id_class', $kelasId);
        }
            
        $builder->orderBy('ar.updated_at', 'DESC');
        $builder->orderBy('ar.created_at', 'DESC');
        $builder->limit($limit);
            
        $records = $builder->get()->getResultArray();
            
        // Get form data for each record to include actual activity values
        $formDataModel = new \App\Models\AmaliahFormData();
        foreach ($records as &$record) {
            $formData = $formDataModel->getFormDataAsArray($record['id']);
            // Merge form data with the record so it's accessible directly
            $record = array_merge($record, $formData);
        }
            
        return $records;
    }
    
    public function getTodayStats($branchId = null, $kelasId = null)
    {
        $today = date('Y-m-d');
        
        $builder = $this->db->table('amaliah_records ar');
        $builder->select([
            'COUNT(*) as total_entries',
            'SUM(CASE WHEN afd.field_name = "puasa_sehari" AND afd.field_value = "1" THEN 1 ELSE 0 END) as total_puasa',
            'SUM(CASE WHEN afd.field_name = "sholat_subuh" AND afd.field_value > "0" THEN 1 ELSE 0 END) as total_subuh',
            'SUM(CASE WHEN afd.field_name = "sholat_dzuhur" AND afd.field_value > "0" THEN 1 ELSE 0 END) as total_dzuhur',
            'SUM(CASE WHEN afd.field_name = "sholat_ashar" AND afd.field_value > "0" THEN 1 ELSE 0 END) as total_ashar',
            'SUM(CASE WHEN afd.field_name = "sholat_maghrib" AND afd.field_value > "0" THEN 1 ELSE 0 END) as total_maghrib',
            'SUM(CASE WHEN afd.field_name = "sholat_isya" AND afd.field_value > "0" THEN 1 ELSE 0 END) as total_isya',
            'SUM(CASE WHEN afd.field_name = "baca_quran" AND afd.field_value = "1" THEN 1 ELSE 0 END) as total_quran',
            'SUM(CASE WHEN afd.field_name = "infaq" AND afd.field_value = "1" THEN 1 ELSE 0 END) as total_sedekah'
        ]);
        $builder->join('amaliah_form_data afd', 'afd.amaliah_record_id = ar.id', 'left');
        $builder->join('siswa s', 's.id = ar.id_siswa', 'left');
        $builder->join('kelas k', 'k.id = s.id_class', 'left');
        $builder->join('tanggal t', 't.id = ar.id_tanggal', 'left');
        
        $builder->where('t.tanggal', $today);
        
        if ($branchId) {
            $builder->where('k.id_school', $branchId);
        }
        
        if ($kelasId) {
            $builder->where('s.id_class', $kelasId);
        }
        
        $result = $builder->get()->getRowArray();
        return $result ?: [];
    }
    
    public function getTopStudents($limit = 5, $branchId = null, $kelasId = null)
    {
        $builder = $this->db->table('amaliah_records ar');
        $builder->select([
            's.name_student',
            's.nis',
            'k.name_class',
            'b.nama_branch',
            'COUNT(DISTINCT ar.id_tanggal) as total_activities',
            'SUM(CASE WHEN afd.field_value > "0" THEN 1 ELSE 0 END) as total_score'
        ]);
        $builder->join('amaliah_form_data afd', 'afd.amaliah_record_id = ar.id', 'left');
        $builder->join('siswa s', 's.id = ar.id_siswa', 'left');
        $builder->join('kelas k', 'k.id = s.id_class', 'left');
        $builder->join('branch b', 'b.id = k.id_school', 'left');
        
        if ($branchId) {
            $builder->where('k.id_school', $branchId);
        }
        
        if ($kelasId) {
            $builder->where('s.id_class', $kelasId);
        }
        
        $builder->groupBy(['ar.id_siswa', 's.name_student', 's.nis', 'k.name_class', 'b.nama_branch']);
        $builder->orderBy('total_score', 'DESC');
        $builder->orderBy('total_activities', 'DESC');
        $builder->limit($limit);
        
        return $builder->get()->getResultArray();
    }
    
    public function getTopBranches($limit = 5, $branchId = null)
    {
        $builder = $this->db->table('amaliah_records ar');
        $builder->select([
            'b.nama_branch',
            'b.id',
            'COUNT(DISTINCT ar.id_siswa) as total_siswa_aktif',
            'COUNT(*) as total_entries',
            'SUM(CASE WHEN afd.field_value > "0" THEN 1 ELSE 0 END) as total_score'
        ]);
        $builder->join('amaliah_form_data afd', 'afd.amaliah_record_id = ar.id', 'left');
        $builder->join('siswa s', 's.id = ar.id_siswa', 'left');
        $builder->join('kelas k', 'k.id = s.id_class', 'left');
        $builder->join('branch b', 'b.id = k.id_school', 'left');
        
        if ($branchId) {
            $builder->where('b.id', $branchId);
        }
        
        $builder->groupBy(['b.id', 'b.nama_branch']);
        $builder->orderBy('total_score', 'DESC');
        $builder->orderBy('total_siswa_aktif', 'DESC');
        $builder->limit($limit);
        
        return $builder->get()->getResultArray();
    }
    
    public function getTotalStats($branchId = null, $kelasId = null)
    {
        $builder = $this->db->table('amaliah_records ar');
        $builder->select([
            'COUNT(DISTINCT ar.id_siswa) as total_siswa_aktif',
            'COUNT(*) as total_entries',
            'SUM(CASE WHEN afd.field_name = "sholat_subuh" AND afd.field_value > "0" THEN 1 ELSE 0 END) as total_sholat_subuh',
            'SUM(CASE WHEN afd.field_name = "sholat_dzuhur" AND afd.field_value > "0" THEN 1 ELSE 0 END) as total_sholat_dzuhur',
            'SUM(CASE WHEN afd.field_name = "sholat_ashar" AND afd.field_value > "0" THEN 1 ELSE 0 END) as total_sholat_ashar',
            'SUM(CASE WHEN afd.field_name = "sholat_maghrib" AND afd.field_value > "0" THEN 1 ELSE 0 END) as total_sholat_maghrib',
            'SUM(CASE WHEN afd.field_name = "sholat_isya" AND afd.field_value > "0" THEN 1 ELSE 0 END) as total_sholat_isya',
            'SUM(CASE WHEN afd.field_name = "puasa_sehari" AND afd.field_value = "1" THEN 1 ELSE 0 END) as total_puasa',
            'SUM(CASE WHEN afd.field_name = "baca_quran" AND afd.field_value = "1" THEN 1 ELSE 0 END) as total_baca_quran',
            'SUM(CASE WHEN afd.field_name = "tarawih" AND afd.field_value = "1" THEN 1 ELSE 0 END) as total_tarawih',
            'SUM(CASE WHEN afd.field_name = "tahajud" AND afd.field_value = "1" THEN 1 ELSE 0 END) as total_tahajud',
            'SUM(CASE WHEN afd.field_name = "infaq" AND afd.field_value = "1" THEN 1 ELSE 0 END) as total_infaq'
        ]);
        $builder->join('amaliah_form_data afd', 'afd.amaliah_record_id = ar.id', 'left');
        $builder->join('siswa s', 's.id = ar.id_siswa', 'left');
        $builder->join('kelas k', 'k.id = s.id_class', 'left');
        
        if ($branchId) {
            $builder->where('k.id_school', $branchId);
        }
        
        if ($kelasId) {
            $builder->where('s.id_class', $kelasId);
        }
        
        $result = $builder->get()->getRowArray();
        return $result ?: [];
    }
    
    public function getByStudentWithDetails($studentId)
    {
        $builder = $this->db->table('amaliah_records ar');
        $builder->select('ar.*, t.tanggal, t.hari_ke');
        $builder->join('tanggal t', 't.id = ar.id_tanggal', 'left');
        $builder->where('ar.id_siswa', $studentId);
        $builder->orderBy('t.tanggal', 'DESC');
        
        $records = $builder->get()->getResultArray();
        
        // Get form data for each record
        $formDataModel = new \App\Models\AmaliahFormData();
        foreach ($records as &$record) {
            $formData = $formDataModel->getFormDataAsArray($record['id']);
            $record['form_data'] = $formData;
        }
        
        return $records;
    }
    
    public function getReportData($branchId = null, $kelasId = null, $startDate = null, $endDate = null, $yearId = null)
    {
        $builder = $this->db->table('amaliah_records ar');
        $builder->select([
            's.name_student',
            's.nis',
            'k.name_class',
            'b.nama_branch',
            't.tanggal as tgl_kalender',
            't.hari_ke',
            'ar.id as record_id'
        ]);
        $builder->join('siswa s', 's.id = ar.id_siswa', 'left');
        $builder->join('kelas k', 'k.id = s.id_class', 'left');
        $builder->join('branch b', 'b.id = k.id_school', 'left');
        $builder->join('tanggal t', 't.id = ar.id_tanggal', 'left');
        
        if ($branchId) {
            $builder->where('k.id_school', $branchId);
        }
        
        if ($kelasId) {
            $builder->where('s.id_class', $kelasId);
        }
        
        if ($yearId) {
            $builder->where('t.id_year', $yearId);
        }
        
        if ($startDate && $endDate) {
            $builder->where('t.tanggal >=', $startDate);
            $builder->where('t.tanggal <=', $endDate);
        }
        
        $builder->orderBy('ar.created_at', 'DESC');
        
        $records = $builder->get()->getResultArray();
        
        // Get form data for each record
        $formDataModel = new \App\Models\AmaliahFormData();
        foreach ($records as &$record) {
            $formData = $formDataModel->getFormDataAsArray($record['record_id']);
            $record['form_data'] = $formData;
        }
        
        return $records;
    }
    
    public function getTotalPoints($studentId)
    {
        // Get all amaliah records for the student
        $records = $this->where('id_siswa', $studentId)->findAll();
        
        if (empty($records)) {
            return 0;
        }
        
        // Get form data model
        $formDataModel = new \App\Models\AmaliahFormData();
        
        $totalPoints = 0;
        
        // Calculate points for each record based directly on field_value
        foreach ($records as $record) {
            $formData = $formDataModel->getFormDataAsArray($record['id']);
            
            foreach ($formData as $fieldName => $value) {
                if ($value != '0' && $value != '') {
                    // For radio buttons (sholat fields), use field_value directly
                    if (strpos($fieldName, 'sholat_') !== false) {
                        // field_value represents points directly: 0, 1, or 2
                        $totalPoints += (int)$value;
                    } else {
                        // For checkboxes and other fields, use field_value directly
                        // field_value represents points: 0 or 1
                        $totalPoints += (int)$value;
                    }
                }
            }
        }
        
        return $totalPoints;
    }
    
    public function getStudentPerformanceCategory($totalPoints, $totalDays)
    {
        if ($totalDays == 0) {
            return ['category' => 'Belum Ada Data', 'color' => 'secondary', 'min_points' => 0];
        }
        
        // Get the actual number of days in Ramadan from the database
        $db = \Config\Database::connect();
        $activeYear = $db->table('tahun_hijriah')
                        ->where('status', 'aktif')
                        ->get()
                        ->getRow();
        
        if ($activeYear) {
            $ramadhanDays = $activeYear->jumlah_hari;
        } else {
            // Fallback to 30 days if no active year is found
            $ramadhanDays = 30;
        }
        
        // Calculate total possible points over the entire Ramadan period
        $totalPossiblePoints = 30 * $ramadhanDays;
        
        // Calculate percentage of total possible points achieved
        $percentageAchieved = ($totalPoints / $totalPossiblePoints) * 100;
        
        // Define categories based on percentage of total Ramadan points
        if ($totalPoints == 0) {
            return ['category' => 'No Data', 'color' => 'secondary', 'min_points' => 0];
        } elseif ($percentageAchieved >= 90) {
            return ['category' => 'Excellent', 'color' => 'success', 'min_points' => 90];
        } elseif ($percentageAchieved >= 75) {
            return ['category' => 'Very Good', 'color' => 'primary', 'min_points' => 75];
        } elseif ($percentageAchieved >= 60) {
            return ['category' => 'Good', 'color' => 'info', 'min_points' => 60];
        } else {
            return ['category' => 'Fair', 'color' => 'warning', 'min_points' => 0];
        }
    }
    
    public function getDailyPoints($studentId, $dateId)
    {
        // Get the specific record for the date
        $record = $this->where(['id_siswa' => $studentId, 'id_tanggal' => $dateId])->first();
        
        if (!$record) {
            return 0;
        }
        
        // Get form data model
        $formDataModel = new \App\Models\AmaliahFormData();
        
        $dailyPoints = 0;
        $formData = $formDataModel->getFormDataAsArray($record['id']);
        
        // Calculate points for this record based directly on field_value
        foreach ($formData as $fieldName => $value) {
            if ($value != '0' && $value != '') {
                // For radio buttons (sholat fields), use field_value directly
                if (strpos($fieldName, 'sholat_') !== false) {
                    // field_value represents points directly: 0, 1, or 2
                    $dailyPoints += (int)$value;
                } else {
                    // For checkboxes and other fields, use field_value directly
                    // field_value represents points: 0 or 1
                    $dailyPoints += (int)$value;
                }
            }
        }
        
        return $dailyPoints;
    }
}
