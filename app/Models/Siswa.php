<?php

namespace App\Models;

use CodeIgniter\Model;

class Siswa extends Model
{
    protected $table = 'siswa';
    protected $primaryKey = 'id';
    protected $allowedFields = ['name_student', 'nis', 'id_class', 'class_id', 'alamat', 'gender', 'tanggal_lahir', 'birth_date', 'status', 'created_at', 'updated_at'];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    public function get(){
        $sql = "SELECT s.*, k.name_class, b.nama_branch FROM siswa s LEFT JOIN kelas k ON k.id = s.id_class
                LEFT JOIN branch b ON b.id = k.id_school ORDER BY s.id";
        $dt = $this->db->query($sql);
        return $dt ? $dt->getResultArray() : NULL;
    }

    public function store($nama, $nis, $kelas, $alamat, $gender, $tgl_lahir){
        $sql = "INSERT INTO siswa (name_student, nis, id_class, alamat, gender, tanggal_lahir, status)
                VALUES (?,?,?,?,?,?,'aktif')";
        $dt = $this->db->query($sql, [$nama, $nis, $kelas, $alamat, $gender, $tgl_lahir]);
        return $dt ? 1 : 0;
    }

    public function getid($id){
        $sql = "SELECT * FROM siswa s LEFT JOIN kelas k ON k.id = s.id_class
                LEFT JOIN branch b ON b.id = k.id_school WHERE s.id = ?";
        $dt = $this->db->query($sql, [$id]);
        return $dt ? $dt->getRowArray() : NULL;
    }

    public function getid2($nis){
        $sql = "SELECT s.*, k.name_class FROM siswa s LEFT JOIN kelas k ON k.id = s.id_class
                LEFT JOIN branch b ON b.id = k.id_school WHERE s.nis = ?";
        $dt = $this->db->query($sql, [$nis]);
        return $dt ? $dt->getRowArray() : NULL;
    }

    public function updatex($id, $nama, $nis, $kelas, $alamat, $tgl_lahir, $gender){
        $sql = "UPDATE siswa SET name_student = ?, nis = ?, id_class = ?, alamat = ?, gender = ?, tanggal_lahir = ?
                WHERE id = ?";
        $dt = $this->db->query($sql, [$nama, $nis, $kelas, $alamat, $gender, $tgl_lahir, $id]);
        return $dt ? 1 : 0;
    }

    public function hapus($id){
        $sql = "DELETE FROM siswa WHERE id = ?";
        $dt = $this->db->query($sql, [$id]);
        return $dt ? 1 : 0;
    }

    public function getByBranch($branchId){
        $sql = "SELECT s.*, k.name_class, b.id as branch_id 
                FROM siswa s
                LEFT JOIN kelas k ON s.id_class = k.id
                LEFT JOIN branch b ON k.id_school = b.id
                WHERE b.id = ? AND s.status = 'aktif'";
        $dt = $this->db->query($sql, [$branchId]);
        return $dt ? $dt->getResultArray() : [];
    }

    public function searchSiswa($keyword = null, $kelasId = null){
        $sql = "SELECT s.*, k.name_class, b.nama_branch FROM siswa s 
                LEFT JOIN kelas k ON k.id = s.id_class
                LEFT JOIN branch b ON b.id = k.id_school WHERE 1=1";
        
        $params = [];
        
        if (!empty($keyword)) {
            $sql .= " AND (s.name_student LIKE ? OR s.nis LIKE ?)";
            $params[] = '%' . $keyword . '%';
            $params[] = '%' . $keyword . '%';
        }
        
        if (!empty($kelasId)) {
            $sql .= " AND s.id_class = ?";
            $params[] = $kelasId;
        }
        
        $sql .= " ORDER BY s.name_student ASC";
        
        $dt  = $this->db->query($sql, $params);
        return $dt ? $dt->getResultArray() : [];
    }
    
