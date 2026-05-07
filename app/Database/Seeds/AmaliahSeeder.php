<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class AmaliahSeeder extends Seeder
{
    public function run()
    {
        // Clear existing form elements
        $this->db->table('amaliah_form_elements')->truncate();
        
        // Insert sample form elements with categories
        $formElements = [
            [
                'element_type' => 'radio',
                'label' => 'Sholat Subuh',
                'category' => 'sholat_5_waktu',
                'required' => 1,
                'options' => json_encode(['Tidak Sholat', 'Sholat di Rumah', 'Sholat di Masjid']),
                'order_position' => 1,
                'created_at' => date('Y-m-d H:i:s'),
            ],
            [
                'element_type' => 'radio',
                'label' => 'Sholat Dzuhur',
                'category' => 'sholat_5_waktu',
                'required' => 1,
                'options' => json_encode(['Tidak Sholat', 'Sholat di Rumah', 'Sholat di Masjid']),
                'order_position' => 2,
                'created_at' => date('Y-m-d H:i:s'),
            ],
            [
                'element_type' => 'radio',
                'label' => 'Sholat Ashar',
                'category' => 'sholat_5_waktu',
                'required' => 1,
                'options' => json_encode(['Tidak Sholat', 'Sholat di Rumah', 'Sholat di Masjid']),
                'order_position' => 3,
                'created_at' => date('Y-m-d H:i:s'),
            ],
            [
                'element_type' => 'radio',
                'label' => 'Sholat Maghrib',
                'category' => 'sholat_5_waktu',
                'required' => 1,
                'options' => json_encode(['Tidak Sholat', 'Sholat di Rumah', 'Sholat di Masjid']),
                'order_position' => 4,
                'created_at' => date('Y-m-d H:i:s'),
            ],
            [
                'element_type' => 'radio',
                'label' => 'Sholat Isya',
                'category' => 'sholat_5_waktu',
                'required' => 1,
                'options' => json_encode(['Tidak Sholat', 'Sholat di Rumah', 'Sholat di Masjid']),
                'order_position' => 5,
                'created_at' => date('Y-m-d H:i:s'),
            ],
            [
                'element_type' => 'checkbox',
                'label' => 'Qobliyah Subuh',
                'category' => 'sholat_sunnah',
                'required' => 0,
                'order_position' => 6,
                'created_at' => date('Y-m-d H:i:s'),
            ],
            [
                'element_type' => 'checkbox',
                'label' => 'Qobliyah Dzuhur',
                'category' => 'sholat_sunnah',
                'required' => 0,
                'order_position' => 7,
                'created_at' => date('Y-m-d H:i:s'),
            ],
            [
                'element_type' => 'checkbox',
                'label' => 'Ba\'diyah Dzuhur',
                'category' => 'sholat_sunnah',
                'required' => 0,
                'order_position' => 8,
                'created_at' => date('Y-m-d H:i:s'),
            ],
            [
                'element_type' => 'checkbox',
                'label' => 'Dhuha',
                'category' => 'sholat_sunnah',
                'required' => 0,
                'order_position' => 9,
                'created_at' => date('Y-m-d H:i:s'),
            ],
            [
                'element_type' => 'checkbox',
                'label' => 'Tarawih',
                'category' => 'sholat_sunnah',
                'required' => 0,
                'order_position' => 10,
                'created_at' => date('Y-m-d H:i:s'),
            ],
            [
                'element_type' => 'checkbox',
                'label' => 'Puasa Sehari',
                'category' => 'kegiatan_lainnya',
                'required' => 1,
                'order_position' => 11,
                'created_at' => date('Y-m-d H:i:s'),
            ],
            [
                'element_type' => 'checkbox',
                'label' => 'Baca Al-Quran',
                'category' => 'kegiatan_lainnya',
                'required' => 0,
                'order_position' => 12,
                'created_at' => date('Y-m-d H:i:s'),
            ],
            [
                'element_type' => 'checkbox',
                'label' => 'Sahur',
                'category' => 'kegiatan_lainnya',
                'required' => 0,
                'order_position' => 13,
                'created_at' => date('Y-m-d H:i:s'),
            ],
            [
                'element_type' => 'checkbox',
                'label' => 'Infaq/Sedekah',
                'category' => 'kegiatan_lainnya',
                'required' => 0,
                'order_position' => 14,
                'created_at' => date('Y-m-d H:i:s'),
            ],
            [
                'element_type' => 'textarea',
                'label' => 'Catatan Harian',
                'category' => 'catatan',
                'required' => 0,
                'order_position' => 15,
                'created_at' => date('Y-m-d H:i:s'),
            ],
        ];

        // Insert the form elements one by one
        foreach ($formElements as $element) {
            $this->db->table('amaliah_form_elements')->insert($element);
        }
        
        // Also seed some sample amaliah data for testing
        $sampleAmaliahData = [
            [
                'id_siswa' => 1,
                'id_tanggal' => 1,
                'sholat_subuh' => 2,
                'sholat_dzuhur' => 2,
                'sholat_ashar' => 2,
                'sholat_maghrib' => 2,
                'sholat_isya' => 2,
                'qobliyah_shubuh' => 1,
                'qobliyah_dzuhur' => 1,
                'badiah_dzuhur' => 1,
                'badiah_magrib' => 1,
                'badiah_isya' => 1,
                'dhuha' => 1,
                'tarawih' => 1,
                'tahajud' => 0,
                'witir' => 1,
                'puasa_sehari' => 1,
                'baca_quran' => 1,
                'sahur' => 1,
                'salam_ortu' => 1,
                'salam_guru' => 1,
                'belajar_dirumah' => 1,
                'bantu_ortu' => 1,
                'infaq' => 1,
                'dengar_ceramah' => 1,
                'isi_ceramah' => 'Ceramah tentang pentingnya sholat lima waktu',
                'catatan' => 'Hari ini alhamdulillah semua ibadah berjalan lancar',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ]
        ];
        
        // Insert sample amaliah data
        foreach ($sampleAmaliahData as $data) {
            // Check if record already exists
            $existing = $this->db->table('amaliahs')
                ->where(['id_siswa' => $data['id_siswa'], 'id_tanggal' => $data['id_tanggal']])
                ->get()
                ->getRow();
            
            if (!$existing) {
                $this->db->table('amaliahs')->insert($data);
            }
        }
        
        echo "Sample form elements with categories have been seeded successfully!\n";
    }
}
