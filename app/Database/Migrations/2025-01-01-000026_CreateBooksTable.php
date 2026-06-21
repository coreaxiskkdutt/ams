<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateBooksTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'             => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'title'          => ['type' => 'VARCHAR', 'constraint' => 255],
            'author'         => ['type' => 'VARCHAR', 'constraint' => 255],
            'isbn'           => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true],
            'publisher'      => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'edition'        => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true],
            'category'       => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'quantity'       => ['type' => 'INT', 'constraint' => 11, 'default' => 1],
            'available'      => ['type' => 'INT', 'constraint' => 11, 'default' => 1],
            'shelf_location' => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true],
            'created_at'     => ['type' => 'DATETIME', 'null' => true],
            'updated_at'     => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('books');
    }

    public function down()
    {
        $this->forge->dropTable('books');
    }
}