    public function searchSiswaByBranch($keyword = null, $kelasId = null, $branchId = null){
        $sql = "SELECT s.*, k.name_class, b.nama_branch FROM siswa s 
                LEFT JOIN kelas k ON k.id = s.id_class
                LEFT JOIN branch b ON b.id = k.id_school WHERE 1=1";
        
        $params = [];

        // Restrict to specific branch if provided
        if (!empty($branchId)) {
            $sql .= " AND k.id_school = ?";
            $params[] = $branchId;
        }
        
        if (!empty($keyword)) {
            $sql .= " AND (s.name_student LIKE ? OR s.nis LIKE ?)";
            $params[] = '%' . $keyword . '%';
            $params[] = '%' . $keyword . '%';
        }
        
        if (!empty($kelasId)) {
            $sql .= " AND s.id_class = ?";
            $params[] = $kelasId;
        }
        
        $sql .= " ORDER BY s.name_student ASC";
        
        $dt  = $this->db->query($sql, $params);
        return $dt ? $dt->getResultArray() : [];
    }
    
    public function countTotal($branchId = null){
        if ($branchId) {
            $sql = "SELECT COUNT(*) as total FROM siswa s 
                    LEFT JOIN kelas k ON k.id = s.id_class
                    WHERE k.id_school = ? AND s.status = 'aktif'";
            $dt = $this->db->query($sql, [$branchId]);
        } else {
            $sql = "SELECT COUNT(*) as total FROM siswa WHERE status = 'aktif'";
            $dt = $this->db->query($sql);
        }
        $result = $dt ? $dt->getRowArray() : null;
        return $result ? $result['total'] : 0;
    }
    
    public function getRecent($limit = 5){
        $sql = "SELECT s.*, k.name_class, b.nama_branch FROM siswa s 
                LEFT JOIN kelas k ON k.id = s.id_class
                LEFT JOIN branch b ON b.id = k.id_school 
                WHERE s.status = 'aktif'
                ORDER BY s.id DESC LIMIT ?";
        $dt = $this->db->query($sql, [$limit]);
        return $dt ? $dt->getResultArray() : [];
    }
    
    public function countByBranch($branchId){
        $sql = "SELECT COUNT(*) as total FROM siswa s 
                LEFT JOIN kelas k ON k.id = s.id_class
                WHERE k.id_school = ? AND s.status = 'aktif'";
        $dt = $this->db->query($sql, [$branchId]);
        $result = $dt ? $dt->getRowArray() : null;
        return $result ? $result['total'] : 0;
    }
    
    public function countByKelas($kelasId){
        $sql = "SELECT COUNT(*) as total FROM siswa WHERE id_class = ? AND status = 'aktif'";
        $dt = $this->db->query($sql, [$kelasId]);
        $result = $dt ? $dt->getRowArray() : null;
        return $result ? $result['total'] : 0;
    }
    
    public function countByGender($gender){
        $sql = "SELECT COUNT(*) as total FROM siswa WHERE gender = ? AND status = 'aktif'";
        $dt = $this->db->query($sql, [$gender]);
        $result = $dt ? $dt->getRowArray() : null;
        return $result ? $result['total'] : 0;
    }
    
    public function getByClassAndBranch($classId, $branchId){
        $sql = "SELECT s.*, k.name_class FROM siswa s 
                LEFT JOIN kelas k ON k.id = s.id_class
                WHERE s.id_class = ? AND k.id_school = ? AND s.status = 'aktif'
                ORDER BY s.name_student ASC";
        $dt = $this->db->query($sql, [$classId, $branchId]);
        return $dt ? $dt->getResultArray() : [];
    }
    
    public function getByIdAndBranch($studentId, $branchId){
        $sql = "SELECT s.*, k.name_class, b.nama_branch FROM siswa s 
                LEFT JOIN kelas k ON k.id = s.id_class
                LEFT JOIN branch b ON b.id = k.id_school
                WHERE s.id = ? AND k.id_school = ? AND s.status = 'aktif'";
        $dt = $this->db->query($sql, [$studentId, $branchId]);
        return $dt ? $dt->getRowArray() : NULL;
    }
}
