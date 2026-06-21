<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateRolesTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'name' => ['type' => 'VARCHAR', 'constraint' => '50'],
            'slug' => ['type' => 'VARCHAR', 'constraint' => '50', 'unique' => true],
            'description' => ['type' => 'VARCHAR', 'constraint' => '255', 'null' => true],
            'hierarchy_level' => ['type' => 'INT', 'constraint' => 3, 'default' => 0],
            'category' => ['type' => 'VARCHAR', 'constraint' => '30'],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('roles');
    }

    public function down()
    {
        $this->forge->dropTable('roles');
    }
}
