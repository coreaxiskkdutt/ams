<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateRoleDatasetPermissionsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'role_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'dataset_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'can_create' => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'can_read' => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'can_update' => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'can_delete' => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey(['role_id', 'dataset_id']);
        $this->forge->createTable('role_dataset_permissions');
    }

    public function down()
    {
        $this->forge->dropTable('role_dataset_permissions');
    }
}
