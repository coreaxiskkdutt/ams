<?php

namespace App\Models;

use CodeIgniter\Model;

class RoleModel extends Model
{
    protected $table = 'roles';
    protected $allowedFields = ['name', 'slug', 'description', 'hierarchy_level', 'category'];
    protected $useTimestamps = true;
}
