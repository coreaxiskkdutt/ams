<?php

namespace App\Models;

use CodeIgniter\Model;

class BookModel extends Model
{
    protected $table = 'books';
    protected $primaryKey = 'id';
    protected $allowedFields = ['title', 'author', 'isbn', 'publisher', 'edition', 'category', 'quantity', 'available', 'shelf_location'];
    protected $useTimestamps = true;
}
