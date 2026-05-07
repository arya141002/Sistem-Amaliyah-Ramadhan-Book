<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class Kelas extends BaseController
{
    public function index()
    {
        $data['title'] = 'Class';
        $data['branch'] = $this->mbranch->get();
        return view('user/kelas', $data);
    }

    public function data(){
        $kelas = $this->mkelas->get();
        $dt = "";
        $no = 1;
        if(!empty($kelas)){
            foreach($kelas as $k){
                $dt .= '<tr>';
                $dt .= '<td>'.$no++.'</td>';
                $dt .= '<td>'.$k['name_class'].'</td>';
                $dt .= '<td>'.$k['nama_branch'].'</td>';
                $dt .= '<td><a href="javascript:void(0)" 
                                class="btn btn-sm btn-warning me-1 btnEdit" onclick="edit(' . $k['id'] . ')">
                                <i class="fa fa-edit"></i> Edit
                            </a>
                            <a href="javascript:void(0);" 
                            onclick="hapus(' . $k['id'] . ')" 
                            class="btn btn-sm btn-danger">
                                <i class="fa fa-trash"></i> Hapus
                            </a>
                        </td>';
                $dt .= '</tr>';
            }
        } else {
               $dt .= '<tr>
                        <td colspan="5" class="text-center text-muted">
                            Tidak ada data
                        </td>
                    </tr>';
        }

        return $dt;
    }

    public function store(){
        $branch = $this->request->getVar('branch');
        $kelas = $this->request->getVar('kelas');
        $tingkat = $this->request->getVar('tingkat');

        $save = $this->mkelas->store($branch, $kelas, $tingkat);
        if($save == 1){
            return $this->response->setJSON([
                'status' => 001,
                'message' => 'Data Berhasil Disimpan'
            ]);
        } else {
            return $this->response->setJSON([
                'status' => 002,
                'message' => 'Data Gagal Disimpan'
            ]);
        }
    }

    public function filter(){
        $id = $this->request->getVar('id');
        $filter = $this->mkelas->getid($id);
        if($filter){
            return $this->response->setJSON([
                'status' => 001,
                'message' => 'Data berhasil di ambil',
                'data' => $filter
            ]);
        } else {
            return $this->response->setJSON([
                'status' => 002,
                'message' => 'Data tidak ada'
            ]);
        }
    }

    public function update(){
        $id = $this->request->getVar('id');
        $branch = $this->request->getVar('branch');
        $kelas = $this->request->getVar('kelas');
        $tingkat = $this->request->getVar('tingkat');

        $save = $this->mkelas->updatex($id, $branch, $kelas, $tingkat);
        if($save == 1){
            return $this->response->setJSON([
                'status' => 001,
                'message' => 'Data Berhasil Diupdate'
            ]);
        } else {
            return $this->response->setJSON([
                'status' => 002,
                'message' =>'Data Gagal Diupdate'
            ]);
        }
    }

    public function hapus(){
        $id = $this->request->getVar('id');
        $delete = $this->mkelas->hapus($id);
        if($delete == 1){
            return $this->response->setJSON([
                'status' => 001,
                'message' => 'Data Berhasil Dihapus'
            ]);
        } else {
            return $this->response->setJSON([
                'status' => 002,
                'message' => 'Data Gagal Dihapus'
            ]);
        }
    }

    public function Bybranch(){
        $id = $this->request->getVar('id');
        $filter = $this->mkelas->getbranch($id);
        if($filter){
            return $this->response->setJSON([
                'status' => 001,
                'message' => 'Data Tersedia',
                'data' => $filter
            ]);
        } else{
            return $this->response->setJSON([
                'status' => 002,
                'message' => 'Data tidak tersedia'
            ]);
        }
    }
}
