<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\AdmissionModel;
use App\Models\UserModel;
use App\Models\ClassModel;
use App\Models\EnrollmentModel;
use App\Models\NotificationModel;

class Admissions extends BaseController
{
    public function index()
    {
        $pendingCount  = (new AdmissionModel())->where('status', 'pending')->countAllResults();
        $approvedCount = (new AdmissionModel())->where('status', 'approved')->countAllResults();
        $rejectedCount = (new AdmissionModel())->where('status', 'rejected')->countAllResults();

        $status = $this->request->getGet('status');
        $query = (new AdmissionModel())->orderBy('created_at', 'DESC');
        if ($status && in_array($status, ['pending', 'approved', 'rejected'])) {
            $query->where('status', $status);
        }
        $applications = $query->findAll();

        return view('admin/admissions/index', [
            'applications'  => $applications,
            'pendingCount'  => $pendingCount,
            'approvedCount' => $approvedCount,
            'rejectedCount' => $rejectedCount,
            'currentStatus' => $status,
            'title'         => 'Manage Admissions',
        ]);
    }

    public function view($id)
    {
        $app = (new AdmissionModel())->find($id);
        if (!$app) {
            return redirect()->to('/admin/admissions')->with('error', 'Application not found');
        }

        return view('admin/admissions/view', [
            'app'   => $app,
            'title' => 'Application Details',
        ]);
    }

    public function approve($id)
    {
        $model = new AdmissionModel();
        $app = $model->find($id);
        if (!$app) {
            return redirect()->to('/admin/admissions')->with('error', 'Application not found');
        }

        $model->update($id, ['status' => 'approved']);

        $username = strtolower(substr($app['first_name'], 0, 1) . $app['last_name']) . rand(10, 99);
        $existingUser = (new UserModel())->where('username', $username)->first();
        if ($existingUser) {
            $username .= rand(100, 999);
        }

        $collegeType = '';
        $year = 1;
        $semester = 1;

        $classApplying = $app['class_applying'] ?? '';
        if (str_contains($classApplying, '::')) {
            $parts = explode('::', $classApplying);
            $classId = (int)$parts[0];
            if ($classId > 0) {
                $classInfo = (new ClassModel())->find($classId);
                if ($classInfo) {
                    $collegeType = $classInfo['college_type'];
                    $year = (int)$classInfo['year'];
                    $semester = (int)$classInfo['semester'];
                }
            }
        }

        $studentId = (new UserModel())->insert([
            'username'        => $username,
            'first_name'      => $app['first_name'],
            'last_name'       => $app['last_name'],
            'email'           => $app['email'],
            'phone'           => $app['phone'],
            'role'            => 'student',
            'password'        => 'password',
            'college_type'    => $collegeType,
            'current_year'    => $year,
            'current_semester' => $semester,
            'status'          => 'active',
        ]);

        if ($studentId && $collegeType) {
            $this->autoEnroll($studentId, $collegeType, $year, $semester);
            (new NotificationModel())->save([
                'user_id' => $studentId,
                'title'   => 'Welcome to the College!',
                'message' => 'Your admission has been approved. You are now enrolled in ' . ucfirst($collegeType) . ' - Year ' . $year . ' Sem ' . $semester,
                'type'    => 'system',
            ]);
        }

        return redirect()->to('/admin/admissions')->with('success', "Application approved. Student account created (username: {$username}, password: password)");
    }

    public function reject($id)
    {
        $model = new AdmissionModel();
        $app = $model->find($id);
        if (!$app) {
            return redirect()->to('/admin/admissions')->with('error', 'Application not found');
        }

        $model->update($id, ['status' => 'rejected']);
        return redirect()->to('/admin/admissions')->with('success', 'Application rejected');
    }

    public function delete($id)
    {
        $model = new AdmissionModel();
        $app = $model->find($id);
        if (!$app) {
            return redirect()->to('/admin/admissions')->with('error', 'Application not found');
        }

        $model->delete($id);
        return redirect()->to('/admin/admissions')->with('success', 'Application deleted');
    }

    private function autoEnroll($studentId, $collegeType, $year, $semester)
    {
        $classModel = new ClassModel();
        $semester = $semester !== null ? (int)$semester : null;

        $classModel->where('college_type', $collegeType)->where('year', (int)$year);
        if ($semester === null) {
            $classModel->where('semester', null);
        } else {
            $classModel->where('semester', $semester);
        }
        $classes = $classModel->findAll();

        $enrollmentModel = new EnrollmentModel();
        foreach ($classes as $c) {
            $exists = $enrollmentModel->where('student_id', $studentId)->where('class_id', $c['id'])->first();
            if (!$exists) {
                $enrollmentModel->save(['student_id' => $studentId, 'class_id' => $c['id']]);
            }
        }
    }
}
