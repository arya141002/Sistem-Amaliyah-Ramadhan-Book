<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateAmaliahFormDataTable extends Migration
{
    public function up()
    {
        // Create main amaliah records table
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
            'id_tanggal' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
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
        
        $this->forge->addKey('id', true);
        $this->forge->createTable('amaliah_records');
        
        // Create form data table to store dynamic field values
        $this->forge->addField([
            'id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'auto_increment' => true,
            ],
            'amaliah_record_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
            ],
            'field_name' => [
                'type' => 'VARCHAR',
                'constraint' => '100',
            ],
            'field_value' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'field_type' => [
                'type' => 'VARCHAR',
                'constraint' => '50',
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
        
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('amaliah_record_id', 'amaliah_records', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('amaliah_form_data');
    }

    public function down()
    {
        $this->forge->dropTable('amaliah_form_data');
        $this->forge->dropTable('amaliah_records');
    }
}
