<?php

namespace App\Controllers\Parent;

use App\Controllers\BaseController;
use App\Models\UserModel;
use App\Models\EnrollmentModel;
use App\Models\FeeModel;
use App\Models\FeePaymentModel;
use App\Models\MarkModel;
use App\Models\ExamModel;
use App\Models\AttendanceModel;

class Children extends BaseController
{
    public function index(): string
    {
        $parentId = session()->get('user')['id'];
        $data['children'] = (new UserModel())
            ->where('role', 'student')
            ->where('parent_id', $parentId)
            ->findAll();
        $childIds = array_column($data['children'], 'id');

        $data['enrollments'] = [];
        $data['stats'] = [];

        if (!empty($childIds)) {
            $enrollmentModel = new EnrollmentModel();
            $data['enrollments'] = $enrollmentModel
                ->select('enrollments.*, classes.name as class_name, classes.year, classes.semester, classes.college_type, users.first_name, users.last_name')
                ->join('classes', 'classes.id = enrollments.class_id')
                ->join('users', 'users.id = enrollments.student_id')
                ->whereIn('enrollments.student_id', $childIds)
                ->findAll();

            foreach ($data['children'] as $child) {
                $sid = $child['id'];
                $ct = $child['college_type'] ?? 'engineering';
                $y = $child['current_year'];
                $s = $child['current_semester'];

                // Fee balance
                $totalFees = 0;
                $totalPaid = 0;
                $feeRows = (new FeeModel())
                    ->select('fees.*')
                    ->join('enrollments', 'enrollments.class_id = fees.class_id')
                    ->where('enrollments.student_id', $sid)
                    ->findAll();
                foreach ($feeRows as $fr) {
                    $totalFees += $fr['amount'];
                }
                $payments = (new FeePaymentModel())
                    ->where('student_id', $sid)
                    ->findAll();
                foreach ($payments as $p) {
                    $totalPaid += $p['amount_paid'];
                }

                // Marks percentage
                $sumObtained = 0;
                $sumMax = 0;
                $marks = (new MarkModel())
                    ->select('marks.marks_obtained, exams.max_marks')
                    ->join('exams', 'exams.id = marks.exam_id')
                    ->where('marks.student_id', $sid)
                    ->findAll();
                foreach ($marks as $m) {
                    $sumObtained += $m['marks_obtained'];
                    $sumMax += $m['max_marks'];
                }
                $marksPct = $sumMax > 0 ? round(($sumObtained / $sumMax) * 100) : 0;

                // Attendance percentage
                $totalAtt = 0;
                $presentAtt = 0;
                $attRows = (new AttendanceModel())
                    ->where('student_id', $sid)
                    ->findAll();
                foreach ($attRows as $a) {
                    $totalAtt++;
                    if ($a['status'] === 'present') {
                        $presentAtt++;
                    }
                }
                $attPct = $totalAtt > 0 ? round(($presentAtt / $totalAtt) * 100) : 0;

                $data['stats'][$sid] = [
                    'feeBalance'   => max(0, $totalFees - $totalPaid),
                    'marksPct'     => $marksPct,
                    'attPct'       => $attPct,
                ];
            }
        }
        return view('parent/children/index', $data);
    }
}
