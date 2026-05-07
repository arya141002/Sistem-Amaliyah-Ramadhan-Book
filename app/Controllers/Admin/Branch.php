<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class Branch extends BaseController
{
    public function index()
    {
        $data['title'] = 'Branch';
        return view('user/branch', $data);
    }

    public function data(){
        $branch = $this->mbranch->get();
        $dt = '';
        $no = 1;
        if (!empty($branch)) {
            foreach($branch as $k){
                $dt .= '<tr>';
                $dt .= '<td>'.$no++.'</td>';
                $dt .= '<td>'.$k['nama_branch'].'</td>';
                $dt .= '<td>'.$k['address'].'</td>';
                $dt .= '<td>
                            <img src="' . BASEURLKU . '/branch/' . $k['image'] . '" 
                            alt="gambar" 
                            style="width:80px; height:80px; object-fit:cover; border-radius:6px;">
                        </td>';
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
        $nama = $this->request->getVar('nama_branch');
        $alamat = $this->request->getVar('alamat');
        $foto = $this->request->getFile('foto');
        if ($foto && $foto->isValid() && !$foto->hasMoved()) {
            $namaFoto = $foto->getRandomName();
            $uploadPath = FCPATH . 'branch';
            if (!is_dir($uploadPath)) {
                mkdir($uploadPath, 0777, true);
            }
            $foto->move($uploadPath, $namaFoto);
        } else {
            $namaFoto = null;
        }

        $save = $this->mbranch->store($nama, $alamat, $namaFoto);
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
        $filter = $this->mbranch->getid($id);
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
        $nama = $this->request->getVar('nama_branch');
        $alamat = $this->request->getVar('alamat');
        $foto = $this->request->getFile('foto');

        $branch = $this->mbranch->getid($id);
        $fotolama = $branch['image'];
        if ($foto && $foto->isValid() && !$foto->hasMoved()) {
            $namaFoto = $foto->getRandomName();
            $uploadPath = FCPATH . 'branch';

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

        $save = $this->mbranch->edit($id, $nama, $alamat, $namaFoto);
        if($save == 1){
            return $this->response->setJSON([
                'status' => 001,
                'message' => 'Data Berhasil di Update'
            ]);
        } else {
            return $this->response->setJSON([
                'status' => 002,
                'message' => 'Data gagal di Update'
            ]);
        }
    }

    public function hapus(){
        $id = $this->request->getVar('id');
        $delete = $this->mbranch->hapus($id);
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
