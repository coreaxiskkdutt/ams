<?php

namespace App\Controllers;

use App\Models\ClassModel;

class Courses extends BaseController
{
    public function index()
    {
        $classes = (new ClassModel())
            ->orderBy('college_type', 'ASC')
            ->orderBy('year', 'ASC')
            ->orderBy('semester', 'ASC')
            ->orderBy('name', 'ASC')
            ->findAll();

        $grouped = [];
        foreach ($classes as $c) {
            $type = $c['college_type'] ?? 'general';
            $grouped[$type][] = $c;
        }

        return view('courses/index', [
            'grouped' => $grouped,
            'title'   => 'Courses Offered',
        ]);
    }
}
