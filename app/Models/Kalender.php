<?php

namespace App\Models;

use CodeIgniter\Model;

class Kalender extends Model
{
    protected $table            = 'kalenders';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    protected array $casts = [];
    protected array $castHandlers = [];

    // Dates
    protected $useTimestamps = false;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    // Validation
    protected $validationRules      = [];
    protected $validationMessages   = [];
    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    // Callbacks
    protected $allowCallbacks = true;
    protected $beforeInsert   = [];
    protected $afterInsert    = [];
    protected $beforeUpdate   = [];
    protected $afterUpdate    = [];
    protected $beforeFind     = [];
    protected $afterFind      = [];
    protected $beforeDelete   = [];
    protected $afterDelete    = [];

    public function get(){
        $sql = "SELECT id, name_year, tanggal_mulai, jumlah_hari, status FROM tahun_hijriah ORDER BY id DESC";
        $dt = $this->db->query($sql);
        return $dt ? $dt->getResultArray() : NULL;
    }

    public function store($nameYear, $tanggalMulai, $jumlahHari){
        // Set all existing years to nonaktif before creating new one
        $this->db->query("UPDATE tahun_hijriah SET status = 'nonaktif'");
        
        $sql = "INSERT INTO tahun_hijriah (name_year, tanggal_mulai, jumlah_hari, status, created_at) VALUES (?, ?, ?, 'aktif', NOW())";
        $ok = $this->db->query($sql, [$nameYear, $tanggalMulai, $jumlahHari]);
        return $ok ? $this->db->insertID() : 0;
    }

    public function storeTanggal($kalenderId, $tanggalMulai, $jumlahHari){
        $start = new \DateTime($tanggalMulai);
        for ($i = 1; $i <= (int)$jumlahHari; $i++) {
            $tanggal = $start->format('Y-m-d');
            $sql = "INSERT INTO tanggal (id_year, hari_ke, tanggal, created_at) VALUES (?, ?, ?, NOW())";
            $this->db->query($sql, [$kalenderId, $i, $tanggal]);
            $start->modify('+1 day');
        }
        return 1;
    }

    public function deleteTanggalByKalender($kalenderId){
        $sql = "DELETE FROM tanggal WHERE id_year = ?";
        $dt = $this->db->query($sql, [$kalenderId]);
        return $dt ? 1 : 0;
    }

    public function deleteKalender($id){
        $sql = "DELETE FROM tahun_hijriah WHERE id = ?";
        $dt = $this->db->query($sql, [$id]);
        return $dt ? 1 : 0;
    }

    public function getActive(){
        $sql = "SELECT * FROM tahun_hijriah WHERE status = 'aktif' ORDER BY id DESC LIMIT 1";
        $dt = $this->db->query($sql);
        return $dt ? $dt->getRowArray() : null;
    }

    public function getDatesByYearId($yearId){
        $sql = "SELECT hari_ke, tanggal, id FROM tanggal WHERE id_year = ? ORDER BY hari_ke ASC";
        $dt = $this->db->query($sql, [$yearId]);
        return $dt ? $dt->getResultArray() : [];
    }

    public function getByDate($tanggal){
        $sql = "SELECT t.hari_ke, t.tanggal, t.id_year 
                FROM tanggal t 
                INNER JOIN tahun_hijriah th ON th.id = t.id_year 
                WHERE t.tanggal = ? AND th.status = 'aktif' 
                LIMIT 1";
        $dt = $this->db->query($sql, [$tanggal]);
        return $dt ? $dt->getRowArray() : null;
    }

    public function getById($id){
        $sql = "SELECT t.hari_ke, t.tanggal, t.id_year, t.id 
                FROM tanggal t 
                INNER JOIN tahun_hijriah th ON th.id = t.id_year 
                WHERE t.id = ? AND th.status = 'aktif' 
                LIMIT 1";
        $dt = $this->db->query($sql, [$id]);
        return $dt ? $dt->getRowArray() : null;
    }

    public function setActive($id){
        // First, set all years to nonaktif
        $this->db->query("UPDATE tahun_hijriah SET status = 'nonaktif'");
        
        // Then set the selected year to aktif
        $sql = "UPDATE tahun_hijriah SET status = 'aktif' WHERE id = ?";
        $ok = $this->db->query($sql, [$id]);
        return $ok ? 1 : 0;
    }
}