<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateHostelAllocationsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'          => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'student_id'  => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'room_id'     => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'start_date'  => ['type' => 'DATE'],
            'end_date'    => ['type' => 'DATE', 'null' => true],
            'status'      => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'active'],
            'fee_amount'  => ['type' => 'DECIMAL', 'constraint' => '10,2', 'default' => 0.00],
            'created_at'  => ['type' => 'DATETIME', 'null' => true],
            'updated_at'  => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('student_id');
        $this->forge->addKey('room_id');
        $this->forge->createTable('hostel_allocations');
    }

    public function down()
    {
        $this->forge->dropTable('hostel_allocations');
    }
}
