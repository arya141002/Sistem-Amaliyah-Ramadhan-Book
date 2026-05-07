<?php

namespace App\Controllers\Guru;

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
        // Get logged in teacher data
        $userId = session()->get('id_user');
        
        if (!$userId) {
            return redirect()->to(base_url('login'));
        }
        
        // Get guru's branch and assigned class from data_diri table
        $userQuery = $this->muser->db->query("SELECT u.branch, d.kelas as assigned_kelas FROM users u LEFT JOIN data_diri d ON u.id_user = d.user_id WHERE u.id_user = ?", [$userId]);
        $userData = $userQuery ? $userQuery->getRowArray() : null;
        $branchId = $userData ? $userData['branch'] : null;
        $assignedKelasId = $userData ? $userData['assigned_kelas'] : null;
        
        // If no branch assigned, show error
        if (!$branchId) {
            $data['students'] = [];
            $data['dates'] = [];
            $data['activities_map'] = [];
            $data['statistics'] = [];
            $data['filter'] = [
                'kelas' => null,
                'start_date' => null,
                'end_date' => null
            ];
            $data['title'] = 'Laporan Kegiatan Ramadhan';
            $data['error_message'] = 'Anda tidak memiliki branch yang ditugaskan. Silakan hubungi administrator.';
            return view('guru/laporan', $data);
        }
        
        // Get filter parameters (only kelas filter for guru, branch is fixed)
        $kelasId = $this->request->getGet('kelas');
        
        // If teacher has an assigned class, use it as default if no filter is set
        if (!$kelasId && $assignedKelasId) {
            $kelasId = $assignedKelasId;
        }
        
        $startDate = $this->request->getGet('start_date');
        $endDate = $this->request->getGet('end_date');
        
        // Get kelas for filter dropdown (only the assigned class for this teacher)
        if ($assignedKelasId) {
            $assigned_kelas = $this->mkelas->find($assignedKelasId);
            $data['all_kelas'] = $assigned_kelas ? [$assigned_kelas] : [];
        } else {
            $data['all_kelas'] = [];
        }
        
        // Get active tahun hijriah
        $activeYear = $this->mkalender->getActive();
        if (!$activeYear) {
            $data['students'] = [];
            $data['dates'] = [];
            $data['activities_map'] = [];
            $data['statistics'] = [];
            $data['filter'] = [
                'kelas' => $kelasId,
                'start_date' => $startDate,
                'end_date' => $endDate
            ];
            $data['title'] = 'Laporan Kegiatan Ramadhan';
            $data['error_message'] = 'Tidak ada tahun Hijriah yang aktif. Silakan hubungi administrator.';
            return view('guru/laporan', $data);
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
        
        // Get student list with their total activity score (only from active year and guru's branch)
        $studentBuilder = $this->db->table('siswa s');
        $studentBuilder->select('
            s.id,
            s.name_student,
            s.nis,
            k.name_class,
            b.nama_branch,
            COUNT(ar.id) as total_entries,
            SUM(CAST(afd.field_value AS UNSIGNED)) as total_score
        ');
        $studentBuilder->join('kelas k', 'k.id = s.id_class', 'left');
        $studentBuilder->join('branch b', 'b.id = k.id_school', 'left');
        // Use INNER JOIN to only get students with activities from active year
        $studentBuilder->join('amaliah_records ar', 'ar.id_siswa = s.id', 'inner');
        $studentBuilder->join('amaliah_form_data afd', 'afd.amaliah_record_id = ar.id', 'inner');
        $studentBuilder->join('tanggal t', 't.id = ar.id_tanggal', 'inner');
        // Filter by active year and guru's branch
        $studentBuilder->where('t.id_year', $activeYearId);
        $studentBuilder->where('k.id_school', $branchId);
        
        // Apply kelas filter if provided, otherwise use teacher's assigned class
        if ($kelasId) {
            $studentBuilder->where('s.id_class', $kelasId);
        } else if ($assignedKelasId) {
            $studentBuilder->where('s.id_class', $assignedKelasId);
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
            
            if (!empty($studentIds) && !empty($dateIds)) {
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
        }
        
        $data['students'] = $students;
        $data['activities_map'] = $activitiesMap;
        $data['active_year'] = $activeYear;
        
        // Get statistics based on filter (only from active year and guru's branch)
        $data['statistics'] = $this->getStatistics($branchId, $kelasId, $startDate, $endDate, $activeYearId, $assignedKelasId);
        
        // Keep filter values
        $data['filter'] = [
            'kelas' => $kelasId,
            'start_date' => $startDate,
            'end_date' => $endDate
        ];
        
        $data['title'] = 'Laporan Kegiatan Ramadhan';
        return view('guru/laporan', $data);
    }
    
    private function getStatistics($branchId = null, $kelasId = null, $startDate = null, $endDate = null, $activeYearId = null, $assignedKelasId = null)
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
        
        // Only get data from active year and guru's branch
        $builder->where('t.id_year', $activeYearId);
        $builder->where('k.id_school', $branchId);
        
        // Apply kelas filter if provided, otherwise use teacher's assigned class
        if ($kelasId) {
            $builder->where('s.id_class', $kelasId);
        } else if ($assignedKelasId) {
            $builder->where('s.id_class', $assignedKelasId);
        }
        
        if ($startDate && $endDate) {
            $builder->where('t.tanggal >=', $startDate);
            $builder->where('t.tanggal <=', $endDate);
        }
        
        $result = $builder->get()->getRowArray();
        return $result ?: [];
    }
    
    public function data(){
        $userId = session()->get('id_user');
        
        if (!$userId) {
            return $this->response->setJSON([]);
        }
        
        // Get guru's branch and assigned class from data_diri table
        $userQuery = $this->muser->db->query("SELECT u.branch, d.kelas as assigned_kelas FROM users u LEFT JOIN data_diri d ON u.id_user = d.user_id WHERE u.id_user = ?", [$userId]);
        $userData = $userQuery ? $userQuery->getRowArray() : null;
        $branchId = $userData ? $userData['branch'] : null;
        $assignedKelasId = $userData ? $userData['assigned_kelas'] : null;
        
        if (!$branchId) {
            return $this->response->setJSON([]);
        }
        
        $classId = $this->request->getVar('class_id');
        
        // If no class filter is provided but teacher has assigned class, use assigned class
        if (empty($classId) && $assignedKelasId) {
            $classId = $assignedKelasId;
        }
        
        // Get students either by specific class or all students in the assigned class
        if (!empty($classId)) {
            // Get students in the specified class and branch
            $students = $this->msiswa->getByClassAndBranch($classId, $branchId);
        } else {
            // Get all students in the branch
            $students = $this->msiswa->getByBranch($branchId);
        }
        
        $dt = '';
        $no = 1;
        
        if (!empty($students)) {
            foreach($students as $student){
                $dt .= '<tr>';
                $dt .= '<td>'.$no++.'</td>';
                $dt .= '<td>'.$student['name_student'].'</td>';
                $dt .= '<td>'.$student['nis'].'</td>';
                $dt .= '<td>'.$student['name_class'].'</td>';
                
                // Get total amaliah records for this student from new structure
                $amaliahRecordModel = new \App\Models\AmaliahRecord();
                $totalAmaliah = $amaliahRecordModel->where('id_siswa', $student['id'])->countAllResults();
                $dt .= '<td class="text-center">'.$totalAmaliah.'</td>';
                
                // Get total points for this student
                $totalPoints = $amaliahRecordModel->getTotalPoints($student['id']);
                $dt .= '<td class="text-center"><span class="badge badge-primary">'.$totalPoints.' pts</span></td>';
                
                // Get recent amaliah activity
                $recentActivity = $amaliahRecordModel->where('id_siswa', $student['id'])
                                                           ->orderBy('created_at', 'DESC')
                                                           ->first();
                if($recentActivity) {
                    $dt .= '<td>'.date('d/m/Y', strtotime($recentActivity['created_at'])).'</td>';
                } else {
                    $dt .= '<td>-</td>';
                }
                
                $dt .= '<td>
                            <a href="'.base_url('guru/laporan/detail/'.$student['id']).'" 
                                class="btn btn-sm btn-info">
                                <i class="fa fa-eye"></i> Detail
                            </a>
                        </td>';
                $dt .= '</tr>';
            }
        } else {
            $dt .= '<tr>
                        <td colspan="8" class="text-center text-muted">
                            Tidak ada data siswa di kelas ini
                        </td>
                    </tr>';
        }
        return $dt;
    }
    
    public function detail($studentId){
        $userId = session()->get('id_user');
        
        if (!$userId) {
            return redirect()->to(base_url('login'));
        }
        
        // Get guru's branch and assigned class from data_diri table
        $userQuery = $this->muser->db->query("SELECT u.branch, d.kelas as assigned_kelas FROM users u LEFT JOIN data_diri d ON u.id_user = d.user_id WHERE u.id_user = ?", [$userId]);
        $userData = $userQuery ? $userQuery->getRowArray() : null;
        $branchId = $userData ? $userData['branch'] : null;
        $assignedKelasId = $userData ? $userData['assigned_kelas'] : null;
        
        if (!$branchId) {
            return redirect()->to(base_url('guru/laporan'))->with('error', 'Anda tidak memiliki branch yang ditugaskan.');
        }
        
        // First get the student data
        $student = $this->msiswa->getByIdAndBranch($studentId, $branchId);
        
        // Verify that the student belongs to the teacher's assigned class
        if ($assignedKelasId && $student && $student['id_class'] != $assignedKelasId) {
            $student = null; // Student doesn't belong to teacher's assigned class
        }
        if(!$student) {
            return redirect()->back()->with('error', 'Siswa tidak ditemukan atau tidak berada di cabang Anda');
        }
        
        $data['title'] = 'Detail Amaliah - '.$student['name_student'];
        $data['student'] = $student;
        
        // Get all dates from tanggal table
        $allDates = $this->mamaliah->db->table('tanggal')->orderBy('tanggal', 'ASC')->get()->getResultArray();
        
        // Get all amaliah records for this student from new structure
        $amaliahRecordModel = new \App\Models\AmaliahRecord();
        $studentAmaliahRecords = $amaliahRecordModel->where('id_siswa', $studentId)->findAll();
        
        // Get form data for each record
        $formDataModel = new \App\Models\AmaliahFormData();
        $amaliahMap = [];
        foreach($studentAmaliahRecords as $record) {
            $formData = $formDataModel->getFormDataAsArray($record['id']);
            $amaliahMap[$record['id_tanggal']] = $formData;
        }
        
        // Combine all dates with corresponding amaliah data and calculate points
        $combinedData = [];
        $totalPoints = 0;
        $activeDays = 0;
        
        foreach($allDates as $date) {
            $dailyPoints = 0;
            if (isset($amaliahMap[$date['id']])) {
                $dailyPoints = $amaliahRecordModel->getDailyPoints($studentId, $date['id']);
                $totalPoints += $dailyPoints;
                $activeDays++;
            }
            
            $combinedData[] = [
                'tanggal' => $date['tanggal'],
                'id_tanggal' => $date['id'],
                'amaliah_data' => isset($amaliahMap[$date['id']]) ? $amaliahMap[$date['id']] : null,
                'daily_points' => $dailyPoints
            ];
        }
        
        $data['combinedData'] = $combinedData;
        $data['totalPoints'] = $totalPoints;
        $data['activeDays'] = $activeDays;
        
        // Get performance category
        $data['performance'] = $amaliahRecordModel->getStudentPerformanceCategory($totalPoints, $activeDays);
        
        return view('guru/amaliah_detail', $data);
    }
    
    public function export()
    {
        // Get logged in teacher data
        $userId = session()->get('id_user');
        
        if (!$userId) {
            return redirect()->to(base_url('login'));
        }
        
        // Get guru's branch and assigned class from data_diri table
        $userQuery = $this->muser->db->query("SELECT u.branch, d.kelas as assigned_kelas FROM users u LEFT JOIN data_diri d ON u.id_user = d.user_id WHERE u.id_user = ?", [$userId]);
        $userData = $userQuery ? $userQuery->getRowArray() : null;
        $branchId = $userData ? $userData['branch'] : null;
        $assignedKelasId = $userData ? $userData['assigned_kelas'] : null;
        
        // If no branch assigned, show error
        if (!$branchId) {
            return redirect()->to(base_url('guru/laporan'))->with('error', 'Anda tidak memiliki branch yang ditugaskan.');
        }
        
        // Get filter parameters
        $kelasId = $this->request->getGet('kelas');
        
        // If no kelas filter is provided but teacher has assigned class, use assigned class
        if (!$kelasId && $assignedKelasId) {
            $kelasId = $assignedKelasId;
        }
        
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