<?php

namespace App\Models;

use CodeIgniter\Model;

class User extends Model
{
    protected $table = 'users';
    protected $primaryKey = 'id_user';
    protected $allowedFields = ['username', 'password', 'nama_lengkap', 'branch', 'role', 'email', 'no_hp', 'remember_token', 'created_at', 'updated_at'];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    public function get($username){
        $sql = "SELECT * FROM users WHERE username = '$username'";
        $dt = $this->db->query($sql);
        return $dt->getRowArray();
    }

    public function updatetoken($id, $token){
        $sql = "UPDATE users SET remember_token = ? WHERE id_user = ?";
        $dt = $this->db->query($sql, [$token, $id]);
        return $dt ? 1 : 0;
    }

    public function store($username, $password, $nama_lengkap, $role, $email, $no_hp){
        $sql = "INSERT INTO users (username, password, nama_lengkap, role, email, no_hp, created_at)
                VALUES (?,?,?,?,?,?, NOW())";
        $dt = $this->db->query($sql, [$username, password_hash($password, PASSWORD_DEFAULT), $nama_lengkap, $role, $email, $no_hp]);
        return $dt ? 1 : 0;
    }

    public function store2($username, $password, $nama_lengkap, $branch, $role, $email, $no_hp){
        $sql = "INSERT INTO users (username, password, nama_lengkap, branch, role, email, no_hp, created_at)
                VALUES (?,?,?,?,?,?,?, NOW())";
        $dt = $this->db->query($sql, [$username, password_hash($password, PASSWORD_DEFAULT), $nama_lengkap, $branch, $role, $email, $no_hp]);
        return $dt ? 1 : 0;
    }

    public function gettoken($token){
        $sql = "SELECT * FROM users WHERE remember_token = '$token'";
        $dt = $this->db->query($sql);
        return $dt->getRowArray();
    }

    public function updatedata($id, $username, $branch, $role, $email, $no_hp){
        $sql = "UPDATE users SET username = ?, branch = ?, role = ?, email = ?, no_hp = ?, updated_at = NOW()
                WHERE id_user = ?";
        $dt = $this->db->query($sql, [$username, $branch, $role, $email, $no_hp, $id]);
        return $dt ? 1 : 0;
    }

    public function hapus($id){
        $sql = "DELETE FROM users WHERE id_user = ?";
        $dt  = $this->db->query($sql, [$id]);
        return $this->db->affectedRows() > 0 ? 1 : 0;
    }

    public function updatePassword($id, $newPassword){
        $sql = "UPDATE users SET password = ?, updated_at = NOW() WHERE id_user = ?";
        $dt = $this->db->query($sql, [password_hash($newPassword, PASSWORD_DEFAULT), $id]);
        return $dt ? 1 : 0;
    }

    public function verifyCurrentPassword($id, $currentPassword){
        $sql = "SELECT password FROM users WHERE id_user = ?";
        $dt = $this->db->query($sql, [$id]);
        $user = $dt->getRowArray();
        
        if ($user && password_verify($currentPassword, $user['password'])) {
            return true;
        }
        return false;
    }

    public function getalladmin(){
        // Get admin role ID first
        $adminRoleId = $this->db->table('role')->where('nama', 'Admin')->get()->getRowArray();
        $roleId = $adminRoleId ? $adminRoleId['id'] : 1; // Default to 1 if not found
        
        $sql = "SELECT u.*, r.nama as role_name FROM users u 
                LEFT JOIN role r ON u.role = r.id 
                WHERE u.role = ? 
                ORDER BY u.created_at DESC";
        $dt = $this->db->query($sql, [$roleId]);
        return $dt->getResultArray();
    }

    public function getbyid($id){
        $sql = "SELECT * FROM users WHERE id_user = ?";
        $dt = $this->db->query($sql, [$id]);
        return $dt->getRowArray();
    }

    public function getbyschooladmin($roleId){
        // Debug logging
        \Config\Services::logger()->info('Getting school admins for role ID: ' . $roleId);
        
        $sql = "SELECT u.*, r.nama as role_name, b.nama_branch as branch_name 
                FROM users u 
                LEFT JOIN role r ON u.role = r.id 
                LEFT JOIN branch b ON u.branch = b.id
                WHERE u.role = ? 
                ORDER BY u.created_at DESC";
        $dt = $this->db->query($sql, [$roleId]);
        
        $result = $dt->getResultArray();
        \Config\Services::logger()->info('Found ' . count($result) . ' school admins');
        
        return $result;
    }
}
