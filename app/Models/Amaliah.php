<?php

namespace App\Models;

use CodeIgniter\Model;

class Amaliah extends Model
{
    protected $table            = 'amaliahs';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['id_siswa', 'id_tanggal', 'sholat_subuh', 'sholat_dzuhur', 'sholat_ashar', 'sholat_maghrib', 'sholat_isya', 'qobliyah_shubuh', 'qobliyah_dzuhur', 'badiah_dzuhur', 'badiah_magrib', 'badiah_isya', 'dhuha', 'tarawih', 'tahajud', 'witir', 'baca_quran', 'sahur', 'puasa_sehari', 'salam_ortu', 'salam_guru', 'belajar_dirumah', 'bantu_ortu', 'infaq', 'dengar_ceramah', 'isi_ceramah', 'catatan'];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    protected array $casts = [];
    protected array $castHandlers = [];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    // Custom methods for dashboard
    public function getRecentActivities($limit = 10, $branchId = null)
    {
        $sql = "SELECT a.*, s.name_student, s.nis, k.name_class, b.nama_branch 
                FROM amaliahs a 
                LEFT JOIN siswa s ON s.id = a.id_siswa
                LEFT JOIN kelas k ON k.id = s.id_class
                LEFT JOIN branch b ON b.id = k.id_school";
                
        if ($branchId) {
            $sql .= " WHERE k.id_school = ?";
            $params = [$branchId, $limit];
        } else {
            $params = [$limit];
        }
                
        $sql .= " ORDER BY a.updated_at DESC, a.created_at DESC 
                LIMIT ?";
        $dt = $this->db->query($sql, $params);
        return $dt ? $dt->getResultArray() : [];
    }
    
    public function getTodayStats($branchId = null)
    {
        $today = date('Y-m-d');
        $sql = "SELECT 
                COUNT(*) as total_entries,
                COUNT(CASE WHEN puasa_sehari > 0 THEN 1 END) as total_puasa,
                COUNT(CASE WHEN sholat_subuh > 0 THEN 1 END) as total_subuh,
                COUNT(CASE WHEN sholat_dzuhur > 0 THEN 1 END) as total_dzuhur,
                COUNT(CASE WHEN sholat_ashar > 0 THEN 1 END) as total_ashar,
                COUNT(CASE WHEN sholat_maghrib > 0 THEN 1 END) as total_maghrib,
                COUNT(CASE WHEN sholat_isya > 0 THEN 1 END) as total_isya,
                COUNT(CASE WHEN baca_quran > 0 THEN 1 END) as total_quran,
                COUNT(CASE WHEN infaq > 0 THEN 1 END) as total_sedekah
                FROM amaliahs a
                INNER JOIN tanggal t ON t.id = a.id_tanggal
                INNER JOIN siswa s ON s.id = a.id_siswa
                INNER JOIN kelas k ON k.id = s.id_class";
                
        if ($branchId) {
            $sql .= " WHERE t.tanggal = ? AND k.id_school = ?";
            $params = [$today, $branchId];
        } else {
            $sql .= " WHERE t.tanggal = ?";
            $params = [$today];
        }
                
        $dt = $this->db->query($sql, $params);
        return $dt ? $dt->getRowArray() : [];
    }
    
    public function getWeeklyProgress($branchId = null)
    {
        $sql = "SELECT 
                t.tanggal as date,
                COUNT(*) as total_entries,
                COUNT(CASE WHEN a.puasa_sehari > 0 THEN 1 END) as puasa_count
                FROM amaliahs a
                INNER JOIN tanggal t ON t.id = a.id_tanggal
                INNER JOIN siswa s ON s.id = a.id_siswa
                INNER JOIN kelas k ON k.id = s.id_class";
                
        if ($branchId) {
            $sql .= " WHERE t.tanggal >= DATE_SUB(CURDATE(), INTERVAL 7 DAY) AND k.id_school = ?";
            $params = [$branchId];
        } else {
            $sql .= " WHERE t.tanggal >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)";
            $params = [];
        }
                
        $sql .= " GROUP BY t.tanggal
                ORDER BY t.tanggal DESC";
        $dt = $this->db->query($sql, $params);
        return $dt ? $dt->getResultArray() : [];
    }
    
