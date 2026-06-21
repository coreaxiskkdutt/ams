<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateAdmissionsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'first_name' => ['type' => 'VARCHAR', 'constraint' => '50'],
            'last_name' => ['type' => 'VARCHAR', 'constraint' => '50'],
            'email' => ['type' => 'VARCHAR', 'constraint' => '100'],
            'phone' => ['type' => 'VARCHAR', 'constraint' => '20'],
            'dob' => ['type' => 'DATE', 'null' => true],
            'address' => ['type' => 'TEXT', 'null' => true],
            'previous_school' => ['type' => 'VARCHAR', 'constraint' => '255', 'null' => true],
            'class_applying' => ['type' => 'VARCHAR', 'constraint' => '100'],
            'status' => ['type' => 'VARCHAR', 'constraint' => '20', 'default' => 'pending'],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('admissions');
    }

    public function down()
    {
        $this->forge->dropTable('admissions');
    }
}
