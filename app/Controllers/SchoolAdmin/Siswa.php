<?php

namespace App\Controllers\SchoolAdmin;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class Siswa extends BaseController
{
    public function index()
    {
        $data['title'] = 'Daftar Siswa';
        $branchId = session()->get('branch');
        $data['kelases'] = $this->mkelas->getByBranch($branchId);
        return view('schooladmin/siswa', $data);
    }

    public function data(){
        $branchId = session()->get('branch');
        $siswas = $this->msiswa->getByBranch($branchId);
        $dt = '';
        $no = 1;
        if (!empty($siswas)) {
            foreach($siswas as $siswa){
                $dt .= '<tr>';
                $dt .= '<td>'.$no++.'</td>';
                $dt .= '<td>'.$siswa['name_student'].'</td>';
                $dt .= '<td>'.$siswa['nis'].'</td>';
                $dt .= '<td>'.$siswa['gender'].'</td>';
                $dt .= '<td>'.$siswa['tanggal_lahir'].'</td>';
                $dt .= '<td>'.$siswa['alamat'].'</td>';
                $dt .= '<td>'.$siswa['name_class'].'</td>';
                $dt .= '<td>
                            <a href="javascript:void(0)" 
                                class="btn btn-sm btn-warning me-1 btnEdit" onclick="showEditModal(' . $siswa['id'] . ')">
                                <i class="fa fa-edit"></i> Edit
                            </a>
                            <a href="javascript:void(0);" 
                            onclick="hapus(' . $siswa['id'] . ')" 
                            class="btn btn-sm btn-danger">
                                <i class="fa fa-trash"></i> Hapus
                            </a>
                        </td>';
                $dt .= '</tr>';
            }
        } else {
            $dt .= '<tr>
                        <td colspan="8" class="text-center text-muted">
                            Tidak ada data siswa
                        </td>
                    </tr>';
        }
        return $dt;
    }

    public function count(){
        $branchId = session()->get('branch');
        $count = $this->msiswa->countByBranch($branchId);
        return $this->response->setJSON(['count' => $count]);
    }

    public function save(){
        $name_student = $this->request->getVar('name_student');
        $nis = $this->request->getVar('nis');
        $id_class = $this->request->getVar('id_class');
        $alamat = $this->request->getVar('alamat');
        $gender = $this->request->getVar('gender');
        $tanggal_lahir = $this->request->getVar('tanggal_lahir');
        
        $branchId = session()->get('branch');
        
        // Validate that the class belongs to the current branch
        $kelas = $this->mkelas->getid($id_class);
        if (!$kelas || $kelas['id_school'] != $branchId) {
            return $this->response->setJSON([
                'status' => 002,
                'message' => 'Kelas tidak valid untuk cabang Anda'
            ]);
        }
        
        // Check if NIS already exists
        $existingSiswa = $this->msiswa->getid2($nis);
        if ($existingSiswa) {
            return $this->response->setJSON([
                'status' => 002,
                'message' => 'NIS sudah digunakan oleh siswa lain'
            ]);
        }
        
        $save = $this->msiswa->store($name_student, $nis, $id_class, $alamat, $gender, $tanggal_lahir);
        if($save == 1){
            return $this->response->setJSON([
                'status' => '001',
                'message' => 'Siswa Berhasil Ditambahkan'
            ]);
        } else {
            return $this->response->setJSON([
                'status' => '002',
                'message' => 'Siswa Gagal ditambahkan'
            ]);
        }
    }

    public function edit(){
        $id = $this->request->getVar('id');
        $filter = $this->msiswa->getid($id);
        
        if($filter){
            return $this->response->setJSON([
                'status' => '001',
                'message' => 'Data berhasil di ambil',
                'data' => $filter
            ]);
        } else {
            return $this->response->setJSON([
                'status' => '002',
                'message' => 'Data tidak ada'
            ]);
        }
    }

    public function update(){
        $id = $this->request->getVar('id');
        $name_student = $this->request->getVar('name_student');
        $nis = $this->request->getVar('nis');
        $id_class = $this->request->getVar('id_class');
        $alamat = $this->request->getVar('alamat');
        $tanggal_lahir = $this->request->getVar('tanggal_lahir');
        $gender = $this->request->getVar('gender');
        
        $branchId = session()->get('branch');
        
        // Validate that the class belongs to the current branch
        $kelas = $this->mkelas->getid($id_class);
        if (!$kelas || $kelas['id_school'] != $branchId) {
            return $this->response->setJSON([
                'status' => '002',
                'message' => 'Kelas tidak valid untuk cabang Anda'
            ]);
        }
        
        $save = $this->msiswa->updatex($id, $name_student, $nis, $id_class, $alamat, $tanggal_lahir, $gender);
        if($save == 1){
            return $this->response->setJSON([
                'status' => '001',
                'message' => 'Data Siswa Berhasil di Update'
            ]);
        } else {
            return $this->response->setJSON([
                'status' => '002',
                'message' => 'Data siswa gagal di Update'
            ]);
        }
    }

    public function hapus(){
        $id = $this->request->getVar('id');
        
        $delete = $this->msiswa->hapus($id);
        if($delete == 1){
            return $this->response->setJSON([
                'status' => '001',
                'message' => 'Siswa Berhasil Dihapus'
            ]);
        } else {
            return $this->response->setJSON([
                'status' => '002',
                'message' => 'Siswa Gagal Dihapus'
            ]);
        }
    }
}
