<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class LaporanNew extends BaseController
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
            return view('user/laporan_new', $data);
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
            COUNT(a.id) as total_entries,
            SUM(
                CASE WHEN a.sholat_subuh > 0 THEN 1 ELSE 0 END +
                CASE WHEN a.sholat_dzuhur > 0 THEN 1 ELSE 0 END +
                CASE WHEN a.sholat_ashar > 0 THEN 1 ELSE 0 END +
                CASE WHEN a.sholat_maghrib > 0 THEN 1 ELSE 0 END +
                CASE WHEN a.sholat_isya > 0 THEN 1 ELSE 0 END +
                a.qobliyah_shubuh + a.qobliyah_dzuhur + a.badiah_dzuhur + a.badiah_magrib + a.badiah_isya +
                a.dhuha + a.tarawih + a.tahajud + a.witir +
                a.baca_quran + a.sahur + a.puasa_sehari + a.salam_ortu + a.salam_guru +
                a.belajar_dirumah + a.bantu_ortu + a.infaq + a.dengar_ceramah
            ) as total_score
        ');
        $studentBuilder->join('kelas k', 'k.id = s.id_class', 'left');
        $studentBuilder->join('branch b', 'b.id = k.id_school', 'left');
        // Use INNER JOIN to only get students with activities from active year
        $studentBuilder->join('amaliahs a', 'a.id_siswa = s.id', 'inner');
        $studentBuilder->join('tanggal t', 't.id = a.id_tanggal', 'inner');
        // Filter by active year
        $studentBuilder->where('t.id_year', $activeYearId);
        
        // Apply filters
        if ($branchId) {
            $studentBuilder->where('k.id_school', $branchId);
        }
        
        if ($kelasId) {
            $studentBuilder->where('s.id_class', $kelasId);
        }
        
        if ($startDate && $endDate) {
            $studentBuilder->where('t.tanggal >=', $startDate);
            $studentBuilder->where('t.tanggal <=', $endDate);
        }
        
        $studentBuilder->groupBy('s.id, s.name_student, s.nis, k.name_class, b.nama_branch');
        $studentBuilder->orderBy('total_score', 'DESC');
        $studentBuilder->limit(100); // Limit for performance
        
        $students = $studentBuilder->get()->getResultArray();
        
        // Get activities for each student grouped by date (only from active year)
        $activitiesMap = [];
        if (!empty($students)) {
            $studentIds = array_column($students, 'id');
            
            $activityBuilder = $this->db->table('amaliahs a');
            $activityBuilder->select('a.*, t.id as tanggal_id');
            $activityBuilder->join('tanggal t', 't.id = a.id_tanggal', 'inner');
            $activityBuilder->where('t.id_year', $activeYearId);
            $activityBuilder->whereIn('a.id_siswa', $studentIds);
            
            if ($startDate && $endDate) {
                $activityBuilder->where('t.tanggal >=', $startDate);
                $activityBuilder->where('t.tanggal <=', $endDate);
            }
            
            $activities = $activityBuilder->get()->getResultArray();
            
            // Map activities by student_id and tanggal_id
            foreach ($activities as $activity) {
                $key = $activity['id_siswa'] . '_' . $activity['tanggal_id'];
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
        return view('user/laporan_new', $data);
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
        
        $builder = $this->db->table('amaliahs a');
        $builder->select('
            COUNT(DISTINCT a.id_siswa) as total_siswa_aktif,
            COUNT(*) as total_entries,
            SUM(CASE WHEN a.sholat_subuh > 0 THEN 1 ELSE 0 END) as total_sholat_subuh,
            SUM(CASE WHEN a.sholat_dzuhur > 0 THEN 1 ELSE 0 END) as total_sholat_dzuhur,
            SUM(CASE WHEN a.sholat_ashar > 0 THEN 1 ELSE 0 END) as total_sholat_ashar,
            SUM(CASE WHEN a.sholat_maghrib > 0 THEN 1 ELSE 0 END) as total_sholat_maghrib,
            SUM(CASE WHEN a.sholat_isya > 0 THEN 1 ELSE 0 END) as total_sholat_isya,
            SUM(a.puasa_sehari) as total_puasa,
            SUM(a.baca_quran) as total_baca_quran,
            SUM(a.tarawih) as total_tarawih,
            SUM(a.tahajud) as total_tahajud,
            SUM(a.infaq) as total_infaq,
            SUM(a.dengar_ceramah) as total_dengar_ceramah
        ');
        $builder->join('siswa s', 's.id = a.id_siswa', 'inner');
        $builder->join('kelas k', 'k.id = s.id_class', 'left');
        $builder->join('tanggal t', 't.id = a.id_tanggal', 'inner');
        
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
        
        // Get active tahun hijriah
        $activeYear = $this->mkalender->getActive();
        if (!$activeYear) {
            return redirect()->back()->with('error', 'Tidak ada tahun Hijriah yang aktif.');
        }
        
        $activeYearId = $activeYear['id'];
        
        // Build query
        $builder = $this->db->table('amaliahs a');
        $builder->select('
            s.name_student,
            s.nis,
            k.name_class,
            b.nama_branch,
            t.tanggal as tgl_kalender,
            t.hari_ke,
            a.*
        ');
        $builder->join('siswa s', 's.id = a.id_siswa', 'left');
        $builder->join('kelas k', 'k.id = s.id_class', 'left');
        $builder->join('branch b', 'b.id = k.id_school', 'left');
        $builder->join('tanggal t', 't.id = a.id_tanggal', 'left');
        
        // Filter by active year
        $builder->where('t.id_year', $activeYearId);
        
        // Apply filters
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
        
        $builder->orderBy('a.created_at', 'DESC');
        $data = $builder->get()->getResultArray();
        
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
            fputcsv($output, [
                $row['nis'],
                $row['name_student'],
                $row['name_class'],
                $row['nama_branch'],
                $row['tgl_kalender'],
                $row['hari_ke'],
                $row['sholat_subuh'],
                $row['sholat_dzuhur'],
                $row['sholat_ashar'],
                $row['sholat_maghrib'],
                $row['sholat_isya'],
                $row['qobliyah_shubuh'],
                $row['qobliyah_dzuhur'],
                $row['badiah_dzuhur'],
                $row['badiah_magrib'],
                $row['badiah_isya'],
                $row['dhuha'],
                $row['tarawih'],
                $row['tahajud'],
                $row['witir'],
                $row['baca_quran'],
                $row['sahur'],
                $row['puasa_sehari'],
                $row['salam_ortu'],
                $row['salam_guru'],
                $row['belajar_dirumah'],
                $row['bantu_ortu'],
                $row['infaq'],
                $row['dengar_ceramah'],
                $row['isi_ceramah'],
                $row['catatan']
            ]);
        }
        
        fclose($output);
        exit;
    }
}