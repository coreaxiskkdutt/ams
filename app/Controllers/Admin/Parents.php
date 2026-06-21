<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\UserModel;

class Parents extends BaseController
{
    public function index()
    {
        $parents = (new UserModel())
            ->where('role', 'parent')
            ->orderBy('first_name', 'ASC')
            ->findAll();

        $students = (new UserModel())
            ->where('role', 'student')
            ->where('parent_id !=', 0)
            ->findAll();

        $childrenMap = [];
        foreach ($students as $s) {
            $childrenMap[$s['parent_id']][] = $s;
        }

        return view('admin/parents/index', [
            'parents'     => $parents,
            'childrenMap' => $childrenMap,
            'title'       => 'Manage Parents',
        ]);
    }

    public function create()
    {
        $data['title'] = 'Add Parent';
        $data['students'] = (new UserModel())->where('role', 'student')->where('parent_id', null)->orWhere('parent_id', 0)->findAll();

        if ($this->request->getMethod() === 'POST') {
            $rules = [
                'first_name' => 'required|min_length[2]|max_length[50]',
                'last_name'  => 'required|min_length[2]|max_length[50]',
                'username'   => 'required|is_unique[users.username]',
                'email'      => 'required|valid_email|is_unique[users.email]',
                'password'   => 'required|min_length[6]',
                'phone'      => 'permit_empty|max_length[20]',
            ];

            if ($this->validate($rules)) {
                $model = new UserModel();
                $parentId = $model->insert([
                    'first_name' => $this->request->getPost('first_name'),
                    'last_name'  => $this->request->getPost('last_name'),
                    'username'   => $this->request->getPost('username'),
                    'email'      => $this->request->getPost('email'),
                    'password'   => $this->request->getPost('password'),
                    'phone'      => $this->request->getPost('phone'),
                    'role'       => 'parent',
                ]);

                $childIds = $this->request->getPost('child_ids');
                if (!empty($childIds)) {
                    foreach ($childIds as $childId) {
                        (new UserModel())->update($childId, ['parent_id' => $parentId]);
                    }
                }

                return redirect()->to('/admin/parents')->with('success', 'Parent added successfully');
            }

            $data['validation'] = $this->validator;
        }

        return view('admin/parents/form', $data);
    }

    public function edit($id)
    {
        $model = new UserModel();
        $parent = $model->find($id);
        if (!$parent || $parent['role'] !== 'parent') {
            return redirect()->to('/admin/parents')->with('error', 'Parent not found');
        }

        $data['parent'] = $parent;
        $data['title'] = 'Edit Parent';
        $data['students'] = (new UserModel())->where('role', 'student')->findAll();

        $linkedStudentIds = [];
        foreach ($data['students'] as $s) {
            if ($s['parent_id'] == $id) {
                $linkedStudentIds[] = $s['id'];
            }
        }
        $data['linkedStudentIds'] = $linkedStudentIds;

        if ($this->request->getMethod() === 'POST') {
            $rules = [
                'first_name' => 'required|min_length[2]|max_length[50]',
                'last_name'  => 'required|min_length[2]|max_length[50]',
                'username'   => "required|is_unique[users.username,id,{$id}]",
                'email'      => "required|valid_email|is_unique[users.email,id,{$id}]",
                'phone'      => 'permit_empty|max_length[20]',
            ];

            if ($this->validate($rules)) {
                $saveData = [
                    'id'         => $id,
                    'first_name' => $this->request->getPost('first_name'),
                    'last_name'  => $this->request->getPost('last_name'),
                    'username'   => $this->request->getPost('username'),
                    'email'      => $this->request->getPost('email'),
                    'phone'      => $this->request->getPost('phone'),
                ];

                if ($this->request->getPost('password')) {
                    $saveData['password'] = $this->request->getPost('password');
                }

                $model->save($saveData);

                foreach ($data['students'] as $s) {
                    if (in_array($s['id'], $linkedStudentIds) && !in_array($s['id'], (array)$this->request->getPost('child_ids'))) {
                        (new UserModel())->update($s['id'], ['parent_id' => null]);
                    }
                }

                $childIds = $this->request->getPost('child_ids') ?: [];
                foreach ($childIds as $childId) {
                    (new UserModel())->update($childId, ['parent_id' => $id]);
                }

                return redirect()->to('/admin/parents')->with('success', 'Parent updated successfully');
            }

            $data['validation'] = $this->validator;
        }

        return view('admin/parents/form', $data);
    }

    public function delete($id)
    {
        $model = new UserModel();
        $parent = $model->find($id);
        if (!$parent || $parent['role'] !== 'parent') {
            return redirect()->to('/admin/parents')->with('error', 'Parent not found');
        }

        (new UserModel())->where('parent_id', $id)->set(['parent_id' => null])->update();
        $model->delete($id);

        return redirect()->to('/admin/parents')->with('success', 'Parent deleted successfully');
    }
}
