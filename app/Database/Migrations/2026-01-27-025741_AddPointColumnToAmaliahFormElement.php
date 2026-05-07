<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddPointColumnToAmaliahFormElement extends Migration
{
    public function up()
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

    public function down()
    {
        $this->forge->dropColumn('amaliah_form_elements', 'points');
    }
}
