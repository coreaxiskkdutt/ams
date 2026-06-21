<?php

namespace App\Models;

use CodeIgniter\Model;

class DocumentModel extends Model
{
    protected $table = 'documents';
    protected $primaryKey = 'id';
    protected $allowedFields = ['user_id', 'name', 'file_path', 'file_type', 'size', 'category'];
    protected $useTimestamps = false;
    protected $createdField = 'created_at';
}
