<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddParentFieldsToAdmissions extends Migration
{
    public function up()
    {
        $this->forge->addColumn('admissions', [
            'parent_name' => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'parent_email' => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'parent_phone' => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('admissions', ['parent_name', 'parent_email', 'parent_phone']);
    }
}
