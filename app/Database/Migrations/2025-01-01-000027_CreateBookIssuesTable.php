<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateBookIssuesTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'          => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'book_id'     => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'user_id'     => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'issue_date'  => ['type' => 'DATE'],
            'due_date'    => ['type' => 'DATE'],
            'return_date' => ['type' => 'DATE', 'null' => true],
            'status'      => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'issued'],
            'fine_amount' => ['type' => 'DECIMAL', 'constraint' => '8,2', 'default' => 0.00],
            'created_at'  => ['type' => 'DATETIME', 'null' => true],
            'updated_at'  => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('book_id');
        $this->forge->addKey('user_id');
        $this->forge->createTable('book_issues');
    }

    public function down()
    {
        $this->forge->dropTable('book_issues');
    }
}
