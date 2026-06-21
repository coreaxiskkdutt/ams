<?php

namespace App\Models;

use CodeIgniter\Model;

class ExamModel extends Model
{
    protected $table = 'exams';
    protected $primaryKey = 'id';
    protected $allowedFields = ['name', 'class_id', 'type', 'max_marks', 'date'];
    protected $useTimestamps = true;
}
