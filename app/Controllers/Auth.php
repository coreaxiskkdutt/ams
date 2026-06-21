<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    public function login()
    {
        if (session()->has('user')) {
            $role = session()->get('user')['role'] ?? 'parent';
            return $role === 'admin' ? redirect()->to('/admin/dashboard') : redirect()->to('/parent/dashboard');
        }
        return view('auth/login');
    }

    public function authenticate()
    {
        $rules = ['login' => 'required', 'password' => 'required'];
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $model = new UserModel();
        $user = $model->where('username', $this->request->getPost('login'))
            ->orWhere('email', $this->request->getPost('login'))
            ->first();

        if (!$user || !password_verify($this->request->getPost('password'), $user['password'])) {
            return redirect()->back()->withInput()->with('error', 'Invalid credentials');
        }

        session()->set('user', [
            'id'         => $user['id'],
            'username'   => $user['username'],
            'email'      => $user['email'],
            'first_name' => $user['first_name'],
            'last_name'  => $user['last_name'],
            'role'       => $user['role'] ?? 'parent',
        ]);

        $redirect = ($user['role'] ?? 'parent') === 'admin' ? '/admin/dashboard' : '/parent/dashboard';
        return redirect()->to($redirect)->with('success', 'Welcome back, ' . $user['first_name'] . '!');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login')->with('success', 'You have been logged out');
    }
}
