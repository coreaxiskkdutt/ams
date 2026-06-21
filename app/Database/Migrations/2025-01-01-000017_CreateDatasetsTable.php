<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateDatasetsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'name' => ['type' => 'VARCHAR', 'constraint' => '50'],
            'slug' => ['type' => 'VARCHAR', 'constraint' => '50', 'unique' => true],
            'description' => ['type' => 'VARCHAR', 'constraint' => '255', 'null' => true],
            'category' => ['type' => 'VARCHAR', 'constraint' => '30', 'null' => true],
            'is_sensitive' => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('datasets');
    }

    public function down()
    {
        $this->forge->dropTable('datasets');
    }
}
