<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class UpdateAmaliahFormElementsTo100Points extends Migration
{
    public function up()
    {
        $db = \Config\Database::connect();
        
        // Update points for 5 daily prayers (Sholat 5 Waktu) - 15 points each = 75 points
        $db->table('amaliah_form_elements')
           ->whereIn('id', [1, 2, 3, 4, 5])
           ->set('points', 15)
           ->update();
        
        // Update points for sunnah prayers - 5 points each = 25 points
        $db->table('amaliah_form_elements')
           ->whereIn('id', [6, 7, 8, 9, 10])
           ->set('points', 5)
           ->update();
    }

    public function down()
    {
        $db = \Config\Database::connect();
        
        // Revert to original points
        $db->table('amaliah_form_elements')
           ->whereIn('id', [1, 2, 3, 4, 5])
           ->set('points', 10)
           ->update();
        
        $db->table('amaliah_form_elements')
           ->whereIn('id', [6, 7, 8, 9, 10])
           ->set('points', 5)
           ->update();
    }
}
