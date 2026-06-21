<?php

namespace App\Models;

use CodeIgniter\Model;

class HostelAllocationModel extends Model
{
    protected $table = 'hostel_allocations';
    protected $primaryKey = 'id';
    protected $allowedFields = ['student_id', 'room_id', 'start_date', 'end_date', 'status', 'fee_amount'];
    protected $useTimestamps = true;
}
