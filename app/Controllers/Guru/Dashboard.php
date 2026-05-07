<?php

namespace App\Controllers\Guru;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class Dashboard extends BaseController
{
    public function index()
    {
        // Get logged in teacher data
        $userId = session()->get('id_user');
        
        if (!$userId) {
            return redirect()->to(base_url('login'));
        }
        
        // Get teacher profile
        $data['user'] = $this->mprofil->get($userId);
        
        // Get guru's branch and assigned class from data_diri table
        $userQuery = $this->muser->db->query("SELECT u.branch, d.kelas as assigned_kelas FROM users u LEFT JOIN data_diri d ON u.id_user = d.user_id WHERE u.id_user = ?", [$userId]);
        $userData = $userQuery ? $userQuery->getRowArray() : null;
        $branchId = $userData ? $userData['branch'] : null;
        $assignedKelasId = $userData ? $userData['assigned_kelas'] : null;
        
        // Get active Hijriah year
        $activeYear = $this->mkalender->getActive();
        $data['active_year'] = $activeYear;
        
        if ($activeYear) {
            // Get amaliah data from new structure
            $amaliahRecordModel = new \App\Models\AmaliahRecord();
            
            // Get today's statistics filtered by branch and assigned class
            $data['today_stats'] = $amaliahRecordModel->getTodayStats($branchId, $assignedKelasId);
            
            // Get recent activities (last 10) filtered by branch and assigned class
            $data['recent_activities'] = $amaliahRecordModel->getRecentActivities(10, $branchId, $assignedKelasId);
            
            // Get top 5 students filtered by branch and assigned class
            $data['top_students'] = $amaliahRecordModel->getTopStudents(5, $branchId, $assignedKelasId);
            
            // Get total statistics filtered by branch and assigned class
            $data['total_stats'] = $amaliahRecordModel->getTotalStats($branchId, $assignedKelasId);
            
            // Get branch statistics (only show guru's branch)
            $data['branches_stats'] = $amaliahRecordModel->getTopBranches(1, $branchId);
        } else {
            $data['today_stats'] = [];
            $data['recent_activities'] = [];
            $data['top_students'] = [];
            $data['total_stats'] = [];
            $data['branches_stats'] = [];
        }
        
        // General statistics filtered by assigned class for the teacher
        $data['total_siswa'] = $assignedKelasId ? $this->msiswa->countByKelas($assignedKelasId) : 0;
        $data['total_kelas'] = $assignedKelasId ? 1 : 0; // Show only the assigned class
        $data['total_branch'] = 1; // Guru only sees their own branch
        
        $data['title'] = 'Dashboard Guru';
        return view('guru/dashboard', $data);
    }
}