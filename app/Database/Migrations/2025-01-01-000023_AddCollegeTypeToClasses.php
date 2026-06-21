<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddCollegeTypeToClasses extends Migration
{
    public function up()
    {
        $this->forge->addColumn('classes', [
            'college_type' => [
                'type' => 'VARCHAR',
                'constraint' => 20,
                'null' => true,
                'default' => null,
                'after' => 'code',
            ],
            'year' => [
                'type' => 'INT',
                'constraint' => 2,
                'null' => true,
                'default' => null,
                'after' => 'college_type',
            ],
            'semester' => [
                'type' => 'INT',
                'constraint' => 2,
                'null' => true,
                'default' => null,
                'after' => 'year',
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('classes', 'college_type');
        $this->forge->dropColumn('classes', 'year');
        $this->forge->dropColumn('classes', 'semester');
    }
}
