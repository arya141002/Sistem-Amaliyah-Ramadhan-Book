<?php

namespace App\Controllers\SchoolAdmin;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class Guru extends BaseController
{
    public function index()
    {
        $data['title'] = 'Daftar Guru';
        $branchId = session()->get('branch');
        $data['kelases'] = $this->mkelas->getByBranch($branchId);
        return view('schooladmin/guru', $data);
    }

    public function data(){
        $branchId = session()->get('branch');
        $gurus = $this->mguru->getByBranch($branchId);
        $dt = '';
        $no = 1;
        if (!empty($gurus)) {
            foreach($gurus as $guru){
                $dt .= '<tr>';
                $dt .= '<td>'.$no++.'</td>';
                $dt .= '<td>'.$guru['username'].'</td>';
                $dt .= '<td>'.$guru['nama_lengkap'].'</td>';
                $dt .= '<td>'.$guru['email'].'</td>';
                $dt .= '<td>'.(isset($guru['user_no_hp']) ? $guru['user_no_hp'] : (isset($guru['no_hp']) ? $guru['no_hp'] : '')).'</td>';
                $dt .= '<td>'.$guru['name_class'].'</td>';
                $dt .= '<td>
                            <a href="javascript:void(0)" 
                                class="btn btn-sm btn-warning me-1 btnEdit" onclick="showEditModal(' . $guru['id_user'] . ')">
                                <i class="fa fa-edit"></i> Edit
                            </a>
                            <a href="javascript:void(0);" 
                            onclick="hapus(' . $guru['id_user'] . ')" 
                            class="btn btn-sm btn-danger">
                                <i class="fa fa-trash"></i> Hapus
                            </a>
                        </td>';
                $dt .= '</tr>';
            }
        } else {
            $dt .= '<tr>
                        <td colspan="7" class="text-center text-muted">
                            Tidak ada data guru
                        </td>
                    </tr>';
        }
        return $dt;
    }

    public function count(){
        $branchId = session()->get('branch');
        $count = $this->mguru->countByBranch($branchId);
        return $this->response->setJSON(['count' => $count]);
    }

    public function save(){
        $username = $this->request->getVar('username');
        $password = $this->request->getVar('password');
        $nama_lengkap = $this->request->getVar('nama_lengkap');
        $email = $this->request->getVar('email');
        $no_hp = $this->request->getVar('no_hp');
        $kelas = $this->request->getVar('kelas');
        
        $branchId = session()->get('branch');
        $role = 2; // Guru role ID

        // Validate password length
        if (strlen($password) < 6) {
            return $this->response->setJSON([
                'status' => 002,
                'message' => 'Password minimal 6 karakter'
            ]);
        }

        // Check if username already exists
        $existingUser = $this->muser->get($username);
        if ($existingUser) {
            return $this->response->setJSON([
                'status' => 002,
                'message' => 'Username sudah digunakan'
            ]);
        }

        // Save user data
        $save = $this->muser->store2($username, $password, $nama_lengkap, $branchId, $role, $email, $no_hp);
        if ($save == 1){
            // Get the newly created user ID
            $newUser = $this->muser->get($username);
            $userId = $newUser['id_user'];
            
            // Save profile data
            $sql = "INSERT INTO data_diri (user_id, nama_lengkap, kelas, created_at) VALUES (?, ?, ?, NOW())";
            $this->muser->db->query($sql, [$userId, $nama_lengkap, $kelas]);
            
            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Guru Berhasil Ditambahkan'
            ]);
        } else {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Guru Gagal ditambahkan'
            ]);
        }
    }

    public function edit(){
        $id = $this->request->getVar('id');
        $filter = $this->mguru->getid($id);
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
        $password = $this->request->getVar('password');
        $nama_lengkap = $this->request->getVar('nama_lengkap');
        $email = $this->request->getVar('email');
        $no_hp = $this->request->getVar('no_hp');
        $kelas = $this->request->getVar('kelas');
        
        $branchId = session()->get('branch');
        $role = 2; // Guru role ID

        // Update user data (excluding nama_lengkap to handle separately)
        $save = $this->muser->updatedata($id, $username, $branchId, $role, $email, $no_hp);
        
        // Update password if provided
        if (!empty($password)) {
            $this->muser->updatePassword($id, $password);
        }
        
        if($save == 1){
            // Update profile data (nama_lengkap and kelas)
            $sql = "UPDATE data_diri SET nama_lengkap = ?, kelas = ?, updated_at = NOW() WHERE user_id = ?";
            $this->muser->db->query($sql, [$nama_lengkap, $kelas, $id]);
            
            // Also update nama_lengkap in users table to keep data consistent
            $sql2 = "UPDATE users SET nama_lengkap = ?, updated_at = NOW() WHERE id_user = ?";
            $this->muser->db->query($sql2, [$nama_lengkap, $id]);
            
            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Data Guru Berhasil di Update'
            ]);
        } else {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Data guru gagal di Update'
            ]);
        }
    }

    public function hapus(){
        $id = $this->request->getVar('id');
        
        // Check if user exists before attempting deletion
        $user = $this->muser->getbyid($id);
        if (!$user) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Data guru tidak ditemukan'
            ]);
        }
        
        $delete = $this->muser->hapus($id);
        if($delete == 1){
            // Also delete profile data
            $sql = "DELETE FROM data_diri WHERE user_id = ?";
            $this->muser->db->query($sql, [$id]);
            
            return $this->response->setJSON([
                'status' => '001',
                'message' => 'Guru Berhasil Dihapus'
            ]);
        } else {
            return $this->response->setJSON([
                'status' => '002',
                'message' => 'Guru Gagal Dihapus'
            ]);
        }
    }
}
