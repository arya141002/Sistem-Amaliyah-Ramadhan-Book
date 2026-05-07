<?php

namespace App\Models;

use CodeIgniter\Model;

class Guru extends Model
{
    public function get(){
        $sql = "SELECT s.username, s.role, s.branch, s.email, s.no_hp, d.*, b.nama_branch, b.address, k.name_class FROM users s
                LEFT JOIN data_diri d ON d.user_id = s.id_user 
                LEFT JOIN branch b ON b.id = s.branch 
                LEFT JOIN kelas k ON k.id = d.kelas
                WHERE s.role = 2";
        $dt = $this->db->query($sql);
        return $dt ? $dt->getResultArray() : NULL;
    }

    public function getid($id){
        $sql = "SELECT s.username, s.role, s.branch, s.email, s.no_hp as user_no_hp, s.nama_lengkap as user_nama_lengkap, d.*, b.nama_branch, b.address, k.name_class FROM users s
                LEFT JOIN data_diri d ON d.user_id = s.id_user
                LEFT JOIN branch b ON b.id = s.branch
                LEFT JOIN kelas k ON k.id = d.kelas
                WHERE s.id_user = ?";
        $dt = $this->db->query($sql, [$id]);
        return $dt ? $dt->getRowArray() : NULL;
    }

    public function getid2($id){
        $sql = "SELECT user_id FROM data_diri WHERE id = '$id'";
        $dt = $this->db->query($sql);
        return $dt ? $dt->getRowArray() : NULL;
    }
    
    public function countTotal(){
        $sql = "SELECT COUNT(*) as total FROM users WHERE role = 2";
        $dt = $this->db->query($sql);
        $result = $dt ? $dt->getRowArray() : null;
        return $result ? $result['total'] : 0;
    }

    public function getByBranch($branchId){
        $sql = "SELECT s.id_user, s.username, s.role, s.branch, s.email, s.no_hp as user_no_hp, d.*, b.nama_branch, b.address, k.name_class FROM users s
                LEFT JOIN data_diri d ON d.user_id = s.id_user 
                LEFT JOIN branch b ON b.id = s.branch 
                LEFT JOIN kelas k ON k.id = d.kelas
                WHERE s.role = 2 AND s.branch = ?";
        $dt = $this->db->query($sql, [$branchId]);
        return $dt ? $dt->getResultArray() : [];
    }

    public function countByBranch($branchId){
        $sql = "SELECT COUNT(*) as total FROM users WHERE role = 2 AND branch = ?";
        $dt = $this->db->query($sql, [$branchId]);
        $result = $dt ? $dt->getRowArray() : null;
        return $result ? $result['total'] : 0;
    }
}
