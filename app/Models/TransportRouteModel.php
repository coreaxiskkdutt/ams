<?php

namespace App\Models;

use CodeIgniter\Model;

class TransportRouteModel extends Model
{
    protected $table = 'transport_routes';
    protected $primaryKey = 'id';
    protected $allowedFields = ['route_name', 'description', 'vehicle_number', 'driver_name', 'driver_phone', 'status'];
    protected $useTimestamps = true;
}
