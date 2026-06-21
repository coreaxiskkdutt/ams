<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\UserModel;
use App\Models\EnrollmentModel;
use App\Models\FeeModel;
use App\Models\FeePaymentModel;
use App\Models\ClassModel;
use App\Models\AttendanceModel;
use App\Models\MarkModel;
use App\Models\ExamModel;
use App\Models\GradeModel;
use App\Models\TimetableModel;
use App\Models\NotificationModel;

class Students extends BaseController
{
    public function index()
    {
        $allStudents = (new UserModel())->where('role', 'student')->findAll();

        $statusCounts = ['active' => 0, 'graduated' => 0, 'inactive' => 0];
        foreach ($allStudents as $s) {
            $st = $s['status'] ?? 'active';
            $statusCounts[$st] = ($statusCounts[$st] ?? 0) + 1;
        }

        $status = $this->request->getGet('status');
        if ($status && in_array($status, ['active', 'graduated', 'inactive'])) {
            $students = array_filter($allStudents, fn($s) => ($s['status'] ?? 'active') === $status);
        } else {
            $students = $allStudents;
        }

        $parents = (new UserModel())
            ->where('role', 'parent')
            ->findAll();
        $parentMap = [];
        foreach ($parents as $p) {
            $parentMap[$p['id']] = $p['first_name'] . ' ' . $p['last_name'];
        }

        $data = [
            'students'     => $students,
            'parentMap'    => $parentMap,
            'statusCounts' => $statusCounts,
            'currentStatus' => $status,
            'title'        => 'Manage Students',
        ];

        return view('admin/students/index', $data);
    }

    public function create()
    {
        $data['title'] = 'Add Student';
        $data['parents'] = (new UserModel())->where('role', 'parent')->findAll();

        if ($this->request->getMethod() === 'POST') {
            $rules = [
                'first_name' => 'required|min_length[2]|max_length[50]',
                'last_name'  => 'required|min_length[2]|max_length[50]',
                'username'   => 'required|is_unique[users.username]',
                'email'      => 'required|valid_email|is_unique[users.email]',
                'password'   => 'required|min_length[6]',
                'phone'      => 'permit_empty|max_length[20]',
                'college_type' => 'required|in_list[engineering,intermediate,diploma]',
                'current_year' => 'required|integer',
                'current_semester' => 'required|integer',
                'parent_id'  => 'permit_empty|integer',
            ];

            if ($this->validate($rules)) {
                $model = new UserModel();
                $model->save([
                    'first_name'      => $this->request->getPost('first_name'),
                    'last_name'       => $this->request->getPost('last_name'),
                    'username'        => $this->request->getPost('username'),
                    'email'           => $this->request->getPost('email'),
                    'password'        => $this->request->getPost('password'),
                    'phone'           => $this->request->getPost('phone'),
                    'role'            => 'student',
                    'college_type'    => $this->request->getPost('college_type'),
                    'current_year'    => $this->request->getPost('current_year'),
                    'current_semester' => $this->request->getPost('current_semester'),
                    'parent_id'       => $this->request->getPost('parent_id') ?: null,
                    'status'          => 'active',
                ]);

                return redirect()->to('/admin/students')->with('success', 'Student added successfully');
            }

            $data['validation'] = $this->validator;
        }

        return view('admin/students/form', $data);
    }

    public function edit($id)
    {
        $model = new UserModel();
        $student = $model->find($id);
        if (!$student || $student['role'] !== 'student') {
            return redirect()->to('/admin/students')->with('error', 'Student not found');
        }

        $data['student'] = $student;
        $data['title'] = 'Edit Student';
        $data['parents'] = (new UserModel())->where('role', 'parent')->findAll();

        if ($this->request->getMethod() === 'POST') {
            $rules = [
                'first_name' => 'required|min_length[2]|max_length[50]',
                'last_name'  => 'required|min_length[2]|max_length[50]',
                'username'   => "required|is_unique[users.username,id,{$id}]",
                'email'      => "required|valid_email|is_unique[users.email,id,{$id}]",
                'phone'      => 'permit_empty|max_length[20]',
                'college_type' => 'required|in_list[engineering,intermediate,diploma]',
                'current_year' => 'required|integer',
                'current_semester' => 'required|integer',
                'parent_id'  => 'permit_empty|integer',
            ];

            if ($this->validate($rules)) {
                $saveData = [
                    'id'              => $id,
                    'first_name'      => $this->request->getPost('first_name'),
                    'last_name'       => $this->request->getPost('last_name'),
                    'username'        => $this->request->getPost('username'),
                    'email'           => $this->request->getPost('email'),
                    'phone'           => $this->request->getPost('phone'),
                    'college_type'    => $this->request->getPost('college_type'),
                    'current_year'    => $this->request->getPost('current_year'),
                    'current_semester' => $this->request->getPost('current_semester'),
                    'parent_id'       => $this->request->getPost('parent_id') ?: null,
                ];

                if ($this->request->getPost('password')) {
                    $saveData['password'] = $this->request->getPost('password');
                }

                $model->save($saveData);

                return redirect()->to('/admin/students')->with('success', 'Student updated successfully');
            }

            $data['validation'] = $this->validator;
        }

        return view('admin/students/form', $data);
    }

