<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AdminFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        if (!session()->has('user') || session()->get('user')['role'] !== 'admin') {
            return redirect()->to('/login')->with('error', 'Admin access required');
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null) {}
}
