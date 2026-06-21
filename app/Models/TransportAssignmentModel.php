<?php

namespace App\Models;

use CodeIgniter\Model;

class TransportAssignmentModel extends Model
{
    protected $table = 'transport_assignments';
    protected $primaryKey = 'id';
    protected $allowedFields = ['student_id', 'route_id', 'stop_id', 'status'];
    protected $useTimestamps = true;
}
