<?php

namespace App\Controllers\Guru;

use App\Controllers\BaseController;
use App\Models\Siswa as SiswaModel;
use App\Models\Kelas as KelasModel;
use App\Models\User as UserModel;
use Config\Services;

class Siswa extends BaseController
{
    protected $siswaModel;
    protected $kelasModel;
    protected $userModel;

    public function __construct()
    {
        $this->siswaModel = new SiswaModel();
        $this->kelasModel = new KelasModel();
        $this->userModel = new UserModel();
    }

    public function index()
    {
        // Get the authenticated teacher
        $teacherUserId = session()->get('id_user');
        $teacherBranchId = session()->get('branch');
            
        if (!$teacherUserId || !$teacherBranchId) {
            return redirect()->to('/login')->with('error', 'Anda harus login terlebih dahulu');
        }
            
        // Get teacher's assigned class from data_diri table
        $teacherProfil = $this->userModel->db->table('data_diri')->where('user_id', $teacherUserId)->get()->getRowArray();
        $teacherAssignedClassId = $teacherProfil ? $teacherProfil['kelas'] : null;
            
        // Get students from teacher's assigned class only
        $students = [];
        if ($teacherAssignedClassId) {
            $students = $this->siswaModel->where('id_class', $teacherAssignedClassId)->orderBy('name_student', 'ASC')->findAll();
        }
            
        // Get the specific class for display purposes
        $classes = [];
        if ($teacherAssignedClassId) {
            $assignedClass = $this->kelasModel->find($teacherAssignedClassId);
            if ($assignedClass) {
                $classes = [$assignedClass];
            }
        }
            
        $data = [
            'title' => 'Daftar Siswa',
            'students' => $students,
            'kelases' => $classes
        ];
            
        // Make sure BASEURLKU is available for the view
        $data['BASEURLKU'] = base_url() . '/';
    
        return view('guru/siswa', $data);
    }
    
    public function create()
    {
        $teacherUserId = session()->get('id_user');
        $teacherBranchId = session()->get('branch');
        
        if (!$teacherUserId || !$teacherBranchId) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Anda harus login terlebih dahulu']);
        }

        // Get teacher's assigned class from data_diri table
        $teacherProfil = $this->userModel->db->table('data_diri')->where('user_id', $teacherUserId)->get()->getRowArray();
        $teacherAssignedClassId = $teacherProfil ? $teacherProfil['kelas'] : null;
        
        $classes = [];
        if ($teacherAssignedClassId) {
            $assignedClass = $this->kelasModel->find($teacherAssignedClassId);
            if ($assignedClass) {
                $classes = [$assignedClass];
            }
        }
        
