<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class SchoolAdmin extends BaseController
{
    public function index()
    {
        $data['title'] = 'School Admin Management';
        $data['branches'] = $this->mbranch->get(); // Get all branches
        
        // Ensure School Admin role exists
        $this->mrole->createSchoolAdminRoleIfNotExists();
        
        return view('user/school_admin', $data);
    }

    public function data(){
        // Get or create school admin role ID
        $schoolAdminRoleId = $this->mrole->createSchoolAdminRoleIfNotExists();
        $roleId = $schoolAdminRoleId;
        
        $admins = $this->muser->getbyschooladmin($roleId);
        $dt = '';
        $no = 1;
        if (!empty($admins)) {
            foreach($admins as $admin){
                $dt .= '<tr>';
                $dt .= '<td>'.$no++.'</td>';
                $dt .= '<td>'.$admin['username'].'</td>';
                $dt .= '<td>'.$admin['nama_lengkap'].'</td>';
                $dt .= '<td>'.$admin['email'].'</td>';
                $dt .= '<td>'.$admin['no_hp'].'</td>';
                $dt .= '<td>'.(isset($admin['branch_name']) ? $admin['branch_name'] : '-').'</td>';
                $dt .= '<td>'.date('d-m-Y H:i', strtotime($admin['created_at'])).'</td>';
                $dt .= '<td>
                            <a href="javascript:void(0)" 
                                class="btn btn-sm btn-warning me-1 btnEdit" onclick="edit(' . $admin['id_user'] . ')">
                                <i class="fa fa-edit"></i> Edit
                            </a>
                            <a href="javascript:void(0)" 
                                class="btn btn-sm btn-info me-1 btnChangePassword" 
                                data-id="' . $admin['id_user'] . '" 
                                data-username="' . $admin['username'] . '">
                                <i class="fa fa-key"></i> Ubah Password
                            </a>
                            <a href="javascript:void(0);" 
                            onclick="hapus(' . $admin['id_user'] . ')" 
                            class="btn btn-sm btn-danger">
                                <i class="fa fa-trash"></i> Hapus
                            </a>
                        </td>';
                $dt .= '</tr>';
            }
        } else {
            $dt .= '<tr>
                        <td colspan="8" class="text-center text-muted">
                            Tidak ada data school admin
                        </td>
                    </tr>';
        }
        return $dt;
    }

    public function save(){
        $username = $this->request->getVar('username');
        $password = $this->request->getVar('password');
        $nama_lengkap = $this->request->getVar('nama_lengkap');
        $email = $this->request->getVar('email');
        $no_hp = $this->request->getVar('no_hp');
        $branch = $this->request->getVar('branch');
        
        // Force role to school admin role ID
        $schoolAdminRoleId = $this->mrole->createSchoolAdminRoleIfNotExists();
        $role = $schoolAdminRoleId;

        // Check if username already exists
        $existingUser = $this->muser->get($username);
        if ($existingUser) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Username sudah digunakan'
            ]);
        }

        // Use store2 method which accepts role ID and branch
        $save = $this->muser->store2($username, $password, $nama_lengkap, $branch, $role, $email, $no_hp);
        if ($save == 1){
            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'School Admin Berhasil Ditambahkan'
            ]);
        } else {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'School Admin Gagal ditambahkan'
            ]);
        }
    }

    public function filter(){
        $id = $this->request->getVar('id');
        $filter = $this->muser->getbyid($id);
        if($filter){
            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Data berhasil di ambil',
                'data' => $filter
            ]);
        } else {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Data tidak ada'
            ]);
        }
    }

    public function update(){
        $id = $this->request->getVar('id');
        $username = $this->request->getVar('username');
        $nama_lengkap = $this->request->getVar('nama_lengkap');
        $email = $this->request->getVar('email');
        $no_hp = $this->request->getVar('no_hp');
        $branch = $this->request->getVar('branch');
        
        // Force role to school admin role ID
        $schoolAdminRoleId = $this->mrole->createSchoolAdminRoleIfNotExists();
        $role = $schoolAdminRoleId;

        // Check if username already exists for other users
        $existingUser = $this->muser->get($username);
        if ($existingUser && $existingUser['id_user'] != $id) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Username sudah digunakan oleh user lain'
            ]);
        }

        $save = $this->muser->updatedata($id, $username, $branch, $role, $email, $no_hp);
        if($save == 1){
            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Data School Admin Berhasil di Update'
            ]);
        } else {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Data school admin gagal di Update'
            ]);
        }
    }

    public function hapus(){
        $id = $this->request->getVar('id');
        
        // Prevent deleting own account
        if ($id == session()->get('id_user')) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Tidak bisa menghapus akun sendiri'
            ]);
        }

        $delete = $this->muser->hapus($id);
        if($delete == 1){
            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'School Admin Berhasil Dihapus'
            ]);
        } else {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'School Admin Gagal Dihapus'
            ]);
        }
    }

    public function changepassword(){
        $id = $this->request->getVar('id');
        $new_password = $this->request->getVar('new_password');

        $update = $this->muser->updatePassword($id, $new_password);
        if($update == 1){
            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Password Berhasil Diubah'
            ]);
        } else {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Password Gagal Diubah'
            ]);
        }
    }
}