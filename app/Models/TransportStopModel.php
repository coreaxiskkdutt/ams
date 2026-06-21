<?php

namespace App\Models;

use CodeIgniter\Model;

class TransportStopModel extends Model
{
    protected $table = 'transport_stops';
    protected $primaryKey = 'id';
    protected $allowedFields = ['route_id', 'stop_name', 'stop_order', 'pickup_time', 'drop_time', 'fare'];
    protected $useTimestamps = true;
}
