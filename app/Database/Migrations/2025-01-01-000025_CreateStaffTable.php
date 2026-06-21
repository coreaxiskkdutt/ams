<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateStaffTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'                => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'user_id'           => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'employee_id'       => ['type' => 'VARCHAR', 'constraint' => 50],
            'designation'       => ['type' => 'VARCHAR', 'constraint' => 100],
            'department'        => ['type' => 'VARCHAR', 'constraint' => 100],
            'qualification'     => ['type' => 'VARCHAR', 'constraint' => 200, 'null' => true],
            'joining_date'      => ['type' => 'DATE', 'null' => true],
            'salary'            => ['type' => 'DECIMAL', 'constraint' => '10,2', 'null' => true],
            'address'           => ['type' => 'TEXT', 'null' => true],
            'emergency_contact' => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true],
            'status'            => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'active'],
            'created_at'        => ['type' => 'DATETIME', 'null' => true],
            'updated_at'        => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('user_id');
        $this->forge->createTable('staff');
    }

    public function down()
    {
        $this->forge->dropTable('staff');
    }
}
