<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class FixAmaliahRecordsDataInconsistency extends Migration
{
    public function up()
    {
        $db = \Config\Database::connect();
        
        // Delete amaliah_form_data records that reference invalid amaliah_records
        $db->table('amaliah_form_data')
           ->where('amaliah_record_id', 9)
           ->delete();
        
        // Delete amaliah_records with invalid id_tanggal
        $db->table('amaliah_records')
           ->whereIn('id_tanggal', [90, 91])
           ->delete();
    }

    public function down()
    {
        // This migration cannot be rolled back as it deletes data
        // If you need to restore the data, you would need to recreate it manually
    }
}
