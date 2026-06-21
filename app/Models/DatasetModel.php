<?php

namespace App\Models;

use CodeIgniter\Model;

class DatasetModel extends Model
{
    protected $table = 'datasets';
    protected $allowedFields = ['name', 'slug', 'description', 'category', 'is_sensitive'];
}
