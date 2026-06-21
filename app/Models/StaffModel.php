<?php

namespace App\Models;

use CodeIgniter\Model;

class StaffModel extends Model
{
    protected $table = 'staff';
    protected $primaryKey = 'id';
    protected $allowedFields = ['user_id', 'employee_id', 'designation', 'department', 'qualification', 'joining_date', 'salary', 'address', 'emergency_contact', 'status'];
    protected $useTimestamps = true;
}
