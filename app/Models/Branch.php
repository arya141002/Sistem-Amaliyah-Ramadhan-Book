<?php

namespace App\Models;

use CodeIgniter\Model;

class Branch extends Model
{
    public function get(){
        $sql = "SELECT * FROM branch ORDER BY id";
        $dt = $this->db->query($sql);
        return $dt ? $dt->getResultArray() : [];
    }

    public function store($nama, $address, $foto){
        $sql = "INSERT INTO branch (nama_branch, address, image)
                VALUES (?,?,?)";
        $dt = $this->db->query($sql, [$nama, $address, $foto]);
        return $dt ? 1 : 0;
    }

    public function getid($id){
        $sql = "SELECT * FROM branch WHERE id = '$id'";
        $dt = $this->db->query($sql);
        return $dt ? $dt->getRowArray() : NULL;
    }

    public function edit($id, $nama, $alamat, $foto){
        $sql = "UPDATE branch SET nama_branch = ?, address = ?, image = ? WHERE id = ?";
        $dt = $this->db->query($sql, [$nama, $alamat, $foto, $id]);
        return $dt ? 1 : 0;
    }

    public function hapus($id){
        $sql = "DELETE FROM branch WHERE id ='$id'";
        $dt = $this->db->query($sql);
        return $dt ? 1 : 0;
    }

    public function getbb($id){
        $sql = "SELECT k.id as id_kelas, k.name_class, b.id as id_branch, b.nama_branch FROM kelas k LEFT JOIN branch b ON b.id = k.id_school WHERE k.id = '$id'";
        $dt = $this->db->query($sql);
        return $dt ? $dt->getRowArray() : NULL;
    }
    
    public function countTotal($branchId = null){
        if ($branchId) {
            // If branchId is specified, return 1 (only counting the specific branch)
            return 1;
        } else {
            $sql = "SELECT COUNT(*) as total FROM branch";
            $dt = $this->db->query($sql);
            $result = $dt ? $dt->getRowArray() : null;
            return $result ? $result['total'] : 0;
        }
    }

}
