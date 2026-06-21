<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index()
    {
        if (session()->has('user')) {
            $role = session()->get('user')['role'] ?? 'parent';
            return $role === 'admin' ? redirect()->to('/admin/dashboard') : redirect()->to('/parent/dashboard');
        }
        return view('home/index');
    }
}
