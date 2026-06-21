<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\StaffModel;
use App\Models\UserModel;

class Staff extends BaseController
{
    public function index()
    {
        $staffModel = new StaffModel();
        $staff = $staffModel->select('staff.*, users.first_name, users.last_name, users.email, users.phone, users.username')
            ->join('users', 'users.id = staff.user_id', 'left')
            ->orderBy('staff.created_at', 'DESC')
            ->findAll();

        return view('admin/staff/index', [
            'staff' => $staff,
            'title' => 'Manage Staff',
        ]);
    }

    public function create()
    {
        $data['title'] = 'Add Staff';
        $data['users'] = (new UserModel())->where('role', 'staff')->findAll();

        if ($this->request->getMethod() === 'POST') {
            $rules = [
                'employee_id'      => 'required|max_length[50]',
                'first_name'       => 'required|min_length[2]|max_length[50]',
                'last_name'        => 'required|min_length[2]|max_length[50]',
                'email'            => 'required|valid_email',
                'phone'            => 'permit_empty|max_length[20]',
                'designation'      => 'required|max_length[100]',
                'department'       => 'required|max_length[100]',
                'qualification'    => 'permit_empty|max_length[200]',
                'joining_date'     => 'permit_empty|valid_date',
                'salary'           => 'permit_empty|numeric',
                'address'          => 'permit_empty',
                'emergency_contact' => 'permit_empty|max_length[20]',
            ];

            if ($this->validate($rules)) {
                $userModel = new UserModel();
                $userData = [
                    'username'   => $this->request->getPost('employee_id'),
                    'first_name' => $this->request->getPost('first_name'),
                    'last_name'  => $this->request->getPost('last_name'),
                    'email'      => $this->request->getPost('email'),
                    'phone'      => $this->request->getPost('phone'),
                    'role'       => 'staff',
                    'password'   => 'password',
                ];
                $userId = $userModel->insert($userData);

                (new StaffModel())->save([
                    'user_id'           => $userId,
                    'employee_id'       => $this->request->getPost('employee_id'),
                    'designation'       => $this->request->getPost('designation'),
                    'department'        => $this->request->getPost('department'),
                    'qualification'     => $this->request->getPost('qualification'),
                    'joining_date'      => $this->request->getPost('joining_date'),
                    'salary'            => $this->request->getPost('salary'),
                    'address'           => $this->request->getPost('address'),
                    'emergency_contact' => $this->request->getPost('emergency_contact'),
                ]);

                return redirect()->to('/admin/staff')->with('success', 'Staff added successfully');
            }

            $data['validation'] = $this->validator;
        }

        return view('admin/staff/form', $data);
    }

    public function edit($id)
    {
        $staffModel = new StaffModel();
        $staff = $staffModel->select('staff.*, users.first_name, users.last_name, users.email, users.phone, users.username')
            ->join('users', 'users.id = staff.user_id', 'left')
            ->where('staff.id', $id)
            ->first();

        if (!$staff) {
            return redirect()->to('/admin/staff')->with('error', 'Staff not found');
        }

        $data['staff'] = $staff;
        $data['title'] = 'Edit Staff';

        if ($this->request->getMethod() === 'POST') {
            $rules = [
                'employee_id'      => 'required|max_length[50]',
                'first_name'       => 'required|min_length[2]|max_length[50]',
                'last_name'        => 'required|min_length[2]|max_length[50]',
                'email'            => 'required|valid_email',
                'phone'            => 'permit_empty|max_length[20]',
                'designation'      => 'required|max_length[100]',
                'department'       => 'required|max_length[100]',
                'qualification'    => 'permit_empty|max_length[200]',
                'joining_date'     => 'permit_empty|valid_date',
                'salary'           => 'permit_empty|numeric',
                'address'          => 'permit_empty',
                'emergency_contact' => 'permit_empty|max_length[20]',
            ];

            if ($this->validate($rules)) {
                if ($staff['user_id']) {
                    (new UserModel())->update($staff['user_id'], [
                        'first_name' => $this->request->getPost('first_name'),
                        'last_name'  => $this->request->getPost('last_name'),
                        'email'      => $this->request->getPost('email'),
                        'phone'      => $this->request->getPost('phone'),
                    ]);
                }

                $staffModel->update($id, [
                    'employee_id'       => $this->request->getPost('employee_id'),
                    'designation'       => $this->request->getPost('designation'),
                    'department'        => $this->request->getPost('department'),
                    'qualification'     => $this->request->getPost('qualification'),
                    'joining_date'      => $this->request->getPost('joining_date'),
                    'salary'            => $this->request->getPost('salary'),
                    'address'           => $this->request->getPost('address'),
                    'emergency_contact' => $this->request->getPost('emergency_contact'),
                ]);

                return redirect()->to('/admin/staff')->with('success', 'Staff updated successfully');
            }

            $data['validation'] = $this->validator;
        }

        return view('admin/staff/form', $data);
    }

    public function delete($id)
    {
        $staffModel = new StaffModel();
        $staff = $staffModel->find($id);
        if (!$staff) {
            return redirect()->to('/admin/staff')->with('error', 'Staff not found');
        }

        if ($staff['user_id']) {
            (new UserModel())->delete($staff['user_id']);
        }
        $staffModel->delete($id);

        return redirect()->to('/admin/staff')->with('success', 'Staff deleted successfully');
    }
}
