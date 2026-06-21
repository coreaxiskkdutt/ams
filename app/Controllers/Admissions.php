<?php

namespace App\Controllers;

use App\Models\AdmissionModel;
use App\Models\ClassModel;

class Admissions extends BaseController
{
    public function index()
    {
        return view('admissions/apply', [
            'title'   => 'Apply for Admission',
            'classes' => (new ClassModel())->orderBy('college_type', 'ASC')->orderBy('name', 'ASC')->findAll(),
        ]);
    }

    public function submit()
    {
        $rules = [
            'first_name'    => 'required|min_length[2]|max_length[50]',
            'last_name'     => 'required|min_length[2]|max_length[50]',
            'email'         => 'required|valid_email',
            'phone'         => 'required|min_length[10]|max_length[20]',
            'dob'           => 'permit_empty|valid_date',
            'address'       => 'permit_empty',
            'previous_school' => 'permit_empty|max_length[255]',
            'class_applying' => 'required|max_length[100]',
            'parent_name'   => 'permit_empty|max_length[100]',
            'parent_email'  => 'permit_empty|valid_email',
            'parent_phone'  => 'permit_empty|max_length[20]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        (new AdmissionModel())->save([
            'first_name'     => $this->request->getPost('first_name'),
            'last_name'      => $this->request->getPost('last_name'),
            'email'          => $this->request->getPost('email'),
            'phone'          => $this->request->getPost('phone'),
            'dob'            => $this->request->getPost('dob'),
            'address'        => $this->request->getPost('address'),
            'previous_school' => $this->request->getPost('previous_school'),
            'class_applying' => $this->request->getPost('class_applying'),
            'status'         => 'pending',
            'parent_name'    => $this->request->getPost('parent_name'),
            'parent_email'   => $this->request->getPost('parent_email'),
            'parent_phone'   => $this->request->getPost('parent_phone'),
        ]);

        return redirect()->to('/admissions/apply')->with('success', 'Your application has been submitted successfully! We will contact you soon.');
    }
}