        return $this->response->setJSON(['status' => 'success', 'classes' => $classes]);
    }
    
    public function store()
    {
        $validation = \Config\Services::validation();

        $teacherUserId = session()->get('id_user');
        $teacherBranchId = session()->get('branch');
        
        if (!$teacherUserId || !$teacherBranchId) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Anda harus login terlebih dahulu']);
        }
        
        // Get teacher's assigned class from data_diri table
        $teacherProfil = $this->userModel->db->table('data_diri')->where('user_id', $teacherUserId)->get()->getRowArray();
        $teacherAssignedClassId = $teacherProfil ? $teacherProfil['kelas'] : null;
        
        // Validate that the teacher has an assigned class
        if (!$teacherAssignedClassId) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Anda belum memiliki kelas yang ditugaskan']);
        }
        
        $rules = [
            'name_student' => 'required|string|max_length[100]',
            'nis' => 'required|numeric|min_length[5]|max_length[20]|is_unique[siswa.nis]',
            'gender' => 'required|in_list[Laki-laki,Perempuan]',
            'birth_date' => 'permit_empty|valid_date',
            'alamat' => 'required'
        ];

        if (!$this->validate($rules)) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Validasi gagal', 'errors' => $validation->getErrors()]);
        }

        // Automatically assign the student to the teacher's assigned class
        $data = [
            'name_student' => $this->request->getPost('name_student'),
            'nis' => $this->request->getPost('nis'),
            'id_class' => $teacherAssignedClassId, // Always use the teacher's assigned class
            'gender' => $this->request->getPost('gender'),
            'tanggal_lahir' => $this->request->getPost('birth_date'),
            'alamat' => $this->request->getPost('alamat'),
            'status' => 'aktif',
            'created_at' => date('Y-m-d H:i:s')
        ];

        $result = $this->siswaModel->insert($data);
        if ($result) {
            return $this->response->setJSON(['status' => 'success', 'message' => 'Siswa berhasil ditambahkan']);
        } else {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Gagal menambahkan siswa']);
        }
    }
    
    public function edit($id)
    {
        $teacherUserId = session()->get('id_user');
        $teacherBranchId = session()->get('branch');
        
        if (!$teacherUserId || !$teacherBranchId) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Anda harus login terlebih dahulu']);
        }
        
        // Check if student belongs to teacher's class
        $student = $this->siswaModel->find($id);
        if (!$student) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Siswa tidak ditemukan']);
        }
        
        // Get teacher's assigned class from data_diri table
        $teacherProfil = $this->userModel->db->table('data_diri')->where('user_id', $teacherUserId)->get()->getRowArray();
        $teacherAssignedClassId = $teacherProfil ? $teacherProfil['kelas'] : null;
        
        if ($student['id_class'] != $teacherAssignedClassId) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Anda tidak memiliki akses ke data siswa ini']);
        }
        
        return $this->response->setJSON(['status' => 'success', 'data' => $student]);
    }
    
    public function update($id)
    {
        $validation = \Config\Services::validation();
        
        $teacherUserId = session()->get('id_user');
        $teacherBranchId = session()->get('branch');
        
        if (!$teacherUserId || !$teacherBranchId) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Anda harus login terlebih dahulu']);
        }
        
        // Check if student belongs to teacher's class
        $student = $this->siswaModel->find($id);
        if (!$student) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Siswa tidak ditemukan']);
        }
        
        // Get teacher's assigned class from data_diri table
        $teacherProfil = $this->userModel->db->table('data_diri')->where('user_id', $teacherUserId)->get()->getRowArray();
        $teacherAssignedClassId = $teacherProfil ? $teacherProfil['kelas'] : null;
        
        if ($student['id_class'] != $teacherAssignedClassId) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Anda tidak memiliki akses ke data siswa ini']);
        }
        
        $rules = [
            'name_student' => 'required|string|max_length[100]',
            'nis' => 'required|numeric|min_length[5]|max_length[20]|is_unique[siswa.nis,id,' . $id . ']',
            'gender' => 'required|in_list[Laki-laki,Perempuan]',
            'birth_date' => 'permit_empty|valid_date',
            'alamat' => 'required'
        ];
        
        if (!$this->validate($rules)) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Validasi gagal', 'errors' => $validation->getErrors()]);
        }
        
        $data = [
            'name_student' => $this->request->getPost('name_student'),
            'nis' => $this->request->getPost('nis'),
            'gender' => $this->request->getPost('gender'),
            'tanggal_lahir' => $this->request->getPost('birth_date'),
            'alamat' => $this->request->getPost('alamat')
        ];
        
        $result = $this->siswaModel->update($id, $data);
        if ($result) {
            return $this->response->setJSON(['status' => 'success', 'message' => 'Siswa berhasil diperbarui']);
        } else {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Gagal memperbarui siswa']);
        }
    }
    
    public function delete($id)
    {
        $teacherUserId = session()->get('id_user');
        $teacherBranchId = session()->get('branch');
        
        if (!$teacherUserId || !$teacherBranchId) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Anda harus login terlebih dahulu']);
        }
        
        // Check if student belongs to teacher's class
        $student = $this->siswaModel->find($id);
        if (!$student) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Siswa tidak ditemukan']);
        }
        
        // Get teacher's assigned class from data_diri table
        $teacherProfil = $this->userModel->db->table('data_diri')->where('user_id', $teacherUserId)->get()->getRowArray();
        $teacherAssignedClassId = $teacherProfil ? $teacherProfil['kelas'] : null;
        
        if ($student['id_class'] != $teacherAssignedClassId) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Anda tidak memiliki akses ke data siswa ini']);
        }
        
        $result = $this->siswaModel->delete($id);
        if ($result) {
            return $this->response->setJSON(['status' => 'success', 'message' => 'Siswa berhasil dihapus']);
        } else {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Gagal menghapus siswa']);
        }
    }

    
}