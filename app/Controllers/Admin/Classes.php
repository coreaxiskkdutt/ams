<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ClassModel;
use App\Models\EnrollmentModel;
use App\Models\FeeModel;
use App\Models\ExamModel;
use App\Models\TimetableModel;

class Classes extends BaseController
{
    public function index()
    {
        $classes = (new ClassModel())->orderBy('college_type', 'ASC')->orderBy('year', 'ASC')->orderBy('semester', 'ASC')->findAll();

        $enrollmentModel = new EnrollmentModel();
        $enrollmentCounts = [];
        foreach ($classes as $c) {
            $enrollmentCounts[$c['id']] = $enrollmentModel->where('class_id', $c['id'])->countAllResults();
        }

        $data = [
            'classes'          => $classes,
            'enrollmentCounts' => $enrollmentCounts,
            'title'            => 'Manage Subjects',
        ];

        return view('admin/classes/index', $data);
    }

    public function create()
    {
        $data['title'] = 'Add Subject';

        if ($this->request->getMethod() === 'POST') {
            $rules = [
                'name'        => 'required|min_length[2]|max_length[100]',
                'code'        => 'required|max_length[20]',
                'college_type' => 'required|in_list[engineering,intermediate,diploma]',
                'year'        => 'required|integer|greater_than[0]',
                'semester'    => 'required|integer|greater_than[0]',
                'description' => 'permit_empty|max_length[500]',
            ];

            if ($this->validate($rules)) {
                (new ClassModel())->save([
                    'name'        => $this->request->getPost('name'),
                    'code'        => $this->request->getPost('code'),
                    'college_type' => $this->request->getPost('college_type'),
                    'year'        => $this->request->getPost('year'),
                    'semester'    => $this->request->getPost('semester'),
                    'description' => $this->request->getPost('description'),
                ]);

                return redirect()->to('/admin/classes')->with('success', 'Subject added successfully');
            }

            $data['validation'] = $this->validator;
        }

        return view('admin/classes/form', $data);
    }

    public function edit($id)
    {
        $model = new ClassModel();
        $class = $model->find($id);
        if (!$class) {
            return redirect()->to('/admin/classes')->with('error', 'Subject not found');
        }

        $data['class'] = $class;
        $data['title'] = 'Edit Subject';

        if ($this->request->getMethod() === 'POST') {
            $rules = [
                'name'        => 'required|min_length[2]|max_length[100]',
                'code'        => 'required|max_length[20]',
                'college_type' => 'required|in_list[engineering,intermediate,diploma]',
                'year'        => 'required|integer|greater_than[0]',
                'semester'    => 'required|integer|greater_than[0]',
                'description' => 'permit_empty|max_length[500]',
            ];

            if ($this->validate($rules)) {
                $model->update($id, [
                    'name'        => $this->request->getPost('name'),
                    'code'        => $this->request->getPost('code'),
                    'college_type' => $this->request->getPost('college_type'),
                    'year'        => $this->request->getPost('year'),
                    'semester'    => $this->request->getPost('semester'),
                    'description' => $this->request->getPost('description'),
                ]);

                return redirect()->to('/admin/classes')->with('success', 'Subject updated successfully');
            }

            $data['validation'] = $this->validator;
        }

        return view('admin/classes/form', $data);
    }

    public function delete($id)
    {
        $model = new ClassModel();
        $class = $model->find($id);
        if (!$class) {
            return redirect()->to('/admin/classes')->with('error', 'Subject not found');
        }

        (new EnrollmentModel())->where('class_id', $id)->delete();
        (new FeeModel())->where('class_id', $id)->delete();
        (new ExamModel())->where('class_id', $id)->delete();
        (new TimetableModel())->where('class_id', $id)->delete();

        $model->delete($id);

        return redirect()->to('/admin/classes')->with('success', 'Subject deleted successfully');
    }
}
