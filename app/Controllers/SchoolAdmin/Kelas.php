<?php

namespace App\Controllers\SchoolAdmin;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class Kelas extends BaseController
{
    public function index()
    {
        $data['title'] = 'Daftar Kelas';
        $branchId = session()->get('branch');
        $data['gurus'] = $this->mguru->getByBranch($branchId);
        return view('schooladmin/kelas', $data);
    }

    public function data(){
        $branchId = session()->get('branch');
        $kelases = $this->mkelas->getByBranch($branchId);
        $dt = '';
        $no = 1;
        if (!empty($kelases)) {
            foreach($kelases as $kelas){
                $dt .= '<tr>';
                $dt .= '<td>'.$no++.'</td>';
                $dt .= '<td>'.$kelas['name_class'].'</td>';
                $dt .= '<td>'.$kelas['tingkat'].'</td>';
                $dt .= '<td>
                            <a href="javascript:void(0)" 
                                class="btn btn-sm btn-warning me-1 btnEdit" onclick="showEditModal(' . $kelas['id'] . ')">
                                <i class="fa fa-edit"></i> Edit
                            </a>
                            <a href="javascript:void(0);" 
                            onclick="hapus(' . $kelas['id'] . ')" 
                            class="btn btn-sm btn-danger">
                                <i class="fa fa-trash"></i> Hapus
                            </a>
                        </td>';
                $dt .= '</tr>';
            }
        } else {
            $dt .= '<tr>
                        <td colspan="4" class="text-center text-muted">
                            Tidak ada data kelas
                        </td>
                    </tr>';
        }
        return $dt;
    }

    public function save(){
        $name_class = $this->request->getVar('name_class');
        $tingkat = $this->request->getVar('tingkat');
        
        $branchId = session()->get('branch');

        // Check if class name already exists in the same branch
        $existingClass = $this->mkelas->checkClassExists($name_class, $branchId);
        if ($existingClass) {
            return $this->response->setJSON([
                'status' => '002',
                'message' => 'Nama kelas sudah digunakan di cabang ini'
            ]);
        }

        $save = $this->mkelas->storeWithGuru($name_class, $branchId, $tingkat, null);
        if($save == 1){
            return $this->response->setJSON([
                'status' => '001',
                'message' => 'Kelas Berhasil Ditambahkan'
            ]);
        } else {
            return $this->response->setJSON([
                'status' => '002',
                'message' => 'Kelas Gagal ditambahkan'
            ]);
        }
    }

    public function edit(){
        $id = $this->request->getVar('id');
        $filter = $this->mkelas->getWithGuru($id);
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
        $name_class = $this->request->getVar('name_class');
        $tingkat = $this->request->getVar('tingkat');
        
        $branchId = session()->get('branch');

        // Check if class name already exists for other classes in the same branch
        $existingClass = $this->mkelas->checkClassExistsForUpdate($name_class, $branchId, $id);
        if ($existingClass) {
            return $this->response->setJSON([
                'status' => '002',
                'message' => 'Nama kelas sudah digunakan oleh kelas lain di cabang ini'
            ]);
        }

        $save = $this->mkelas->updateWithGuru($id, $name_class, $tingkat, null);
        if($save == 1){
            return $this->response->setJSON([
                'status' => '001',
                'message' => 'Data Kelas Berhasil di Update'
            ]);
        } else {
            return $this->response->setJSON([
                'status' => '002',
                'message' => 'Data kelas gagal di Update'
            ]);
        }
    }

    public function hapus(){
        $id = $this->request->getVar('id');
        
        $delete = $this->mkelas->hapus($id);
        if($delete == 1){
            return $this->response->setJSON([
                'status' => '001',
                'message' => 'Kelas Berhasil Dihapus'
            ]);
        } else {
            return $this->response->setJSON([
                'status' => '002',
                'message' => 'Kelas Gagal Dihapus'
            ]);
        }
    }
    
    public function count(){
        $branchId = session()->get('branch');
        $count = $this->mkelas->countByBranch($branchId);
        return $this->response->setJSON(['count' => $count]);
    }
}