<?php

namespace App\Models;

use CodeIgniter\Model;

class Profil extends Model
{
    public function get($id){
        $sql = "SELECT * FROM data_diri WHERE user_id = $id";
        $dt = $this->db->query($sql);
        return $dt->getRowArray();
    }

    public function store($id, $nama, $jns_kelamin, $alamat, $no_hp, $deskripsi, $kelas, $foto){
        $sql = "INSERT INTO data_diri (user_id, nama_lengkap, jenis_kelamin, alamat, no_hp, deskripsi, kelas, foto, created_at)
                VALUES (?,?,?,?,?,?,?,?,NOW())";
        $dt = $this->db->query($sql, [$id, $nama, $jns_kelamin, $alamat, $no_hp, $deskripsi, $kelas, $foto]);
        return $dt ? 1 : 0;
    }

    public function store2($id, $nama, $jns_kelamin, $alamat, $no_hp, $kelas){
        $sql = "INSERT INTO data_diri (user_id, nama_lengkap, jenis_kelamin, alamat, no_hp, kelas, created_at)
                VALUES (?,?,?,?,?,?,NOW())";
        $dt = $this->db->query($sql, [$id, $nama, $jns_kelamin, $alamat, $no_hp, $kelas]);
        return $dt ? 1 : 0;
    }

    public function edit($id, $nama, $jns_kelamin, $alamat, $no_hp, $deskripsi, $kelas, $foto){
        $sql = "UPDATE data_diri SET 
                    nama_lengkap   = ?,
                    jenis_kelamin  = ?,
                    alamat         = ?,
                    no_hp          = ?,
                    deskripsi      = ?,
                    kelas          = ?,
                    foto           = ?,
                    updated_at     = NOW()
                WHERE user_id = ?";
        $dt = $this->db->query($sql, [$nama, $jns_kelamin, $alamat, $no_hp, $deskripsi, $kelas, $foto, $id]);
        return $dt ? 1 : 0;
    }

    public function edit2($id, $nama, $jns_kelamin, $alamat, $no_hp, $kelas){
        $sql = "UPDATE data_diri SET 
                    nama_lengkap   = ?,
                    jenis_kelamin  = ?,
                    alamat         = ?,
                    no_hp          = ?,
                    kelas          = ?,
                    updated_at     = NOW()
                WHERE id = ?";
        $dt = $this->db->query($sql, [$nama, $jns_kelamin, $alamat, $no_hp, $kelas, $id]);
        return $dt ? 1 : 0;
    }
    
}
