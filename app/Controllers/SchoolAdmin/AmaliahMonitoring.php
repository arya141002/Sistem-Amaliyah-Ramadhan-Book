<?php

namespace App\Controllers\SchoolAdmin;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class AmaliahMonitoring extends BaseController
{
    public function index()
    {
        $data['title'] = 'Monitoring Amaliah Ramadhan';
        $branchId = session()->get('branch');
        
        // Get classes in the branch
        $data['classes'] = $this->mkelas->getByBranch($branchId);
                
        // Get form elements to pass to view for dynamic column generation
        $db = \Config\Database::connect();
        $data['formElements'] = $db->table('amaliah_form_elements')->orderBy('order_position', 'ASC')->get()->getResultArray();
                
        return view('schooladmin/amaliah_monitoring', $data);
    }

    public function data(){
        $branchId = session()->get('branch');
        $classId = $this->request->getVar('class_id');
        
        // Get students either by specific class or all students in branch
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
                            <a href="'.base_url('school-admin/amaliah-monitoring/detail/'.$student['id']).'" 
                                class="btn btn-sm btn-info">
                                <i class="fa fa-eye"></i> Detail
                            </a>
                        </td>';
                $dt .= '</tr>';
            }
        } else {
            $dt .= '<tr>
                        <td colspan="6" class="text-center text-muted">
                            Tidak ada data siswa di kelas ini
                        </td>
                    </tr>';
        }
        return $dt;
    }

    public function detail($studentId){
        $branchId = session()->get('branch');
        
        // Verify that the student belongs to the current branch
        $student = $this->msiswa->getByIdAndBranch($studentId, $branchId);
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
        
        return view('schooladmin/amaliah_detail', $data);
    }
    
    public function count(){
        $branchId = session()->get('branch');
        $count = $this->mamaliah->countByBranch($branchId);
        return $this->response->setJSON(['count' => $count]);
    }
}