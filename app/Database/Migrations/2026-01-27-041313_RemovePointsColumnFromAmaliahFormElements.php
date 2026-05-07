<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class RemovePointsColumnFromAmaliahFormElements extends Migration
{
    public function up()
    {
        $this->forge->dropColumn('amaliah_form_elements', 'points');
    }

    public function down()
    {
        $this->forge->addColumn('amaliah_form_elements', [
            'points' => [
                'type' => 'INT',
                'constraint' => 11,
                'default' => 0,
                'null' => false,
                'after' => 'order_position'
            ]
        ]);
    }
}