    public function getTopStudents($limit = 5, $branchId = null)
    {
        $sql = "SELECT 
                s.name_student, s.nis, k.name_class, b.nama_branch,
                COUNT(*) as total_activities,
                SUM(
                    CASE WHEN a.sholat_subuh > 0 THEN 1 ELSE 0 END +
                    CASE WHEN a.sholat_dzuhur > 0 THEN 1 ELSE 0 END +
                    CASE WHEN a.sholat_ashar > 0 THEN 1 ELSE 0 END +
                    CASE WHEN a.sholat_maghrib > 0 THEN 1 ELSE 0 END +
                    CASE WHEN a.sholat_isya > 0 THEN 1 ELSE 0 END +
                    a.qobliyah_shubuh + a.qobliyah_dzuhur + a.badiah_dzuhur + a.badiah_magrib + a.badiah_isya +
                    a.dhuha + a.tarawih + a.tahajud + a.witir +
                    a.baca_quran + a.sahur + a.puasa_sehari + a.salam_ortu + a.salam_guru +
                    a.belajar_dirumah + a.bantu_ortu + a.infaq + a.dengar_ceramah
                ) as total_score
                FROM amaliahs a
                LEFT JOIN siswa s ON s.id = a.id_siswa
                LEFT JOIN kelas k ON k.id = s.id_class
                LEFT JOIN branch b ON b.id = k.id_school";
                
        if ($branchId) {
            $sql .= " WHERE k.id_school = ?";
            $params = [$branchId, $limit];
        } else {
            $params = [$limit];
        }
                
        $sql .= " GROUP BY a.id_siswa, s.name_student, s.nis, k.name_class, b.nama_branch
                ORDER BY total_score DESC, total_activities DESC
                LIMIT ?";
        $dt = $this->db->query($sql, $params);
        return $dt ? $dt->getResultArray() : [];
    }
    
    public function getTopBranches($limit = 5, $branchId = null)
    {
        $sql = "SELECT 
                b.nama_branch,
                b.id,
                COUNT(DISTINCT a.id_siswa) as total_siswa_aktif,
                COUNT(*) as total_entries,
                SUM(
                    CASE WHEN a.sholat_subuh > 0 THEN 1 ELSE 0 END +
                    CASE WHEN a.sholat_dzuhur > 0 THEN 1 ELSE 0 END +
                    CASE WHEN a.sholat_ashar > 0 THEN 1 ELSE 0 END +
                    CASE WHEN a.sholat_maghrib > 0 THEN 1 ELSE 0 END +
                    CASE WHEN a.sholat_isya > 0 THEN 1 ELSE 0 END +
                    a.qobliyah_shubuh + a.qobliyah_dzuhur + a.badiah_dzuhur + a.badiah_magrib + a.badiah_isya +
                    a.dhuha + a.tarawih + a.tahajud + a.witir +
                    a.baca_quran + a.sahur + a.puasa_sehari + a.salam_ortu + a.salam_guru +
                    a.belajar_dirumah + a.bantu_ortu + a.infaq + a.dengar_ceramah
                ) as total_score
                FROM amaliahs a
                LEFT JOIN siswa s ON s.id = a.id_siswa
                LEFT JOIN kelas k ON k.id = s.id_class
                LEFT JOIN branch b ON b.id = k.id_school
                WHERE b.id IS NOT NULL";
                
        if ($branchId) {
            $sql .= " AND b.id = ?";
            $params = [$branchId, $limit];
        } else {
            $params = [$limit];
        }
                
        $sql .= " GROUP BY b.id, b.nama_branch
                ORDER BY total_score DESC, total_siswa_aktif DESC
                LIMIT ?";
        $dt = $this->db->query($sql, $params);
        return $dt ? $dt->getResultArray() : [];
    }
    
