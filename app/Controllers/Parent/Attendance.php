<?php

namespace App\Controllers\Parent;

use App\Controllers\BaseController;
use App\Models\AttendanceModel;
use App\Models\UserModel;

class Attendance extends BaseController
{
    public function index(): string
    {
        $parentId = session()->get('user')['id'];
        $children = (new UserModel())->where('role', 'student')->where('parent_id', $parentId)->findAll();
        $childIds = array_column($children, 'id');
        $data['records'] = [];
        if (!empty($childIds)) {
            $data['records'] = (new AttendanceModel())
                ->select('attendance.*, classes.name as class_name, users.first_name, users.last_name, users.college_type')
                ->join('classes', 'classes.id = attendance.class_id')
                ->join('users', 'users.id = attendance.student_id')
                ->whereIn('attendance.student_id', $childIds)
                ->orderBy('attendance.date', 'DESC')
                ->findAll(200);
        }
        return view('parent/attendance/index', $data);
    }
}
