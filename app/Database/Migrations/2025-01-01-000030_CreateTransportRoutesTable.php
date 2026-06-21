<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateTransportRoutesTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'            => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'route_name'    => ['type' => 'VARCHAR', 'constraint' => 100],
            'description'   => ['type' => 'TEXT', 'null' => true],
            'vehicle_number' => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true],
            'driver_name'   => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'driver_phone'  => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true],
            'status'        => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'active'],
            'created_at'    => ['type' => 'DATETIME', 'null' => true],
            'updated_at'    => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('transport_routes');
    }

    public function down()
    {
        $this->forge->dropTable('transport_routes');
    }
}
