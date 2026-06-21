<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateHostelRoomsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'           => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'room_number'  => ['type' => 'VARCHAR', 'constraint' => 20],
            'floor'        => ['type' => 'INT', 'constraint' => 11, 'default' => 1],
            'capacity'     => ['type' => 'INT', 'constraint' => 11, 'default' => 2],
            'rent_per_month' => ['type' => 'DECIMAL', 'constraint' => '10,2', 'default' => 0.00],
            'status'       => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'available'],
            'description'  => ['type' => 'TEXT', 'null' => true],
            'created_at'   => ['type' => 'DATETIME', 'null' => true],
            'updated_at'   => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('room_number');
        $this->forge->createTable('hostel_rooms');
    }

    public function down()
    {
        $this->forge->dropTable('hostel_rooms');
    }
}
