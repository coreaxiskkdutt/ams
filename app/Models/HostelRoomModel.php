<?php

namespace App\Models;

use CodeIgniter\Model;

class HostelRoomModel extends Model
{
    protected $table = 'hostel_rooms';
    protected $primaryKey = 'id';
    protected $allowedFields = ['room_number', 'floor', 'capacity', 'rent_per_month', 'status', 'description'];
    protected $useTimestamps = true;
}
