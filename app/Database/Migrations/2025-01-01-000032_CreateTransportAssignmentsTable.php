<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateTransportAssignmentsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'         => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'student_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'route_id'   => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'stop_id'    => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'status'     => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'active'],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('student_id');
        $this->forge->addKey('route_id');
        $this->forge->createTable('transport_assignments');
    }

    public function down()
    {
        $this->forge->dropTable('transport_assignments');
    }
}
