<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddParentIdToUsers extends Migration
{
    public function up()
    {
        $this->forge->addColumn('users', [
            'parent_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'null' => true,
                'default' => null,
                'after' => 'status',
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('users', 'parent_id');
    }
}
