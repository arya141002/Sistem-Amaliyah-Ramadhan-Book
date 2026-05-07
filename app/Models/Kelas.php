<?php

namespace App\Models;

use CodeIgniter\Model;

class Kelas extends Model
{
    protected $table = 'kelas';
    protected $primaryKey = 'id';
    protected $allowedFields = ['id_school', 'name_class', 'tingkat', 'wali_kelas', 'created_at', 'updated_at'];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    
    public function get(){
        $sql = "SELECT k.name_class, k.id, b.nama_branch FROM kelas k
                LEFT JOIN branch b ON b.id = k.id_school ORDER BY id";
        $dt = $this->db->query($sql);
        return $dt ? $dt->getResultArray() : NULL;
    }

    public function store($b, $k, $t){
        $sql = "INSERT INTO kelas (id_school, name_class, tingkat, created_at)
                VALUES (?,?,?,NOW())";
        $dt = $this->db->query($sql, [$b, $k, $t]);
        return $dt ? 1 : 0;
    }

    public function getid($id){
        $sql = "SELECT * FROM kelas WHERE id = '$id'";
        $dt = $this->db->query($sql);
        return $dt ? $dt->getRowArray() : NULL;
    }

    public function updatex($i, $b, $k, $t){
        $sql = "UPDATE kelas SET id_school = ?, name_class = ?, tingkat = ? WHERE id = ?";
        $dt = $this->db->query($sql, [$b, $k, $t, $i]);
        return $dt ? 1 : 0;
    }

    public function hapus($id){
        $sql = "DELETE FROM kelas WHERE id ='$id'";
        $dt = $this->db->query($sql);
        return $dt ? 1 : 0;
    }

    public function getbranch($id){
        $sql = "SELECT * FROM kelas WHERE id_school = '$id'";
        $dt = $this->db->query($sql);
        return $dt ? $dt->getResultArray() : NULL;
    }

    public function getByBranch($branchId){
        // Check if wali_kelas column exists in the table
        $columns = $this->db->getFieldNames('kelas');
        
        if (in_array('wali_kelas', $columns)) {
            $sql = "SELECT k.*, g.nama_lengkap as nama_guru FROM kelas k
                    LEFT JOIN users u ON u.id_user = k.wali_kelas
                    LEFT JOIN data_diri g ON g.user_id = u.id_user
                    WHERE k.id_school = ? ORDER BY k.tingkat, k.name_class";
            $dt = $this->db->query($sql, [$branchId]);
        } else {
            // If wali_kelas column doesn't exist, just get basic class info
            $sql = "SELECT k.*, 'Belum Ditentukan' as nama_guru FROM kelas k
                    WHERE k.id_school = ? ORDER BY k.tingkat, k.name_class";
            $dt = $this->db->query($sql, [$branchId]);
        }
        return $dt ? $dt->getResultArray() : [];
    }
    
    public function storeWithGuru($name_class, $branchId, $tingkat, $guruId = null){
        // Check if wali_kelas column exists in the table
        $columns = $this->db->getFieldNames('kelas');
        
        if (in_array('wali_kelas', $columns)) {
            $sql = "INSERT INTO kelas (name_class, id_school, tingkat, wali_kelas, created_at)
                    VALUES (?,?,?,?,NOW())";
            $dt = $this->db->query($sql, [$name_class, $branchId, $tingkat, $guruId]);
        } else {
            $sql = "INSERT INTO kelas (name_class, id_school, tingkat, created_at)
                    VALUES (?,?,?,NOW())";
            $dt = $this->db->query($sql, [$name_class, $branchId, $tingkat]);
        }
        return $dt ? 1 : 0;
    }
    
    public function getWithGuru($id){
        // Check if wali_kelas column exists in the table
        $columns = $this->db->getFieldNames('kelas');
        
        if (in_array('wali_kelas', $columns)) {
            $sql = "SELECT k.*, g.nama_lengkap as nama_guru FROM kelas k
                    LEFT JOIN users u ON u.id_user = k.wali_kelas
                    LEFT JOIN data_diri g ON g.user_id = u.id_user
                    WHERE k.id = ?";
        } else {
            $sql = "SELECT k.*, 'Belum Ditentukan' as nama_guru FROM kelas k
                    WHERE k.id = ?";
        }
        $dt = $this->db->query($sql, [$id]);
        return $dt ? $dt->getRowArray() : NULL;
    }
    
    public function updateWithGuru($id, $name_class, $tingkat, $guruId = null){
        // Check if wali_kelas column exists in the table
        $columns = $this->db->getFieldNames('kelas');
        
        if (in_array('wali_kelas', $columns)) {
            $sql = "UPDATE kelas SET name_class = ?, tingkat = ?, wali_kelas = ? WHERE id = ?";
            $dt = $this->db->query($sql, [$name_class, $tingkat, $guruId, $id]);
        } else {
            $sql = "UPDATE kelas SET name_class = ?, tingkat = ? WHERE id = ?";
            $dt = $this->db->query($sql, [$name_class, $tingkat, $id]);
        }
        return $dt ? 1 : 0;
    }
    
    public function checkClassExists($name_class, $branchId){
        $sql = "SELECT id FROM kelas WHERE name_class = ? AND id_school = ?";
        $dt = $this->db->query($sql, [$name_class, $branchId]);
        return $dt ? $dt->getRowArray() : NULL;
    }
    
    public function checkClassExistsForUpdate($name_class, $branchId, $excludeId){
        $sql = "SELECT id FROM kelas WHERE name_class = ? AND id_school = ? AND id != ?";
        $dt = $this->db->query($sql, [$name_class, $branchId, $excludeId]);
        return $dt ? $dt->getRowArray() : NULL;
    }
    
    public function countTotal($branchId = null){
        if ($branchId) {
            $sql = "SELECT COUNT(*) as total FROM kelas WHERE id_school = ?";
            $dt = $this->db->query($sql, [$branchId]);
        } else {
            $sql = "SELECT COUNT(*) as total FROM kelas";
            $dt = $this->db->query($sql);
        }
        $result = $dt ? $dt->getRowArray() : null;
        return $result ? $result['total'] : 0;
    }

}
