<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddCollegeTypeToUsers extends Migration
{
    public function up()
    {
        $this->forge->addColumn('users', [
            'college_type' => [
                'type' => 'VARCHAR',
                'constraint' => 20,
                'null' => true,
                'default' => null,
                'after' => 'parent_id',
            ],
            'current_year' => [
                'type' => 'INT',
                'constraint' => 2,
                'null' => true,
                'default' => null,
                'after' => 'college_type',
            ],
            'current_semester' => [
                'type' => 'INT',
                'constraint' => 2,
                'null' => true,
                'default' => null,
                'after' => 'current_year',
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('users', 'college_type');
        $this->forge->dropColumn('users', 'current_year');
        $this->forge->dropColumn('users', 'current_semester');
    }
}
