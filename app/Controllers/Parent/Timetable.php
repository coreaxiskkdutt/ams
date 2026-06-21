<?php

namespace App\Controllers\Parent;

use App\Controllers\BaseController;
use App\Models\TimetableModel;
use App\Models\UserModel;

class Timetable extends BaseController
{
    public function index(): string
    {
        $parentId = session()->get('user')['id'];
        $children = (new UserModel())
            ->where('role', 'student')
            ->where('parent_id', $parentId)
            ->findAll();
        $childIds = array_column($children, 'id');

        $entries = [];
        if (!empty($childIds)) {
            $entries = (new TimetableModel())
                ->select('timetable.*, classes.name as class_name, classes.code as class_code')
                ->join('classes', 'classes.id = timetable.class_id')
                ->whereIn('timetable.student_id', $childIds)
                ->orderBy('timetable.day_of_week')
                ->orderBy('timetable.start_time')
                ->findAll();
        }

        $childMap = [];
        foreach ($children as $c) {
            $childMap[$c['id']] = $c;
        }

        // Build per-child structure: [student_id => [child, days => [day => [entries]], slots => [times]]]
        $childrenData = [];
        foreach ($entries as $e) {
            $sid = $e['student_id'];
            $dow = $e['day_of_week'];
            if (!isset($childrenData[$sid])) {
                $childrenData[$sid] = [
                    'child' => $childMap[$sid] ?? ['first_name' => '', 'last_name' => ''],
                    'days'  => [],
                ];
            }
            $childrenData[$sid]['days'][$dow][] = $e;
        }

        $data['childrenData'] = $childrenData;
        return view('parent/timetable/index', $data);
    }
}
