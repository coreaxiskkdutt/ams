<?php

namespace App\Models;

use CodeIgniter\Model;

class TimetableModel extends Model
{
    protected $table = 'timetable';
    protected $primaryKey = 'id';
    protected $allowedFields = ['student_id', 'class_id', 'day_of_week', 'start_time', 'end_time', 'room', 'faculty'];
    protected $useTimestamps = true;
}
