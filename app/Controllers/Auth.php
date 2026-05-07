<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class Auth extends BaseController
{
    public function index()
    {
        if (session()->get('logged_in')) {
            $role = session()->get('role');
            if ($role == 1) {
                return redirect()->to('/admin/dashboard');
            } elseif ($role == 2) {
                return redirect()->to('/guru/dashboard');
            } elseif ($role == 3) {
                return redirect()->to('/school-admin/dashboard');
            } else {
                return redirect()->to('/unauthorized');
            }
        }

        return view('login');
    }

    public function login(){
        $username = $this->request->getVar('username');
        $password = $this->request->getVar('password');
        $remember = $this->request->getVar('remember');

        if (empty($username) || empty($password)) {
            return $this->response->setJSON([
                'status' => '002',
                'message' => 'Username dan password wajib diisi'
            ]);
        }

        $cek = $this->muser->get($username);
        $user = $this->mprofil->get($cek['id_user']);
        if ($cek && password_verify($password, $cek['password'])){
            session()->set([
                'id_user'  => $cek['id_user'],
                'username' => $cek['username'],
                'role'     => $cek['role'],
                'branch'   => $cek['branch'],
                'foto'     => $user['foto'] ?? null,
                'nama'     => $user['nama_lengkap'] ?? null,
                'logged_in'=> true
            ]);
            if ($remember) {
                $token = bin2hex(random_bytes(32));
                $this->muser->updatetoken($cek['id_user'], ['remember_token' => $token]);

                setcookie("remember_token", $token, time() + (86400 * 30), "/");
            } else {
                setcookie("remember_token", "", time() - 3600, "/");
            }

            if ($cek['role'] == '1') {
                $redirect = base_url('admin/dashboard');
            } elseif ($cek['role'] == '2') {
                $redirect = base_url('guru/dashboard');
            } elseif ($cek['role'] == '3') {
                $redirect = base_url('school-admin/dashboard');
            } else {
                $redirect = base_url('unauthorized');
            }

            return $this->response->setJSON([
                'status' => '001',
                'message' => 'Login berhasil',
                'redirect' => $redirect
            ]);
        } else {
            return $this->response->setJSON([
                'status' => '002',
                'message' => 'Username atau password salah'
            ]);
        }
    }

    public function store()
    {
        $username     = $this->request->getVar('username');
        $password     = $this->request->getVar('password');
        $nama_lengkap = $this->request->getVar('nama_lengkap');
        $role         = $this->request->getVar('role');
        $email        = $this->request->getVar('email');
        $no_hp        = $this->request->getVar('no_hp');

        // validasi sederhana
        if (empty($username) || empty($password) || empty($nama_lengkap) || empty($role)) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'Semua field wajib diisi'
            ]);
        }

        // cek username sudah ada atau belum
        $cek = $this->muser->get($username);
        if ($cek) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'Username sudah digunakan'
            ]);
        }

        // panggil fungsi store() di model
        $insert = $this->muser->store(
            $username,
            $password, // password di-hash di dalam model
            $nama_lengkap,
            $role,
            $email,
            $no_hp
        );

        if ($insert) {
            return $this->response->setJSON([
                'status'  => 'success',
                'message' => 'Akun berhasil dibuat'
            ]);
        }

        return $this->response->setJSON([
            'status'  => 'error',
            'message' => 'Gagal membuat akun'
        ]);
    }

    public function unauth(){
        $role = session()->get('role');
        $roleMap = ['1' => 'admin', '2' => 'guru', '3' => 'school_admin'];
        $currentRole = $roleMap[$role] ?? null;
        var_dump($currentRole); // akan menampilkan role yang sesuai
    }

    public function logout(){
        session()->destroy();

        if (isset($_COOKIE['remember_token'])) {
            setcookie('remember_token', '', time() - 3600, '/');
        }

        return redirect()->to('/login')->with('message', 'Anda berhasil logout.');
    }

}
