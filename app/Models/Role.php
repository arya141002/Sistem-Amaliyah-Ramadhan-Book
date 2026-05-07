<?php

namespace App\Models;

use CodeIgniter\Model;

class Role extends Model
{
    public function get(){
        $sql = "SELECT * FROM role ORDER BY id";
        $dt = $this->db->query($sql);
        return $dt ? $dt->getResultArray() : NULL;
    }

    public function store($r){
        $sql = "INSERT INTO role (nama, created_at)
                VALUES (?,NOW())";
        $dt = $this->db->query($sql, [$r]);
        return $dt ? 1 : 0;
    }

    public function getid($id){
        $sql = "SELECT * FROM role WHERE id = '$id'";
        $dt = $this->db->query($sql);
        return $dt ? $dt->getRowArray() : NULL;
    }

    public function updatex($i, $r){
        $sql = "UPDATE role SET nama = ? WHERE id = ?";
        $dt = $this->db->query($sql, [$r, $i]);
        return $dt ? 1 : 0;
    }

    public function hapus($id){
        $sql = "DELETE FROM role WHERE id ='$id'";
        $dt = $this->db->query($sql);
        return $dt ? 1 : 0;
    }

    public function getAdminRoleId(){
        $sql = "SELECT id FROM role WHERE nama = 'Admin' LIMIT 1";
        $dt = $this->db->query($sql);
        $result = $dt ? $dt->getRowArray() : null;
        return $result ? $result['id'] : null;
    }

    public function getSchoolAdminRoleId(){
        $sql = "SELECT id FROM role WHERE nama = 'School Admin' LIMIT 1";
        $dt = $this->db->query($sql);
        $result = $dt ? $dt->getRowArray() : null;
        return $result ? $result['id'] : null;
    }

    public function createSchoolAdminRoleIfNotExists(){
        // Check if School Admin role exists
        $sql = "SELECT id FROM role WHERE nama = 'School Admin' LIMIT 1";
        $dt = $this->db->query($sql);
        $result = $dt ? $dt->getRowArray() : null;
        
        if (!$result) {
            // Create the School Admin role
            $insertSql = "INSERT INTO role (nama, created_at, updated_at) VALUES (?, NOW(), NOW())";
            $this->db->query($insertSql, ['School Admin']);
            return $this->db->insertID();
        }
        
        return $result['id'];
    }
}
