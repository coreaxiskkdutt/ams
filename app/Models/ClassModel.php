<?php

namespace App\Models;

use CodeIgniter\Model;

class ClassModel extends Model
{
    protected $table = 'classes';
    protected $primaryKey = 'id';
    protected $allowedFields = ['name', 'code', 'college_type', 'year', 'semester', 'description'];
    protected $useTimestamps = true;
}
