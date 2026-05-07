<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class Guru extends BaseController
{
    public function index()
    {
        $data['kelas'] = $this->mkelas->get();
        $data['branch'] = $this->mbranch->get();
        $data['title'] = "Teacher";
        return view('user/guru', $data);
    }

    public function data(){
        $guru = $this->mguru->get();
        $dt = "";
        $no = 1;
        if(!empty($guru)){
            foreach($guru as $g){
                $dt .= '<tr>';
                $dt .= '<td>'.$no++.'</td>';
                $dt .= '<td>'.$g['nama_lengkap'].'</td>';
                $dt .= '<td>'.$g['alamat'].'</td>';
                $dt .= '<td>'.$g['nama_branch'].'</td>';
                $dt .= '<td>'.$g['name_class'].'</td>';
                $dt .= '<td>'.$g['no_hp'].'</td>';
                $dt .= '<td><a href="javascript:void(0)" 
                                class="btn btn-sm btn-warning me-1 btnEdit" onclick="edit(' . $g['user_id'] . ')">
                                <i class="fa fa-edit"></i> Edit
                            </a>
                            <a href="javascript:void(0);" 
                            onclick="hapus(' . $g['user_id'] . ')" 
                            class="btn btn-sm btn-danger">
                                <i class="fa fa-trash"></i> Hapus
                            </a>
                        </td>';
                $dt .= '</tr>';

            }
        } else {
            $dt .= '<tr class="no-data">
                        <td colspan="5" class="text-center text-muted">
                            Tidak ada data
                        </td>
                    </tr>';
        }
        return $dt;
    }

    public function store(){
        $nama = $this->request->getVar('nama');
        $gender = $this->request->getVar('gender');
        $branch = $this->request->getVar('branch');
        $kelas = $this->request->getVar('kelas');
        $address = $this->request->getVar('address');
        $no_hp = $this->request->getVar('no_hp');
        $username = $this->request->getVar('username');
        $email = $this->request->getVar('email');

        $save = $this->muser->store2($username, $username, $nama, $branch, 2, $email, $no_hp);
        if($save == 1){
            $cek = $this->muser->get($username);
            $save2 = $this->mprofil->store2($cek['id_user'], $nama, $gender, $address, $no_hp, $kelas);
            if($save2 == 1){
                return $this->response->setJSON([
                    'status' => '001',
                    'message' => 'Data Berhasil Disimpan'
                ]);
            } else{
                return $this->response->setJSON([
                    'status' => '002',
                    'message' => 'Data Profil Gagal Disimpan'
                ]);
            }
        } else{
            return $this->response->setJSON([
                'status' => '003',
                'message' => 'Data Gagal Disimpan'
            ]);
        }
    }

    public function edit(){
        $id = $this->request->getVar('id');
        $data = $this->mguru->getid($id);
        if($data){
            return $this->response->setJSON([
                'status' => 'success',
                'message' =>'Data ditemukan',
                'data' => $data
            ]);
        } else{
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Data Tidak Ditemukan'
            ]);
        }
    }

    public function update(){
        $id = $this->request->getVar('id');
        $nama = $this->request->getVar('nama');
        $gender = $this->request->getVar('gender');
        $branch = $this->request->getVar('branch');
        $kelas = $this->request->getVar('kelas');
        $address = $this->request->getVar('address');
        $no_hp = $this->request->getVar('no_hp');
        $email = $this->request->getVar('email');
        $username = $this->request->getVar('username');

        $user_id = $this->mguru->getid2($id);

        $save = $this->muser->updatedata($user_id, $username, $branch, 2, $email, $no_hp);
        if($save == 1){
            $save2 = $this->mprofil->edit2($id, $nama, $gender, $address, $no_hp, $kelas);
            if($save2 == 1){
                return $this->response->setJSON([
                    'status' => 'success',
                    'message' => 'Data berhasil diupdate'
                ]);
            } else {
                return $this->response->setJSON([
                    'status' => 'error',
                    'message' => 'Data profil gagal diupdate'
                ]);
            }
        }else{
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Data Belum Terupdate'
            ]);
        }
    }

    public function hapus(){
        $id = $this->request->getVar('id');
        $id_user = $this->mguru->getid2($id);
        $deletex = $this->muser->hapus($id_user);
        if($deletex == 1){
            return $this->response->setJSON([
                'status' => '001',
                'message' => 'Data Berhasil Dihapus'
            ]);
        } else {
            return $this->response->setJSON([
                'status' => '002',
                'message' => 'Data Gagal Dihapus'
            ]);
        }
    }
}
