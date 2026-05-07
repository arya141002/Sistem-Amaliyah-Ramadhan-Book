<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddIndexesToAmaliahTables extends Migration
{
    public function up()
    {
        // Add indexes to amaliah_records table
        $this->forge->addKey(['id_siswa', 'id_tanggal'], false, false, 'idx_amaliah_records_student_date');
        $this->forge->addKey('id_siswa', false, false, 'idx_amaliah_records_student');
        $this->forge->addKey('id_tanggal', false, false, 'idx_amaliah_records_date');
        $this->forge->addKey('created_at', false, false, 'idx_amaliah_records_created');
        $this->forge->processIndexes('amaliah_records');
        
        // Add indexes to amaliah_form_data table
        $this->forge->addKey('amaliah_record_id', false, false, 'idx_amaliah_form_data_record');
        $this->forge->addKey('field_name', false, false, 'idx_amaliah_form_data_field');
        $this->forge->addKey(['amaliah_record_id', 'field_name'], false, false, 'idx_amaliah_form_data_record_field');
        $this->forge->processIndexes('amaliah_form_data');
    }

    public function down()
    {
        // Drop indexes from amaliah_form_data table
        $this->forge->dropKey('amaliah_form_data', 'idx_amaliah_form_data_record');
        $this->forge->dropKey('amaliah_form_data', 'idx_amaliah_form_data_field');
        $this->forge->dropKey('amaliah_form_data', 'idx_amaliah_form_data_record_field');
        
        // Drop indexes from amaliah_records table
        $this->forge->dropKey('amaliah_records', 'idx_amaliah_records_student_date');
        $this->forge->dropKey('amaliah_records', 'idx_amaliah_records_student');
        $this->forge->dropKey('amaliah_records', 'idx_amaliah_records_date');
        $this->forge->dropKey('amaliah_records', 'idx_amaliah_records_created');
    }
}
