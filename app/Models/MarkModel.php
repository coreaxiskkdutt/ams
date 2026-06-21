<?php

namespace App\Models;

use CodeIgniter\Model;

class MarkModel extends Model
{
    protected $table = 'marks';
    protected $primaryKey = 'id';
    protected $allowedFields = ['student_id', 'exam_id', 'class_id', 'marks_obtained', 'remarks'];
    protected $useTimestamps = true;
}