    public function delete($id)
    {
        $model = new UserModel();
        $student = $model->find($id);
        if (!$student || $student['role'] !== 'student') {
            return redirect()->to('/admin/students')->with('error', 'Student not found');
        }

        (new EnrollmentModel())->where('student_id', $id)->delete();
        (new FeePaymentModel())->where('student_id', $id)->delete();
        (new AttendanceModel())->where('student_id', $id)->delete();
        (new MarkModel())->where('student_id', $id)->delete();
        (new GradeModel())->where('student_id', $id)->delete();
        (new TimetableModel())->where('student_id', $id)->delete();

        $model->delete($id);

        return redirect()->to('/admin/students')->with('success', 'Student deleted successfully');
    }

    public function enrollments($studentId)
    {
        $model = new UserModel();
        $student = $model->find($studentId);
        if (!$student || $student['role'] !== 'student') {
            return redirect()->to('/admin/students')->with('error', 'Student not found');
        }

        $enrollmentModel = new EnrollmentModel();
        $enrolled = $enrollmentModel->where('student_id', $studentId)->findAll();
        $enrolledIds = array_column($enrolled, 'class_id');

        $classModel = new ClassModel();
        $classes = $classModel->findAll();

        if ($this->request->getMethod() === 'POST') {
            $classId = $this->request->getPost('class_id');
            $action = $this->request->getPost('action');

            if ($action === 'enroll' && $classId) {
                if (!in_array($classId, $enrolledIds)) {
                    $enrollmentModel->save(['student_id' => $studentId, 'class_id' => $classId]);
                }
            } elseif ($action === 'remove' && $classId) {
                $enrollmentModel->where('student_id', $studentId)->where('class_id', $classId)->delete();
            } elseif ($action === 'enroll_current') {
                $currentClasses = $classModel->where('college_type', $student['college_type'])
                    ->where('year', $student['current_year'])
                    ->where('semester', $student['current_semester'])
                    ->findAll();
                foreach ($currentClasses as $cc) {
                    if (!in_array($cc['id'], $enrolledIds)) {
                        $enrollmentModel->save(['student_id' => $studentId, 'class_id' => $cc['id']]);
                    }
                }
                return redirect()->to("/admin/students/enrollments/{$studentId}")->with('success', 'Enrolled in all current semester subjects');
            }

            return redirect()->to("/admin/students/enrollments/{$studentId}")->with('success', 'Enrollment updated');
        }

        $data = [
            'title'       => 'Manage Enrollments',
            'student'     => $student,
            'classes'     => $classes,
            'enrolledIds' => $enrolledIds,
        ];

        return view('admin/students/enrollments', $data);
    }

