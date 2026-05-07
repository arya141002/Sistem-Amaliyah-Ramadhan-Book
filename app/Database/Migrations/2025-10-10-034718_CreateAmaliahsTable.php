<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateAmaliahsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'auto_increment' => true,
            ],
            'id_siswa' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
            ],
            'tanggal' => [
                'type' => 'DATE',
            ],
            'sholat_subuh' => [
                'type' => 'TINYINT',
                'constraint' => 1,
                'default' => 0,
            ],
            'sholat_dzuhur' => [
                'type' => 'TINYINT',
                'constraint' => 1,
                'default' => 0,
            ],
            'sholat_ashar' => [
                'type' => 'TINYINT',
                'constraint' => 1,
                'default' => 0,
            ],
            'sholat_maghrib' => [
                'type' => 'TINYINT',
                'constraint' => 1,
                'default' => 0,
            ],
            'sholat_isya' => [
                'type' => 'TINYINT',
                'constraint' => 1,
                'default' => 0,
            ],
            'baca_quran' => [
                'type' => 'TINYINT',
                'constraint' => 1,
                'default' => 0,
            ],
            'sedekah' => [
                'type' => 'TINYINT',
                'constraint' => 1,
                'default' => 0,
            ],
            'puasa' => [
                'type' => 'TINYINT',
                'constraint' => 1,
                'default' => 0,
            ],
            'catatan' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);
        
        $this->forge->addPrimaryKey('id');
        // Remove foreign key constraint temporarily due to data type mismatch
        // $this->forge->addForeignKey('id_siswa', 'siswa', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('amaliahs');
    }

    public function down()
    {
        $this->forge->dropTable('amaliahs');
    }
}
