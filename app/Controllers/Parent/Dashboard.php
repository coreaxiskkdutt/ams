<?php

namespace App\Controllers\Parent;

use App\Controllers\BaseController;
use App\Models\UserModel;
use App\Models\EnrollmentModel;
use App\Models\AttendanceModel;
use App\Models\MarkModel;
use App\Models\FeePaymentModel;
use App\Models\NotificationModel;
use App\Models\FeeModel;

class Dashboard extends BaseController
{
    public function index(): string
    {
        $parentId = session()->get('user')['id'];
        $children = (new UserModel())
            ->where('role', 'student')
            ->where('parent_id', $parentId)
            ->findAll();
        $childIds = array_column($children, 'id');

        $data['children'] = $children;
        $data['childrenCount'] = count($children);

        // Enrollments
        $data['enrollments'] = [];
        $data['enrollmentCount'] = 0;
        if (!empty($childIds)) {
            $data['enrollments'] = (new EnrollmentModel())
                ->select('enrollments.*, classes.name as class_name, users.first_name, users.last_name')
                ->join('classes', 'classes.id = enrollments.class_id')
                ->join('users', 'users.id = enrollments.student_id')
                ->whereIn('enrollments.student_id', $childIds)
                ->findAll();
            $data['enrollmentCount'] = count($data['enrollments']);
        }

        // Attendance stats
        $data['attendancePct'] = 0;
        if (!empty($childIds)) {
            $total = (new AttendanceModel())
                ->whereIn('student_id', $childIds)
                ->where('date >=', date('Y-m-d', strtotime('-30 days')))
                ->countAllResults();
            $present = (new AttendanceModel())
                ->whereIn('student_id', $childIds)
                ->where('date >=', date('Y-m-d', strtotime('-30 days')))
                ->where('status', 'present')
                ->countAllResults();
            $data['attendancePct'] = $total > 0 ? round(($present / $total) * 100) : 0;
        }

        // Recent marks
        $data['recentMarks'] = [];
        if (!empty($childIds)) {
            $data['recentMarks'] = (new MarkModel())
                ->select('marks.*, exams.name as exam_name, classes.name as class_name, users.first_name, users.last_name, users.college_type')
                ->join('exams', 'exams.id = marks.exam_id', 'left')
                ->join('classes', 'classes.id = marks.class_id')
                ->join('users', 'users.id = marks.student_id')
                ->whereIn('marks.student_id', $childIds)
                ->orderBy('marks.created_at', 'DESC')
                ->findAll(5);
        }
        $data['marksCount'] = count($data['recentMarks']);

        // Recent payments
        $data['recentPayments'] = [];
        if (!empty($childIds)) {
            $data['recentPayments'] = (new FeePaymentModel())
                ->select('fee_payments.*, fees.name as fee_name, users.first_name, users.last_name, users.college_type')
                ->join('fees', 'fees.id = fee_payments.fee_id')
                ->join('users', 'users.id = fee_payments.student_id')
                ->whereIn('fee_payments.student_id', $childIds)
                ->orderBy('fee_payments.payment_date', 'DESC')
                ->findAll(5);
        }

        // Unread notifications for children
        $data['unreadNotifications'] = 0;
        if (!empty($childIds)) {
            $data['unreadNotifications'] = (new NotificationModel())
                ->whereIn('user_id', $childIds)
                ->where('is_read', 0)
                ->countAllResults();
        }

        return view('parent/dashboard', $data);
    }
}
