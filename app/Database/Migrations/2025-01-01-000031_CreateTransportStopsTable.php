<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateTransportStopsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'          => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'route_id'    => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'stop_name'   => ['type' => 'VARCHAR', 'constraint' => 100],
            'stop_order'  => ['type' => 'INT', 'constraint' => 11, 'default' => 0],
            'pickup_time' => ['type' => 'TIME', 'null' => true],
            'drop_time'   => ['type' => 'TIME', 'null' => true],
            'fare'        => ['type' => 'DECIMAL', 'constraint' => '10,2', 'default' => 0.00],
            'created_at'  => ['type' => 'DATETIME', 'null' => true],
            'updated_at'  => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('route_id');
        $this->forge->createTable('transport_stops');
    }

    public function down()
    {
        $this->forge->dropTable('transport_stops');
    }
}
