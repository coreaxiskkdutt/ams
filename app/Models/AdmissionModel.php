<?php

namespace App\Models;

use CodeIgniter\Model;

class AdmissionModel extends Model
{
    protected $table = 'admissions';
    protected $primaryKey = 'id';
    protected $allowedFields = ['first_name', 'last_name', 'email', 'phone', 'dob', 'address', 'previous_school', 'class_applying', 'status', 'parent_name', 'parent_email', 'parent_phone'];
    protected $useTimestamps = true;
}
