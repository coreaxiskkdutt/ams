<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateTimetableTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'student_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'class_id'   => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'day_of_week' => ['type' => 'INT', 'constraint' => 1], // 1=Mon .. 5=Fri
            'start_time'  => ['type' => 'TIME'],
            'end_time'    => ['type' => 'TIME'],
            'room'        => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true],
            'faculty'     => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'created_at'  => ['type' => 'DATETIME', 'null' => true],
            'updated_at'  => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('timetable');
    }

    public function down()
    {
        $this->forge->dropTable('timetable');
    }
}
