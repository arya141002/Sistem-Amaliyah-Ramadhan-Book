<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddCategoryToAmaliahFormElements extends Migration
{
    public function up()
    {
        $fields = [
            'category' => [
                'type' => 'VARCHAR',
                'constraint' => '50',
                'null' => true,
                'after' => 'label'
            ]
        ];
        
        $this->forge->addColumn('amaliah_form_elements', $fields);
    }

    public function down()
    {
        $this->forge->dropColumn('amaliah_form_elements', 'category');
    }
}
