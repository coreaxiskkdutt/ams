<?php

namespace App\Models;

use CodeIgniter\Model;

class FeePaymentModel extends Model
{
    protected $table = 'fee_payments';
    protected $primaryKey = 'id';
    protected $allowedFields = ['fee_id', 'student_id', 'amount_paid', 'payment_method', 'transaction_id', 'status', 'payment_date'];
    protected $useTimestamps = false;
    protected $createdField = 'created_at';
}
