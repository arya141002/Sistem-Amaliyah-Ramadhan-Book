<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class Role extends BaseController
{
    public function index()
    {
        $data['title'] = 'Role';
        return view('user/role', $data);
    }

    public function data(){
        $role = $this->mrole->get();
        $dt = "";
        $no = 1;
        if(!empty($role)){
            foreach($role as $k){
                $dt .= '<tr>';
                $dt .= '<td>'.$no++.'</td>';
                $dt .= '<td>'.$k['nama'].'</td>';
                $dt .= '<td>
                            <a href="javascript:void(0)" 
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

    public function save(){
        $role = $this->request->getVar('role');
        $save = $this->mrole->store($role);
        if ($save == 1){
            return $this->response->setJSON([
                'status' => 001,
                'message' => 'Data Berhasil Disimpan'
            ]);
        } else {
            return $this->response->setJSON([
                'status' => 002,
                'message' => 'Data Gagal di simpan'
            ]);
        }
    }

    public function filter(){
        $id = $this->request->getVar('id');
        $filter = $this->mrole->getid($id);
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
        $nama = $this->request->getVar('role');

        $save = $this->mrole->updatex($id, $nama);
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
        $delete = $this->mrole->hapus($id);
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
}
