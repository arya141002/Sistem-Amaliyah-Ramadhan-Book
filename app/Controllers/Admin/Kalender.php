<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class Kalender extends BaseController
{
    public function index()
    {
        $data['title'] = 'Kalender Ramadhan';
        return view('user/kalender', $data);
        }

    public function save(){
        $nameYear = $this->request->getVar('tahun_hijriah');
        $tanggalMulai = $this->request->getVar('tgl_mulai');
        $jumlahHari = (int) $this->request->getVar('jumlah_hari');

        if(!$nameYear || !$tanggalMulai || $jumlahHari <= 0){
            return $this->response->setJSON([
                'status' => 002,
                'message' => 'Input tidak valid'
            ]);
        }

        $kalenderId = $this->mkalender->store($nameYear, $tanggalMulai, $jumlahHari);
        if($kalenderId){
            $this->mkalender->storeTanggal($kalenderId, $tanggalMulai, $jumlahHari);
            return $this->response->setJSON([
                'status' => 001,
                'message' => 'Data berhasil disimpan'
            ]);
        } else {
            return $this->response->setJSON([
                'status' => 002,
                'message' => 'Data gagal disimpan'
            ]);
        }
    }

    public function hapus(){
        $id = (int) $this->request->getVar('id');
        if(!$id){
            return $this->response->setJSON([
                'status' => 002,
                'message' => 'ID tidak valid'
            ]);
        }
        $this->mkalender->deleteTanggalByKalender($id);
        $deleted = $this->mkalender->deleteKalender($id);
        if($deleted){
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
    public function data(){
        $rows = $this->mkalender->get();
        $dt = "";
        $no = 1;
        if(!empty($rows)){
            foreach($rows as $k){
                $statusBadge = $k['status'] == 'aktif' 
                    ? '<span class="badge bg-success">Aktif</span>' 
                    : '<span class="badge bg-secondary">Nonaktif</span>';
                
                $toggleBtn = $k['status'] == 'aktif'
                    ? '<button class="btn btn-sm btn-secondary" disabled title="Tahun ini sudah aktif"><i class="fa fa-check-circle"></i> Aktif</button>'
                    : '<button class="btn btn-sm btn-primary" onclick="setActive(' . $k['id'] . ')"><i class="fa fa-check-circle"></i> Aktifkan</button>';
                
                $dt .= '<tr>';
                $dt .= '<td>'.$no++.'</td>';
                $dt .= '<td>'.$k['name_year'].' H</td>';
                $dt .= '<td>'.$k['tanggal_mulai'].'</td>';
                $dt .= '<td>'.$k['jumlah_hari'].'</td>';
                $dt .= '<td>'.$statusBadge.'</td>';
                $dt .= '<td>
                            '.$toggleBtn.'
                            <button class="btn btn-sm btn-danger ms-1" onclick="hapus(' . $k['id'] . ')">
                                <i class="fa fa-trash"></i> Hapus
                            </button>
                        </td>';
                $dt .= '</tr>';
            }
        } else {
            $dt .= '<tr>
                        <td colspan="6" class="text-center text-muted">
                            Tidak ada data
                        </td>
                    </tr>';
        }
        return $dt;
    }

    public function setActive(){
        $id = (int) $this->request->getVar('id');
        if(!$id){
            return $this->response->setJSON([
                'status' => 002,
                'message' => 'ID tidak valid'
            ]);
        }
        
        $updated = $this->mkalender->setActive($id);
        if($updated){
            return $this->response->setJSON([
                'status' => 001,
                'message' => 'Tahun Hijriah berhasil diaktifkan'
            ]);
        } else {
            return $this->response->setJSON([
                'status' => 002,
                'message' => 'Gagal mengaktifkan tahun Hijriah'
            ]);
        }
    }
}