    public function lifecycle($id)
    {
        $model = new UserModel();
        $student = $model->find($id);
        if (!$student || $student['role'] !== 'student') {
            return redirect()->to('/admin/students')->with('error', 'Student not found');
        }

        $enrollmentCount = (new EnrollmentModel())->where('student_id', $id)->countAllResults();
        $totalMarks = (new MarkModel())->where('student_id', $id)->selectSum('marks_obtained')->get()->getRow()->marks_obtained ?? 0;
        $examCount = (new MarkModel())->where('student_id', $id)->countAllResults();
        $attendanceTotal = (new AttendanceModel())->where('student_id', $id)->countAllResults();
        $attendancePresent = (new AttendanceModel())->where('student_id', $id)->where('status', 'present')->countAllResults();
        $attendancePct = $attendanceTotal > 0 ? round(($attendancePresent / $attendanceTotal) * 100) : 0;
        $feePayments = (new FeePaymentModel())->where('student_id', $id)->countAllResults();
        $totalPaid = (new FeePaymentModel())->where('student_id', $id)->selectSum('amount_paid')->get()->getRow()->amount_paid ?? 0;

        $grades = (new GradeModel())->where('student_id', $id)->findAll();

        $events = [];
        $events[] = ['date' => $student['created_at'], 'icon' => 'person-plus', 'color' => 'primary', 'title' => 'Account Created', 'desc' => 'Student registered in the system'];
        if ($student['college_type']) {
            $events[] = ['date' => $student['updated_at'], 'icon' => 'book', 'color' => 'info', 'title' => 'Profile Setup', 'desc' => 'Enrolled in ' . ucfirst($student['college_type']) . ' - Year ' . $student['current_year'] . ' Sem ' . $student['current_semester']];
        }
        if ($enrollmentCount > 0) {
            $events[] = ['date' => '', 'icon' => 'journal-arrow-down', 'color' => 'success', 'title' => 'Subject Enrollment', 'desc' => "Enrolled in {$enrollmentCount} subjects"];
        }
        if ($examCount > 0) {
            $events[] = ['date' => '', 'icon' => 'trophy', 'color' => 'warning', 'title' => 'Academic Records', 'desc' => "{$examCount} exam entries with {$totalMarks} total marks"];
        }
        if ($attendanceTotal > 0) {
            $events[] = ['date' => '', 'icon' => 'calendar-check', 'color' => 'info', 'title' => 'Attendance Tracking', 'desc' => "{$attendancePresent} present out of {$attendanceTotal} ({$attendancePct}%)"];
        }
        if ($feePayments > 0) {
            $events[] = ['date' => '', 'icon' => 'cash-coin', 'color' => 'success', 'title' => 'Fee Payments', 'desc' => "{$feePayments} payments totaling ₹" . number_format($totalPaid, 2)];
        }
        if (($student['status'] ?? '') === 'graduated') {
            $events[] = ['date' => $student['updated_at'] ?? '', 'icon' => 'mortarboard-fill', 'color' => 'dark', 'title' => 'Graduated', 'desc' => 'Successfully completed the program'];
        }

        return view('admin/students/lifecycle', [
            'student' => $student,
            'events'  => $events,
            'grades'  => $grades,
            'title'   => 'Student Lifecycle',
        ]);
    }

    public function promoteList()
    {
        $students = (new UserModel())
            ->where('role', 'student')
            ->where('status', 'active')
            ->orderBy('college_type', 'ASC')
            ->orderBy('current_year', 'ASC')
            ->orderBy('current_semester', 'ASC')
            ->findAll();

        $enrollmentModel = new EnrollmentModel();
        $enrCounts = [];
        foreach ($students as $s) {
            $enrCounts[$s['id']] = $enrollmentModel->where('student_id', $s['id'])->countAllResults();
        }

        return view('admin/students/promote', [
            'students'   => $students,
            'enrCounts'  => $enrCounts,
            'title'      => 'Promote Students',
        ]);
    }

    public function promoteDo($id)
    {
        $model = new UserModel();
        $student = $model->find($id);
        if (!$student || $student['role'] !== 'student') {
            return redirect()->to('/admin/students/promote')->with('error', 'Student not found');
        }

        $maxYear = ['engineering' => 4, 'intermediate' => 2, 'diploma' => 3];
        $type = $student['college_type'] ?? 'engineering';
        $maxYr = $maxYear[$type] ?? 4;
        $curYear = max(1, (int)$student['current_year']);
        $curSem = $student['current_semester'] !== null ? (int)$student['current_semester'] : 1;

        $isLastSemOfYear = ($type === 'engineering' || $type === 'diploma') ? ($curSem % 2 === 0) : ($curSem >= $maxYr);
        $isLastYear = $curYear >= $maxYr;

        if ($isLastYear && $isLastSemOfYear) {
            $model->update($id, ['status' => 'graduated']);
            $this->notifyStudent($id, 'Congratulations!', 'You have successfully completed your ' . ucfirst($type) . ' program. Welcome to the alumni community!');
            return redirect()->to('/admin/students/promote')->with('success', 'Student has been marked as Graduated!');
        }

        if ($isLastSemOfYear) {
            $newYear = $curYear + 1;
            $newSem = 1;
        } else {
            $newYear = $curYear;
            $newSem = $curSem + 1;
        }

        $model->update($id, ['current_year' => $newYear, 'current_semester' => $newSem]);
        $this->autoEnroll($id, $student['college_type'], $newYear, $newSem);
        $this->notifyStudent($id, 'Semester Promoted', "You have been promoted to Year {$newYear}, Semester {$newSem}. Welcome!");

        return redirect()->to('/admin/students/promote')->with('success', "Student promoted to Year {$newYear}, Semester {$newSem}");
    }

