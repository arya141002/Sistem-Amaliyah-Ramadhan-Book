<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class Siswa extends BaseController
{
    public function index()
    {
        $data['kelas'] = $this->mkelas->get();
        $data['branch'] = $this->mbranch->get();
        $data['title'] = 'Siswa';
        return view('user/siswa', $data);
    }

    public function data(){
        $siswa = $this->msiswa->get();
        $dt = "";
        $no = 1;
        if(!empty($siswa)){
            foreach($siswa as $s){
                $dt .= '<tr>';
                $dt .= '<td>'.$no++.'</td>';
                $dt .= '<td>'.$s['nis'].'</td>';
                $dt .= '<td>'.$s['name_student'].'</td>';
                $dt .= '<td>'.$s['alamat'].'</td>';
                $dt .= '<td>'.$s['nama_branch'].'</td>';
                $dt .= '<td>'.$s['name_class'].'</td>';
                $dt .= '<td><a href="javascript:void(0)" 
                                class="btn btn-sm btn-warning me-1 btnEdit" onclick="edit(' . $s['id'] . ')">
                                <i class="fa fa-edit"></i> Edit
                            </a>
                            <a href="javascript:void(0);" 
                            onclick="hapus(' . $s['id'] . ')" 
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
        $nis = $this->request->getVar('nis');
        $kelas = $this->request->getVar('kelas');
        $address = $this->request->getVar('address');
        $tgl_lahir = $this->request->getVar('tgl_lahir');
        $gender = $this->request->getVar('gender');

        $save = $this->msiswa->store($nama, $nis, $kelas, $address, $gender, $tgl_lahir);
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

    public function edit(){
        $id = $this->request->getVar('id');
        $filter = $this->msiswa->getid($id);
        if($filter){
            return $this->response->setJSON([
                'status' => 001,
                'message' => 'Data Ditemukan',
                'data' => $filter
            ]);
        } else{
            return $this->response->setJSON([
                'status' => 002,
                'message' => 'Data Tidak Ditemukan'
            ]);
        }
    }

    public function getbranch(){
        $id = $this->request->getVar('id');
        $branch = $this->mbranch->getbb($id);
        if($branch){
            return $this->response->setJSON([
                'status' => 001,
                'message' => 'Data Ditemukan',
                'data' => $branch
            ]);
        } else{
            return $this->response->setJSON([
                'status' => 002,
                'message' => 'Data Tidak Ditemukan'
            ]);
        }
    }

    public function update(){
        $id = $this->request->getVar('id');
        $nama = $this->request->getVar('nama');
        $nis = $this->request->getVar('nis');
        $kelas = $this->request->getVar('kelas');
        $address = $this->request->getVar('address');
        $tgl_lahir = $this->request->getVar('tgl_lahir');
        $gender = $this->request->getVar('gender');

        $save = $this->msiswa->updatex($id, $nama, $nis, $kelas, $address, $tgl_lahir, $gender);
        if($save == 1){
            return $this->response->setJSON([
                'status' => 001,
                'message' => 'Data berhasil diupdate'
            ]);
        }else{
            return $this->response->setJSON([
                'status' => 002,
                'message' => 'Data Belum Terupdate'
            ]);
        }
    }

    public function hapus(){
        $id = $this->request->getVar('id');
        $hapus = $this->msiswa->hapus($id);
        if($hapus == 1){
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
