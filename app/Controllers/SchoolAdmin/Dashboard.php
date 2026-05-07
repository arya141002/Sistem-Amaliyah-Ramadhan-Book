<?php

namespace App\Controllers\SchoolAdmin;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class Dashboard extends BaseController
{
    public function index()
    {
        $data['title'] = 'School Admin Dashboard';
        $data['user_name'] = session()->get('nama');
        $data['user_branch'] = $this->getUserBranch();
        
        // Get amaliah statistics for the school admin's branch
        $branchId = session()->get('branch');
        $amaliahRecordModel = new \App\Models\AmaliahRecord();
        $data['amaliah_stats'] = $amaliahRecordModel->getTotalStats($branchId);
        $data['top_students'] = $amaliahRecordModel->getTopStudents(5, $branchId);
        $data['recent_activities'] = $amaliahRecordModel->getRecentActivities(10, $branchId);
        
        return view('schooladmin/dashboard', $data);
    }
    
    private function getUserBranch()
    {
        $userId = session()->get('id_user');
        $sql = "SELECT b.nama_branch 
                FROM users u 
                LEFT JOIN branch b ON u.branch = b.id 
                WHERE u.id_user = ?";
        $dt = $this->muser->db->query($sql, [$userId]);
        $result = $dt->getRowArray();
        return $result ? $result['nama_branch'] : 'Belum ditentukan';
    }
    
    public function profile()
    {
        $data['title'] = 'School Admin Profile';
        $userId = session()->get('id_user');
        $data['user'] = $this->muser->getbyid($userId);
        
        return view('schooladmin/profile', $data);
    }
    
    public function updateProfile()
    {
        $id = session()->get('id_user');
        $nama_lengkap = $this->request->getVar('nama_lengkap');
        $email = $this->request->getVar('email');
        $no_hp = $this->request->getVar('no_hp');
        
        // Get school admin role ID
        $schoolAdminRoleId = $this->mrole->createSchoolAdminRoleIfNotExists();
        $role = $schoolAdminRoleId;
        $branch = session()->get('branch'); // Keep current branch
        
        $save = $this->muser->updatedata($id, session()->get('username'), $branch, $role, $email, $no_hp);
        if($save == 1){
            // Update session data
            session()->set([
                'nama' => $nama_lengkap,
                'email' => $email,
                'no_hp' => $no_hp
            ]);
            
            return $this->response->setJSON([
                'status' => 001,
                'message' => 'Profile Berhasil di Update'
            ]);
        } else {
            return $this->response->setJSON([
                'status' => 002,
                'message' => 'Profile gagal di Update'
            ]);
        }
    }
}