    public function graduate($id)
    {
        $model = new UserModel();
        $student = $model->find($id);
        if (!$student || $student['role'] !== 'student') {
            return redirect()->to('/admin/students')->with('error', 'Student not found');
        }

        $model->update($id, ['status' => 'graduated']);
        $this->notifyStudent($id, 'Congratulations!', 'You have been marked as graduated. Welcome to the alumni community!');

        return redirect()->to('/admin/students/lifecycle/' . $id)->with('success', 'Student marked as graduated');
    }

    public function reactivate($id)
    {
        $model = new UserModel();
        $student = $model->find($id);
        if (!$student || $student['role'] !== 'student') {
            return redirect()->to('/admin/students')->with('error', 'Student not found');
        }

        $model->update($id, ['status' => 'active']);
        return redirect()->to('/admin/students/lifecycle/' . $id)->with('success', 'Student reactivated');
    }

    public function autoEnrollClass()
    {
        $classModel = new ClassModel();
        $classes = $classModel->findAll();
        $enrollmentModel = new EnrollmentModel();

        $processed = 0;
        if ($this->request->getMethod() === 'POST') {
            $classId = $this->request->getPost('class_id');
            $enrollAll = $this->request->getPost('enroll_all');

            if ($classId) {
                $students = (new UserModel())
                    ->where('role', 'student')
                    ->where('status', 'active')
                    ->findAll();

                foreach ($students as $s) {
                    if ($s['college_type'] && $s['current_year'] && $s['current_semester']) {
                        $matchingClass = $classModel->where('id', $classId)->first();
                        if ($matchingClass &&
                            $matchingClass['college_type'] === $s['college_type'] &&
                            (int)$matchingClass['year'] === (int)$s['current_year'] &&
                            (int)$matchingClass['semester'] === (int)$s['current_semester']) {
                            $exists = $enrollmentModel->where('student_id', $s['id'])->where('class_id', $classId)->first();
                            if (!$exists) {
                                $enrollmentModel->save(['student_id' => $s['id'], 'class_id' => $classId]);
                                $processed++;
                            }
                        }
                    }
                }

                return redirect()->to('/admin/students/auto-enroll')->with('success', "Enrolled {$processed} students in the selected subject");
            }

            if ($enrollAll) {
                $students = (new UserModel())->where('role', 'student')->where('status', 'active')->findAll();
                foreach ($students as $s) {
                    if ($s['college_type'] && $s['current_year'] && $s['current_semester']) {
                        $matchingClasses = $classModel
                            ->where('college_type', $s['college_type'])
                            ->where('year', (int)$s['current_year'])
                            ->where('semester', (int)$s['current_semester'])
                            ->findAll();
                        foreach ($matchingClasses as $mc) {
                            $exists = $enrollmentModel->where('student_id', $s['id'])->where('class_id', $mc['id'])->first();
                            if (!$exists) {
                                $enrollmentModel->save(['student_id' => $s['id'], 'class_id' => $mc['id']]);
                                $processed++;
                            }
                        }
                    }
                }
                return redirect()->to('/admin/students/auto-enroll')->with('success', "Enrolled {$processed} total enrollments across all active students");
            }
        }

        $classEnrCounts = [];
        $activeStudents = (new UserModel())->where('role', 'student')->where('status', 'active')->findAll();
        foreach ($classes as $c) {
            $count = 0;
            foreach ($activeStudents as $s) {
                if ($s['college_type'] === $c['college_type'] &&
                    (int)$s['current_year'] === (int)$c['year'] &&
                    (int)$s['current_semester'] === (int)$c['semester']) {
                    $count++;
                }
            }
            $classEnrCounts[$c['id']] = $count;
        }

        return view('admin/students/auto_enroll', [
            'classes'         => $classes,
            'classEnrCounts'  => $classEnrCounts,
            'title'           => 'Bulk Enrollment',
        ]);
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

    private function notifyStudent($studentId, $title, $message)
    {
        (new NotificationModel())->save([
            'user_id' => $studentId,
            'title'   => $title,
            'message' => $message,
            'type'    => 'system',
        ]);

        $student = (new UserModel())->find($studentId);
        if ($student && $student['parent_id']) {
            (new NotificationModel())->save([
                'user_id' => $student['parent_id'],
                'title'   => $title . ' - ' . $student['first_name'] . ' ' . $student['last_name'],
                'message' => $message,
                'type'    => 'system',
            ]);
        }
    }
}
