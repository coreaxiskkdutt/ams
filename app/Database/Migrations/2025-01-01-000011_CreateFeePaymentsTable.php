<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateFeePaymentsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'fee_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'student_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'amount_paid' => ['type' => 'DECIMAL', 'constraint' => '10,2'],
            'payment_method' => ['type' => 'VARCHAR', 'constraint' => '50'],
            'transaction_id' => ['type' => 'VARCHAR', 'constraint' => '255', 'null' => true],
            'status' => ['type' => 'VARCHAR', 'constraint' => '20', 'default' => 'completed'],
            'payment_date' => ['type' => 'DATETIME'],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('fee_payments');
    }

    public function down()
    {
        $this->forge->dropTable('fee_payments');
    }
}
