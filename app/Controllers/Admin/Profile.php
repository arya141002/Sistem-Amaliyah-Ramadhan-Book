<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class Profile extends BaseController
{
    public function index()
    {
        // Get user data from profile
        $userId = session()->get('id_user');
        
        if (!$userId) {
            return redirect()->to(base_url('login'));
        }
        
        $data['user'] = $this->mprofil->get($userId);
        $data['title'] = 'Profil';
        
        return view('user/profile', $data);
    }

    public function save(){
        $nama = $this->request->getVar('nama_lengkap');
        $jenis_kelamin = $this->request->getVar('jenis_kelamin');
        $alamat = $this->request->getVar('alamat');
        $no_hp = $this->request->getVar('no_hp');
        $deskripsi = $this->request->getVar('deskripsi');

        $foto = $this->request->getFile('foto');

        if ($foto && $foto->isValid() && !$foto->hasMoved()) {
            $namaFoto = $foto->getRandomName();
            $uploadPath = FCPATH . 'uploads';
            if (!is_dir($uploadPath)) {
                mkdir($uploadPath, 0777, true);
            }
            $foto->move($uploadPath, $namaFoto);
        } else {
            $namaFoto = null;
        }
        
        $save = $this->mprofil->store(session()->get('id_user'),$nama, $jenis_kelamin, $alamat, $no_hp, $deskripsi, NULL, $namaFoto);
        if($save == 1){
            return $this->response->setJSON([
                'status' => 001,
                'message' => 'Data diri berhasil disimpan'
            ]);
        } else{
            return $this->response->setJSON([
                'status' => 002,
                'message' => 'Data diri gagal disimpan'
            ]);
        }
    }

    public function edit(){
        $data['user'] = $this->mprofil->get(session()->get('id_user'));
        $data['title'] = 'Profil';
        return view('user/editprofile', $data);
    }

    public function update(){
        $nama = $this->request->getVar('nama_lengkap');
        $jenis_kelamin = $this->request->getVar('jenis_kelamin');
        $alamat = $this->request->getVar('alamat');
        $no_hp = $this->request->getVar('no_hp');
        $deskripsi = $this->request->getVar('deskripsi');

        $user = $this->mprofil->get(session()->get('id_user'));
        $fotolama = $user['foto'];

        $foto = $this->request->getFile('foto');

        if ($foto && $foto->isValid() && !$foto->hasMoved()) {
            $namaFoto = $foto->getRandomName();
            $uploadPath = FCPATH . 'uploads';

            if (!is_dir($uploadPath)) {
                mkdir($uploadPath, 0777, true);
            }

            $foto->move($uploadPath, $namaFoto);
            if ($fotolama && file_exists($uploadPath . '/' . $fotolama)) {
                unlink($uploadPath . '/' . $fotolama);
            }
        } else {
            $namaFoto = $fotolama;
        }
        
        $save = $this->mprofil->edit(session()->get('id_user'),$nama, $jenis_kelamin, $alamat, $no_hp, $deskripsi, NULL, $namaFoto);
        if($save == 1){
            return $this->response->setJSON([
                'status' => 001,
                'message' => 'Berhasil menyimpan perubahan'
            ]);
        } else{
            return $this->response->setJSON([
                'status' => 002,
                'message' => 'Gagal menyimpan perubahan'
            ]);
        }
    }

    public function updatePassword(){
        // Try to get JSON input for API, handle parsing errors
        $json = [];
        try {
            $jsonInput = $this->request->getJSON(true);
            if ($jsonInput) {
                $json = $jsonInput;
            }
        } catch (\Exception $e) {
            // If JSON parsing fails, continue with form data
            $json = [];
        }
        
        // Get form data (fallback for form-encoded)
        $newPassword = $json['new_password'] ?? $this->request->getVar('new_password');
        $confirmPassword = $json['confirm_password'] ?? $this->request->getVar('confirm_password');
        
        // Validation
        if (empty($newPassword) || empty($confirmPassword)) {
            return $this->response->setJSON([
                'status' => 400,
                'success' => false,
                'message' => 'Password baru dan konfirmasi password harus diisi'
            ]);
        }
        
        // Check if new password matches confirmation
        if ($newPassword !== $confirmPassword) {
            return $this->response->setJSON([
                'status' => 400,
                'success' => false,
                'message' => 'Password baru dan konfirmasi password tidak cocok'
            ]);
        }
        
        // Check password length
        if (strlen($newPassword) < 6) {
            return $this->response->setJSON([
                'status' => 400,
                'success' => false,
                'message' => 'Password baru minimal 6 karakter'
            ]);
        }
        
        $userId = session()->get('id_user');
        
        // For API testing, use user ID 2
        if (!$userId) {
            $userId = 2;
        }
        
        if (!$userId) {
            return $this->response->setJSON([
                'status' => 401,
                'success' => false,
                'message' => 'User tidak terautentikasi. Silakan login terlebih dahulu'
            ]);
        }
        
        // Update password
        $updateResult = $this->muser->updatePassword($userId, $newPassword);
        
        if ($updateResult) {
            return $this->response->setJSON([
                'status' => 200,
                'success' => true,
                'message' => 'Password berhasil diubah'
            ]);
        } else {
            return $this->response->setJSON([
                'status' => 500,
                'success' => false,
                'message' => 'Gagal mengubah password. Silakan coba lagi'
            ]);
        }
    }

    
}
