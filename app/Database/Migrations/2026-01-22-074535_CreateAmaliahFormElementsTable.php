<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateAmaliahFormElementsTable extends Migration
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
            'element_type' => [
                'type' => 'VARCHAR',
                'constraint' => '50',
            ],
            'label' => [
                'type' => 'TEXT',
            ],
            'category' => [
                'type' => 'VARCHAR',
                'constraint' => '50',
                'null' => true,
            ],
            'required' => [
                'type' => 'TINYINT',
                'constraint' => 1,
                'default' => 0,
            ],
            'options' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'order_position' => [
                'type' => 'INT',
                'constraint' => 11,
                'default' => 1,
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
        $this->forge->createTable('amaliah_form_elements');
    }

    public function down()
    {
        $this->forge->dropTable('amaliah_form_elements');
    }
}