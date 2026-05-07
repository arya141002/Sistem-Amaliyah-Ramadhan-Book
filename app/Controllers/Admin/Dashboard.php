<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class Dashboard extends BaseController
{
    public function index()
    {
        // Get basic statistics
        $data['total_siswa'] = $this->msiswa->countTotal();
        $data['total_guru'] = $this->mguru->countTotal();
        $data['total_kelas'] = $this->mkelas->countTotal();
        $data['total_branch'] = $this->mbranch->countTotal();
        
        // Get amaliah statistics from new structure
        $amaliahRecordModel = new \App\Models\AmaliahRecord();
        $data['total_stats'] = $amaliahRecordModel->getTotalStats();
        $data['top_students'] = $amaliahRecordModel->getTopStudents(5);
        $data['top_branches'] = $amaliahRecordModel->getTopBranches(5);
        $data['recent_activities'] = $amaliahRecordModel->getRecentActivities(10);
        
        $data['title'] = 'Dashboard';
        return view('user/dashboard', $data);
    }
    
    private function getBranchStats()
    {
        // Get student count per branch
        $branches = $this->mbranch->get();
        $stats = [];
        
        foreach ($branches as $branch) {
            $count = $this->msiswa->countByBranch($branch['id']);
            $stats[] = [
                'nama_branch' => $branch['nama_branch'],
                'total_siswa' => $count
            ];
        }
        
        return $stats;
    }
    
    private function getKelasStats()
    {
        // Get student count per class
        $kelas = $this->mkelas->get();
        $stats = [];
        
        foreach ($kelas as $k) {
            $count = $this->msiswa->countByKelas($k['id']);
            if ($count > 0) { // Only show classes with students
                $stats[] = [
                    'name_class' => $k['name_class'],
                    'nama_branch' => $k['nama_branch'],
                    'total_siswa' => $count
                ];
            }
        }
        
        // Sort by student count descending
        usort($stats, function($a, $b) {
            return $b['total_siswa'] - $a['total_siswa'];
        });
        
        return array_slice($stats, 0, 10); // Top 10 classes
    }
    
    private function getGenderStats()
    {
        return [
            'laki_laki' => $this->msiswa->countByGender('L'),
            'perempuan' => $this->msiswa->countByGender('P')
        ];
    }
}
