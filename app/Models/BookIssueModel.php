<?php

namespace App\Models;

use CodeIgniter\Model;

class BookIssueModel extends Model
{
    protected $table = 'book_issues';
    protected $primaryKey = 'id';
    protected $allowedFields = ['book_id', 'user_id', 'issue_date', 'due_date', 'return_date', 'status', 'fine_amount'];
    protected $useTimestamps = true;
}
