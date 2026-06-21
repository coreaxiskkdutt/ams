<?php

namespace App\Models;

use CodeIgniter\Model;

class FeeModel extends Model
{
    protected $table = 'fees';
    protected $primaryKey = 'id';
    protected $allowedFields = ['name', 'class_id', 'amount', 'type', 'due_date'];
    protected $useTimestamps = true;
}
