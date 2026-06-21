<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\FeeModel;
use App\Models\ClassModel;

class Fees extends BaseController
{
    public function index()
    {
        $fees = (new FeeModel())
            ->select('fees.*, classes.name as class_name, classes.code as class_code, classes.college_type')
            ->join('classes', 'classes.id = fees.class_id')
            ->orderBy('fees.created_at', 'DESC')
            ->findAll();

        $data = [
            'fees'  => $fees,
            'title' => 'Manage Fees',
        ];

        return view('admin/fees/index', $data);
    }

    public function create()
    {
        $data['title'] = 'Add Fee';
        $data['classes'] = (new ClassModel())->orderBy('college_type', 'ASC')->orderBy('year', 'ASC')->orderBy('semester', 'ASC')->findAll();

        if ($this->request->getMethod() === 'POST') {
            $rules = [
                'name'     => 'required|min_length[2]|max_length[100]',
                'class_id' => 'required|integer',
                'amount'   => 'required|numeric|greater_than[0]',
                'type'     => 'required|in_list[tuition,lab,library,other]',
                'due_date' => 'permit_empty|valid_date',
            ];

            if ($this->validate($rules)) {
                (new FeeModel())->save([
                    'name'     => $this->request->getPost('name'),
                    'class_id' => $this->request->getPost('class_id'),
                    'amount'   => $this->request->getPost('amount'),
                    'type'     => $this->request->getPost('type'),
                    'due_date' => $this->request->getPost('due_date'),
                ]);

                return redirect()->to('/admin/fees')->with('success', 'Fee added successfully');
            }

            $data['validation'] = $this->validator;
        }

        return view('admin/fees/form', $data);
    }

    public function edit($id)
    {
        $model = new FeeModel();
        $fee = $model->find($id);
        if (!$fee) {
            return redirect()->to('/admin/fees')->with('error', 'Fee not found');
        }

        $data['fee'] = $fee;
        $data['title'] = 'Edit Fee';
        $data['classes'] = (new ClassModel())->orderBy('college_type', 'ASC')->orderBy('year', 'ASC')->orderBy('semester', 'ASC')->findAll();

        if ($this->request->getMethod() === 'POST') {
            $rules = [
                'name'     => 'required|min_length[2]|max_length[100]',
                'class_id' => 'required|integer',
                'amount'   => 'required|numeric|greater_than[0]',
                'type'     => 'required|in_list[tuition,lab,library,other]',
                'due_date' => 'permit_empty|valid_date',
            ];

            if ($this->validate($rules)) {
                $model->update($id, [
                    'name'     => $this->request->getPost('name'),
                    'class_id' => $this->request->getPost('class_id'),
                    'amount'   => $this->request->getPost('amount'),
                    'type'     => $this->request->getPost('type'),
                    'due_date' => $this->request->getPost('due_date'),
                ]);

                return redirect()->to('/admin/fees')->with('success', 'Fee updated successfully');
            }

            $data['validation'] = $this->validator;
        }

        return view('admin/fees/form', $data);
    }

    public function delete($id)
    {
        $model = new FeeModel();
        $fee = $model->find($id);
        if (!$fee) {
            return redirect()->to('/admin/fees')->with('error', 'Fee not found');
        }

        $model->delete($id);

        return redirect()->to('/admin/fees')->with('success', 'Fee deleted successfully');
    }
}
