<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class Laporan extends BaseController
{
    protected $db;
    
    public function __construct()
    {
        $this->db = \Config\Database::connect();
    }
    
    public function index()
    {
        // Get filter parameters
        $branchId = $this->request->getGet('branch');
        $kelasId = $this->request->getGet('kelas');
        $startDate = $this->request->getGet('start_date');
        $endDate = $this->request->getGet('end_date');
        
        // Get all branches and kelas for filter dropdown
        $data['branches'] = $this->mbranch->get();
        $data['all_kelas'] = $this->mkelas->get();
        
        // Get active tahun hijriah
        $activeYear = $this->mkalender->getActive();
        if (!$activeYear) {
            $data['students'] = [];
            $data['dates'] = [];
            $data['activities_map'] = [];
            $data['statistics'] = [];
            $data['filter'] = [
                'branch' => $branchId,
                'kelas' => $kelasId,
                'start_date' => $startDate,
                'end_date' => $endDate
            ];
            $data['title'] = 'Laporan Kegiatan Ramadhan';
            $data['error_message'] = 'Tidak ada tahun Hijriah yang aktif. Silakan aktifkan tahun Hijriah di menu Kalender Ramadhan.';
            return view('user/laporan', $data);
        }
        
        $activeYearId = $activeYear['id'];
        
        // Get all dates for header (only from active year)
        $dateBuilder = $this->db->table('tanggal t');
        $dateBuilder->where('t.id_year', $activeYearId);
        if ($startDate && $endDate) {
            $dateBuilder->where('t.tanggal >=', $startDate);
            $dateBuilder->where('t.tanggal <=', $endDate);
        }
        $dateBuilder->orderBy('t.tanggal', 'ASC');
        $data['dates'] = $dateBuilder->get()->getResultArray();
        
        // Get student list with their total activity score (only from active year)
        $studentBuilder = $this->db->table('siswa s');
        $studentBuilder->select('
            s.id,
            s.name_student,
            s.nis,
            k.name_class,
            b.nama_branch,
            COUNT(ar.id) as total_entries,
            SUM(CASE WHEN afd.field_value > "0" THEN 1 ELSE 0 END) as total_score
        ');
        $studentBuilder->join('kelas k', 'k.id = s.id_class', 'left');
        $studentBuilder->join('branch b', 'b.id = k.id_school', 'left');
        // Use INNER JOIN to only get students with activities from active year
        $studentBuilder->join('amaliah_records ar', 'ar.id_siswa = s.id', 'inner');
        $studentBuilder->join('amaliah_form_data afd', 'afd.amaliah_record_id = ar.id', 'inner');
        $studentBuilder->join('tanggal t', 't.id = ar.id_tanggal', 'inner');
        // Filter by active year
        $studentBuilder->where('t.id_year', $activeYearId);
        
        // Apply filters
        if ($branchId) {
            $studentBuilder->where('k.id_school', $branchId);
        }
        
        if ($kelasId) {
            $studentBuilder->where('s.id_class', $kelasId);
        }
        
        $studentBuilder->groupBy('s.id, s.name_student, s.nis, k.name_class, b.nama_branch');
        $studentBuilder->orderBy('total_score', 'DESC');
        $studentBuilder->limit(50); // Limit for performance
        
        $students = $studentBuilder->get()->getResultArray();
        
        // Get activities for each student grouped by date (only from active year)
        $activitiesMap = [];
        if (!empty($students) && !empty($data['dates'])) {
            $studentIds = array_column($students, 'id');
            $dateIds = array_column($data['dates'], 'id');
            
            $amaliahRecordModel = new \App\Models\AmaliahRecord();
            $records = $amaliahRecordModel->whereIn('id_siswa', $studentIds)
                                          ->whereIn('id_tanggal', $dateIds)
                                          ->findAll();
            
            // Get form data for each record and map activities
            $formDataModel = new \App\Models\AmaliahFormData();
            foreach ($records as $record) {
                $formData = $formDataModel->getFormDataAsArray($record['id']);
                // Pass raw form data along with basic info
                $activity = [
                    'id_siswa' => $record['id_siswa'],
                    'id_tanggal' => $record['id_tanggal'],
                    'raw_form_data' => $formData, // Pass the actual form data
                    // Keep some basic fields for compatibility
                    'sholat_subuh' => $formData['sholat_subuh'] ?? '0',
                    'sholat_dzuhur' => $formData['sholat_dzuhur'] ?? '0',
                    'sholat_ashar' => $formData['sholat_ashar'] ?? '0',
                    'sholat_maghrib' => $formData['sholat_maghrib'] ?? '0',
                    'sholat_isya' => $formData['sholat_isya'] ?? '0'
                ];
                $key = $record['id_siswa'] . '_' . $record['id_tanggal'];
                $activitiesMap[$key] = $activity;
            }
        }
        
        $data['students'] = $students;
        $data['activities_map'] = $activitiesMap;
        $data['active_year'] = $activeYear;
        
        // Get statistics based on filter (only from active year)
        $data['statistics'] = $this->getStatistics($branchId, $kelasId, $startDate, $endDate, $activeYearId);
        
        // Keep filter values
        $data['filter'] = [
            'branch' => $branchId,
            'kelas' => $kelasId,
            'start_date' => $startDate,
            'end_date' => $endDate
        ];
        
        $data['title'] = 'Laporan Kegiatan Ramadhan';
        return view('user/laporan', $data);
    }
    
    private function getStatistics($branchId = null, $kelasId = null, $startDate = null, $endDate = null, $activeYearId = null)
    {
        // Get active year if not provided
        if (!$activeYearId) {
            $activeYear = $this->mkalender->getActive();
            if (!$activeYear) {
                return [];
            }
            $activeYearId = $activeYear['id'];
        }
        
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
        $builder->join('tanggal t', 't.id = ar.id_tanggal', 'left');
        
        // Only get data from active year
        $builder->where('t.id_year', $activeYearId);
        
        // Apply same filters
        if ($branchId) {
            $builder->where('k.id_school', $branchId);
        }
        
        if ($kelasId) {
            $builder->where('s.id_class', $kelasId);
        }
        
        if ($startDate && $endDate) {
            $builder->where('t.tanggal >=', $startDate);
            $builder->where('t.tanggal <=', $endDate);
        }
        
        $result = $builder->get()->getRowArray();
        return $result ?: [];
    }
    
    public function export()
    {
        // Get filter parameters
        $branchId = $this->request->getGet('branch');
        $kelasId = $this->request->getGet('kelas');
        $startDate = $this->request->getGet('start_date');
        $endDate = $this->request->getGet('end_date');
        
        // Get active year
        $activeYear = $this->mkalender->getActive();
        $activeYearId = $activeYear ? $activeYear['id'] : null;
        
        // Get data using new structure
        $amaliahRecordModel = new \App\Models\AmaliahRecord();
        $data = $amaliahRecordModel->getReportData($branchId, $kelasId, $startDate, $endDate, $activeYearId);
        
        // Set headers for CSV download
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename=laporan_ramadhan_' . date('Y-m-d') . '.csv');
        
        $output = fopen('php://output', 'w');
        
        // CSV Header
        fputcsv($output, [
            'NIS', 'Nama Siswa', 'Kelas', 'Branch', 'Tanggal', 'Ramadhan Ke',
            'Subuh', 'Dzuhur', 'Ashar', 'Maghrib', 'Isya',
            'Qobliyah Subuh', 'Qobliyah Dzuhur', 'Badiah Dzuhur', 'Badiah Maghrib', 'Badiah Isya',
            'Dhuha', 'Tarawih', 'Tahajud', 'Witir',
            'Baca Quran', 'Sahur', 'Puasa', 'Salam Ortu', 'Salam Guru',
            'Belajar Dirumah', 'Bantu Ortu', 'Infaq', 'Dengar Ceramah',
            'Isi Ceramah', 'Catatan'
        ]);
        
        // CSV Data
        foreach ($data as $row) {
            $formData = $row['form_data'] ?? [];
            fputcsv($output, [
                $row['nis'],
                $row['name_student'],
                $row['name_class'],
                $row['nama_branch'],
                $row['tgl_kalender'],
                $row['hari_ke'],
                $formData['sholat_subuh'] ?? '',
                $formData['sholat_dzuhur'] ?? '',
                $formData['sholat_ashar'] ?? '',
                $formData['sholat_maghrib'] ?? '',
                $formData['sholat_isya'] ?? '',
                $formData['qobliyah_shubuh'] ?? '',
                $formData['qobliyah_dzuhur'] ?? '',
                $formData['badiah_dzuhur'] ?? '',
                $formData['badiah_magrib'] ?? '',
                $formData['badiah_isya'] ?? '',
                $formData['dhuha'] ?? '',
                $formData['tarawih'] ?? '',
                $formData['tahajud'] ?? '',
                $formData['witir'] ?? '',
                $formData['baca_quran'] ?? '',
                $formData['sahur'] ?? '',
                $formData['puasa_sehari'] ?? '',
                $formData['salam_ortu'] ?? '',
                $formData['salam_guru'] ?? '',
                $formData['belajar_dirumah'] ?? '',
                $formData['bantu_ortu'] ?? '',
                $formData['infaq'] ?? '',
                $formData['dengar_ceramah'] ?? '',
                $formData['isi_ceramah'] ?? '',
                $formData['catatan'] ?? ''
            ]);
        }
        
        fclose($output);
        exit;
    }
}
