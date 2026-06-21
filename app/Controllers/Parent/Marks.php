<?php

namespace App\Controllers\Parent;

use App\Controllers\BaseController;
use App\Models\MarkModel;
use App\Models\UserModel;

class Marks extends BaseController
{
    public function index(): string
    {
        $parentId = session()->get('user')['id'];
        $children = (new UserModel())->where('role', 'student')->where('parent_id', $parentId)->findAll();
        $childIds = array_column($children, 'id');

        $allMarks = [];
        if (!empty($childIds)) {
            $allMarks = (new MarkModel())
                ->select('marks.*, exams.name as exam_name, exams.max_marks, exams.type as exam_type, classes.name as class_name, classes.year as class_year, classes.semester as class_semester, users.first_name, users.last_name')
                ->join('exams', 'exams.id = marks.exam_id', 'left')
                ->join('classes', 'classes.id = marks.class_id')
                ->join('users', 'users.id = marks.student_id')
                ->whereIn('marks.student_id', $childIds)
                ->orderBy('marks.student_id')
                ->orderBy('classes.year')
                ->orderBy('classes.semester')
                ->orderBy('classes.name')
                ->findAll(500);
        }

        // Build per-child organized data
        $childrenData = [];
        $childMap = [];
        foreach ($children as $c) {
            $childMap[$c['id']] = $c;
        }

        foreach ($allMarks as $m) {
            $sid = $m['student_id'];
            if (!isset($childrenData[$sid])) {
                $childrenData[$sid] = [
                    'child'       => $childMap[$sid] ?? ['first_name' => $m['first_name'], 'last_name' => $m['last_name']],
                    'subjects'    => [],
                    'totalObtained' => 0,
                    'totalMax'    => 0,
                ];
            }
            $subject = $m['class_name'];
            if (!isset($childrenData[$sid]['subjects'][$subject])) {
                $childrenData[$sid]['subjects'][$subject] = [
                    'class_name' => $subject,
                    'exams'      => [],
                ];
            }
            $childrenData[$sid]['subjects'][$subject]['exams'][] = $m;
            $childrenData[$sid]['totalObtained'] += $m['marks_obtained'];
            $childrenData[$sid]['totalMax'] += ($m['max_marks'] ?: 100);
        }

        $data['childrenData'] = $childrenData;
        return view('parent/marks/index', $data);
    }
}