    public function getTotalStats($branchId = null)
    {
        $sql = "SELECT 
                COUNT(DISTINCT a.id_siswa) as total_siswa_aktif,
                COUNT(*) as total_entries,
                SUM(CASE WHEN a.sholat_subuh > 0 THEN 1 ELSE 0 END) as total_sholat_subuh,
                SUM(CASE WHEN a.sholat_dzuhur > 0 THEN 1 ELSE 0 END) as total_sholat_dzuhur,
                SUM(CASE WHEN a.sholat_ashar > 0 THEN 1 ELSE 0 END) as total_sholat_ashar,
                SUM(CASE WHEN a.sholat_maghrib > 0 THEN 1 ELSE 0 END) as total_sholat_maghrib,
                SUM(CASE WHEN a.sholat_isya > 0 THEN 1 ELSE 0 END) as total_sholat_isya,
                SUM(a.puasa_sehari) as total_puasa,
                SUM(a.baca_quran) as total_baca_quran,
                SUM(a.tarawih) as total_tarawih,
                SUM(a.tahajud) as total_tahajud,
                SUM(a.infaq) as total_infaq
                FROM amaliahs a
                LEFT JOIN siswa s ON s.id = a.id_siswa
                LEFT JOIN kelas k ON k.id = s.id_class";
                
        if ($branchId) {
            $sql .= " WHERE k.id_school = ?";
            $params = [$branchId];
        } else {
            $params = [];
        }
                
        $dt = $this->db->query($sql, $params);
        return $dt ? $dt->getRowArray() : [];
    }
    
    public function countByStudent($studentId)
    {
        $sql = "SELECT COUNT(*) as total FROM amaliahs WHERE id_siswa = ?";
        $dt = $this->db->query($sql, [$studentId]);
        $result = $dt ? $dt->getRowArray() : [];
        return isset($result['total']) ? $result['total'] : 0;
    }
    
    public function getRecentByStudent($studentId)
    {
        $sql = "SELECT * FROM amaliahs WHERE id_siswa = ? ORDER BY created_at DESC LIMIT 1";
        $dt = $this->db->query($sql, [$studentId]);
        return $dt ? $dt->getRowArray() : NULL;
    }
    
    public function getByStudent($studentId)
    {
        $sql = "SELECT a.id_siswa, a.id_tanggal, a.sholat_subuh, a.sholat_dzuhur, a.sholat_ashar, a.sholat_maghrib, a.sholat_isya, a.qobliyah_shubuh, a.qobliyah_dzuhur, a.badiah_dzuhur, a.badiah_magrib, a.badiah_isya, a.dhuha, a.tarawih, a.tahajud, a.witir, a.baca_quran, a.sahur, a.puasa_sehari, a.salam_ortu, a.salam_guru, a.belajar_dirumah, a.bantu_ortu, a.infaq, a.dengar_ceramah, a.isi_ceramah, a.catatan, t.tanggal FROM amaliahs a 
                LEFT JOIN tanggal t ON t.id = a.id_tanggal 
                WHERE a.id_siswa = ? ORDER BY t.tanggal DESC";
        $dt = $this->db->query($sql, [$studentId]);
        return $dt ? $dt->getResultArray() : [];
    }
    
    public function countByBranch($branchId)
    {
        $sql = "SELECT COUNT(*) as total FROM amaliahs a 
                LEFT JOIN siswa s ON s.id = a.id_siswa 
                LEFT JOIN kelas k ON k.id = s.id_class 
                WHERE k.id_school = ?";
        $dt = $this->db->query($sql, [$branchId]);
        $result = $dt ? $dt->getRowArray() : [];
        return isset($result['total']) ? $result['total'] : 0;
    }

    public function tambahdata($data)
    {
        $sql = "INSERT INTO amaliahs (id_siswa, tanggal, sholat_subuh, sholat_dzuhur, sholat_ashar, sholat_maghrib, sholat_isya, baca_quran, sedekah, puasa, catatan) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    }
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
}