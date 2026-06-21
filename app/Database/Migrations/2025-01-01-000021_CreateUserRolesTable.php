<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateUserRolesTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'user_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'role_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey(['user_id', 'role_id']);
        $this->forge->createTable('user_roles');

        // Migrate existing role assignments
        $users = $this->db->table('users')->select('id, role_id')->where('role_id IS NOT NULL')->get()->getResultArray();
        foreach ($users as $u) {
            $this->db->table('user_roles')->insert(['user_id' => (int)$u['id'], 'role_id' => (int)$u['role_id']]);
        }
    }

    public function down()
    {
        $this->forge->dropTable('user_roles');
    }
}
