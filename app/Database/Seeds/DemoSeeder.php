<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class DemoSeeder extends Seeder
{
    public function run()
    {
        // Clear existing demo data
        foreach (['notifications', 'documents', 'fee_payments', 'fees', 'marks', 'exams', 'admissions', 'announcements', 'grades', 'attendance', 'timetable', 'enrollments', 'classes'] as $t) {
            $this->db->table($t)->truncate();
        }

        // ─── USERS ───
        $this->db->table('users')->where('id', 1)->update([
            'first_name' => 'Super', 'last_name' => 'Admin', 'username' => 'admin',
            'email' => 'admin@college.edu', 'phone' => '9999999999', 'role' => 'admin',
            'password' => password_hash('password', PASSWORD_DEFAULT),
        ]);

        $parentId = 17;
        $this->db->table('users')->where('id', $parentId)->update([
            'first_name' => 'Priya', 'last_name' => 'Sharma', 'username' => 'parent',
            'email' => 'priya.sharma@example.com', 'phone' => '9876543210',
        ]);

        $children = [
            18 => ['first_name' => 'Aarav', 'last_name' => 'Sharma', 'username' => 'aarav', 'role' => 'student', 'parent_id' => $parentId, 'college_type' => 'engineering', 'current_year' => 4, 'current_semester' => 7],
            19 => ['first_name' => 'Isha',  'last_name' => 'Sharma', 'username' => 'isha',  'role' => 'student', 'parent_id' => $parentId, 'college_type' => 'intermediate', 'current_year' => 1, 'current_semester' => null],
            20 => ['first_name' => 'Rohan', 'last_name' => 'Sharma', 'username' => 'rohan', 'role' => 'student', 'parent_id' => $parentId, 'college_type' => 'diploma', 'current_year' => 1, 'current_semester' => 2],
        ];
        foreach ($children as $id => $data) {
            $this->db->table('users')->where('id', $id)->update($data);
        }

        // ─── CLASSES (subjects) ───
        $classDefs = [
            // Engineering Sem 1
            ['name' => 'Engineering Mathematics I',     'code' => 'BEM101', 'college_type' => 'engineering', 'year' => 1, 'semester' => 1, 'description' => 'Algebra, calculus, matrices'],
            ['name' => 'Engineering Physics',            'code' => 'BEP101', 'college_type' => 'engineering', 'year' => 1, 'semester' => 1, 'description' => 'Mechanics, electromagnetism'],
            ['name' => 'Engineering Chemistry',          'code' => 'BEC101', 'college_type' => 'engineering', 'year' => 1, 'semester' => 1, 'description' => 'Chemical bonding, thermodynamics'],
            ['name' => 'Programming for Problem Solving','code' => 'BEC102', 'college_type' => 'engineering', 'year' => 1, 'semester' => 1, 'description' => 'C programming, algorithms'],
            ['name' => 'Basic Electrical Engineering',   'code' => 'BEE101', 'college_type' => 'engineering', 'year' => 1, 'semester' => 1, 'description' => 'DC/AC circuits, electrical machines'],
            // Engineering Sem 2
            ['name' => 'Engineering Mathematics II',     'code' => 'BEM201', 'college_type' => 'engineering', 'year' => 1, 'semester' => 2, 'description' => 'ODE, PDE, Laplace transforms'],
            ['name' => 'Discrete Mathematics',           'code' => 'BEM202', 'college_type' => 'engineering', 'year' => 1, 'semester' => 2, 'description' => 'Sets, logic, combinatorics, graph theory'],
            ['name' => 'Data Structures',                'code' => 'BEC201', 'college_type' => 'engineering', 'year' => 1, 'semester' => 2, 'description' => 'Arrays, stacks, queues, trees, graphs'],
            ['name' => 'Computer Organization',          'code' => 'BEC202', 'college_type' => 'engineering', 'year' => 1, 'semester' => 2, 'description' => 'CPU architecture, memory hierarchy'],
            ['name' => 'Communication Skills',           'code' => 'BEH201', 'college_type' => 'engineering', 'year' => 1, 'semester' => 2, 'description' => 'Technical writing, presentation skills'],
            // Engineering Sem 3 (current)
            ['name' => 'Engineering Mathematics III',    'code' => 'BEM301', 'college_type' => 'engineering', 'year' => 2, 'semester' => 3, 'description' => 'Fourier series, complex analysis'],
            ['name' => 'Object Oriented Programming',    'code' => 'BEC301', 'college_type' => 'engineering', 'year' => 2, 'semester' => 3, 'description' => 'C++, Java, OOP principles'],
            ['name' => 'Digital Logic Design',           'code' => 'BEC302', 'college_type' => 'engineering', 'year' => 2, 'semester' => 3, 'description' => 'Boolean algebra, logic circuits'],
            ['name' => 'Microprocessors',                'code' => 'BEC303', 'college_type' => 'engineering', 'year' => 2, 'semester' => 3, 'description' => '8085/8086 architecture, assembly programming'],
            ['name' => 'Environmental Science',           'code' => 'BEC304', 'college_type' => 'engineering', 'year' => 2, 'semester' => 3, 'description' => 'Ecology, pollution control, sustainability'],
            // Engineering Sem 4
            ['name' => 'Operating Systems',               'code' => 'BEC401', 'college_type' => 'engineering', 'year' => 2, 'semester' => 4, 'description' => 'Process management, memory, file systems'],
            ['name' => 'Database Management Systems',      'code' => 'BEC402', 'college_type' => 'engineering', 'year' => 2, 'semester' => 4, 'description' => 'SQL, normalization, transactions'],
            ['name' => 'Design & Analysis of Algorithms',  'code' => 'BEC403', 'college_type' => 'engineering', 'year' => 2, 'semester' => 4, 'description' => 'Complexity analysis, DP, graph algorithms'],
            ['name' => 'Software Engineering',             'code' => 'BEC404', 'college_type' => 'engineering', 'year' => 2, 'semester' => 4, 'description' => 'SDLC, Agile, UML, testing'],
            ['name' => 'Computer Networks',                'code' => 'BEC405', 'college_type' => 'engineering', 'year' => 2, 'semester' => 4, 'description' => 'TCP/IP, routing, network security'],
            // Engineering Sem 5
            ['name' => 'Web Technologies',                 'code' => 'BEC501', 'college_type' => 'engineering', 'year' => 3, 'semester' => 5, 'description' => 'HTML5, CSS3, JavaScript, React'],
            ['name' => 'Artificial Intelligence',          'code' => 'BEC502', 'college_type' => 'engineering', 'year' => 3, 'semester' => 5, 'description' => 'Search, logic, planning, NLP basics'],
            ['name' => 'Compiler Design',                  'code' => 'BEC503', 'college_type' => 'engineering', 'year' => 3, 'semester' => 5, 'description' => 'Lexing, parsing, code generation'],
            ['name' => 'Machine Learning',                 'code' => 'BEC504', 'college_type' => 'engineering', 'year' => 3, 'semester' => 5, 'description' => 'Regression, classification, neural networks'],
            ['name' => 'Cryptography & Network Security',  'code' => 'BEC505', 'college_type' => 'engineering', 'year' => 3, 'semester' => 5, 'description' => 'Encryption, hashing, digital signatures'],
            // Engineering Sem 6
            ['name' => 'Cloud Computing',                  'code' => 'BEC601', 'college_type' => 'engineering', 'year' => 3, 'semester' => 6, 'description' => 'IaaS, PaaS, SaaS, AWS, Azure'],
            ['name' => 'Data Science',                     'code' => 'BEC602', 'college_type' => 'engineering', 'year' => 3, 'semester' => 6, 'description' => 'Statistics, data viz, pandas, scikit-learn'],
            ['name' => 'Internet of Things',               'code' => 'BEC603', 'college_type' => 'engineering', 'year' => 3, 'semester' => 6, 'description' => 'Sensors, actuators, IoT protocols, Arduino'],
            ['name' => 'Mobile Application Development',   'code' => 'BEC604', 'college_type' => 'engineering', 'year' => 3, 'semester' => 6, 'description' => 'Android, Kotlin, Flutter basics'],
            ['name' => 'Cyber Security',                   'code' => 'BEC605', 'college_type' => 'engineering', 'year' => 3, 'semester' => 6, 'description' => 'Threat modeling, penetration testing, forensics'],
            // Engineering Sem 7 (current)
            ['name' => 'Deep Learning',                    'code' => 'BEC701', 'college_type' => 'engineering', 'year' => 4, 'semester' => 7, 'description' => 'CNNs, RNNs, GANs, TensorFlow'],
            ['name' => 'Blockchain Technology',            'code' => 'BEC702', 'college_type' => 'engineering', 'year' => 4, 'semester' => 7, 'description' => 'Distributed ledgers, smart contracts, Ethereum'],
            ['name' => 'DevOps Engineering',               'code' => 'BEC703', 'college_type' => 'engineering', 'year' => 4, 'semester' => 7, 'description' => 'CI/CD, Docker, Kubernetes, GitOps'],
            ['name' => 'Major Project Phase I',            'code' => 'BEC704', 'college_type' => 'engineering', 'year' => 4, 'semester' => 7, 'description' => 'Project planning, design, prototype'],
            ['name' => 'Professional Ethics',              'code' => 'BEC705', 'college_type' => 'engineering', 'year' => 4, 'semester' => 7, 'description' => 'Code of conduct, IPR, cyber laws'],
            // Engineering Sem 8
            ['name' => 'Natural Language Processing',      'code' => 'BEC801', 'college_type' => 'engineering', 'year' => 4, 'semester' => 8, 'description' => 'Syntax, semantics, transformers, BERT'],
            ['name' => 'Computer Vision',                  'code' => 'BEC802', 'college_type' => 'engineering', 'year' => 4, 'semester' => 8, 'description' => 'Image processing, object detection, OpenCV'],
            ['name' => 'Major Project Phase II',           'code' => 'BEC803', 'college_type' => 'engineering', 'year' => 4, 'semester' => 8, 'description' => 'Implementation, testing, deployment'],
            ['name' => 'Internship',                       'code' => 'BEC804', 'college_type' => 'engineering', 'year' => 4, 'semester' => 8, 'description' => 'Industrial training and project work'],
            ['name' => 'Technical Seminar',                'code' => 'BEC805', 'college_type' => 'engineering', 'year' => 4, 'semester' => 8, 'description' => 'Research paper review and presentation'],

            // Intermediate Year 1 (current)
            ['name' => 'Mathematics 1A',  'code' => 'IM1A', 'college_type' => 'intermediate', 'year' => 1, 'semester' => null, 'description' => 'Algebra, trigonometry'],
            ['name' => 'Mathematics 1B',  'code' => 'IM1B', 'college_type' => 'intermediate', 'year' => 1, 'semester' => null, 'description' => 'Coordinate geometry, calculus'],
            ['name' => 'Physics',         'code' => 'IPHY', 'college_type' => 'intermediate', 'year' => 1, 'semester' => null, 'description' => 'Mechanics, waves, optics'],
            ['name' => 'Chemistry',       'code' => 'ICHE', 'college_type' => 'intermediate', 'year' => 1, 'semester' => null, 'description' => 'Atomic structure, bonding, equilibrium'],
            ['name' => 'English',         'code' => 'IENG', 'college_type' => 'intermediate', 'year' => 1, 'semester' => null, 'description' => 'Grammar, comprehension, composition'],

            // Diploma Sem 1
            ['name' => 'Engineering Mathematics I',     'code' => 'DSM101', 'college_type' => 'diploma', 'year' => 1, 'semester' => 1, 'description' => 'Algebra, trigonometry, calculus'],
            ['name' => 'Programming in C',              'code' => 'DSC101', 'college_type' => 'diploma', 'year' => 1, 'semester' => 1, 'description' => 'C programming fundamentals'],
            ['name' => 'Digital Electronics',            'code' => 'DSC102', 'college_type' => 'diploma', 'year' => 1, 'semester' => 1, 'description' => 'Logic gates, flip-flops, counters'],
            ['name' => 'Communication Skills',           'code' => 'DSH101', 'college_type' => 'diploma', 'year' => 1, 'semester' => 1, 'description' => 'English, presentation skills'],
            ['name' => 'Engineering Physics',            'code' => 'DSP101', 'college_type' => 'diploma', 'year' => 1, 'semester' => 1, 'description' => 'Mechanics, optics, electricity'],
            // Diploma Sem 2 (current)
            ['name' => 'Data Structures using C',       'code' => 'DSC201', 'college_type' => 'diploma', 'year' => 1, 'semester' => 2, 'description' => 'Arrays, stacks, queues, linked lists'],
            ['name' => 'Object Oriented Programming',   'code' => 'DSC202', 'college_type' => 'diploma', 'year' => 1, 'semester' => 2, 'description' => 'C++ and OOP fundamentals'],
            ['name' => 'Computer Organization',         'code' => 'DSC203', 'college_type' => 'diploma', 'year' => 1, 'semester' => 2, 'description' => 'CPU architecture, memory, I/O'],
            ['name' => 'Engineering Chemistry',         'code' => 'DSC204', 'college_type' => 'diploma', 'year' => 1, 'semester' => 2, 'description' => 'Water treatment, polymers, fuels'],
            ['name' => 'Mathematics II',                'code' => 'DSM201', 'college_type' => 'diploma', 'year' => 1, 'semester' => 2, 'description' => 'Integration, differential equations, matrices'],
        ];

        $this->db->table('classes')->insertBatch($classDefs);

        $classRows = $this->db->table('classes')->select('id, code')->get()->getResultArray();
        $cid = [];
        foreach ($classRows as $r) {
            $cid[$r['code']] = $r['id'];
        }
        $c = fn($code) => $cid[$code];

        // College type group lookup
        $engSem1 = ['BEM101','BEP101','BEC101','BEC102','BEE101'];
        $engSem2 = ['BEM201','BEM202','BEC201','BEC202','BEH201'];
        $engSem3 = ['BEM301','BEC301','BEC302','BEC303','BEC304'];
        $engSem4 = ['BEC401','BEC402','BEC403','BEC404','BEC405'];
        $engSem5 = ['BEC501','BEC502','BEC503','BEC504','BEC505'];
        $engSem6 = ['BEC601','BEC602','BEC603','BEC604','BEC605'];
        $engSem7 = ['BEC701','BEC702','BEC703','BEC704','BEC705'];
        $engSem8 = ['BEC801','BEC802','BEC803','BEC804','BEC805'];
        $intYear1 = ['IM1A','IM1B','IPHY','ICHE','IENG'];
        $dipSem1 = ['DSM101','DSC101','DSC102','DSH101','DSP101'];
        $dipSem2 = ['DSC201','DSC202','DSC203','DSC204','DSM201'];

        // ─── ENROLLMENTS ───
        $enrollments = [];
        foreach (array_merge($engSem1, $engSem2, $engSem3, $engSem4, $engSem5, $engSem6, $engSem7, $engSem8) as $code) {
            $enrollments[] = ['student_id' => 18, 'class_id' => $c($code)];
        }
        foreach ($intYear1 as $code) {
            $enrollments[] = ['student_id' => 19, 'class_id' => $c($code)];
        }
        foreach (array_merge($dipSem1, $dipSem2) as $code) {
            $enrollments[] = ['student_id' => 20, 'class_id' => $c($code)];
        }
        $this->db->table('enrollments')->insertBatch($enrollments);

        // ─── EXAMS ───
        $examPatterns = [
            'engineering' => [
                ['Midterm Exam', 30, 'midterm'],
                ['End Semester Exam', 70, 'endsem'],
            ],
            'intermediate' => [
                ['Midterm Exam', 50, 'midterm'],
                ['Half Yearly Exam', 100, 'halfyearly'],
            ],
            'diploma' => [
                ['Midterm Exam', 30, 'midterm'],
                ['Semester End Exam', 70, 'semesterend'],
            ],
        ];

        $exams = [];
        // Engineering - Sem 1 (Jan-Mar 2025)
        foreach ($engSem1 as $code) {
            foreach ($examPatterns['engineering'] as $ep) {
                $exams[] = ['name' => $ep[0], 'class_id' => $c($code), 'type' => $ep[2], 'max_marks' => $ep[1], 'date' => '2025-03-' . str_pad(mt_rand(10,28), 2, '0', STR_PAD_LEFT)];
            }
        }
        // Engineering - Sem 2 (Jun-Aug 2025)
        foreach ($engSem2 as $code) {
            foreach ($examPatterns['engineering'] as $ep) {
                $exams[] = ['name' => $ep[0], 'class_id' => $c($code), 'type' => $ep[2], 'max_marks' => $ep[1], 'date' => '2025-08-' . str_pad(mt_rand(10,28), 2, '0', STR_PAD_LEFT)];
            }
        }
        // Engineering - Sem 3 (Oct-Nov 2025)
        foreach ($engSem3 as $code) {
            foreach ($examPatterns['engineering'] as $ep) {
                $exams[] = ['name' => $ep[0], 'class_id' => $c($code), 'type' => $ep[2], 'max_marks' => $ep[1], 'date' => '2025-11-' . str_pad(mt_rand(10,28), 2, '0', STR_PAD_LEFT)];
            }
        }
        // Extra assignment for OOP Sem 3
        $exams[] = ['name' => 'Assignment', 'class_id' => $c('BEC301'), 'type' => 'assignment', 'max_marks' => 20, 'date' => '2025-12-15'];

        // Engineering - Sem 4 (Jan-Feb 2026)
        foreach ($engSem4 as $code) {
            foreach ($examPatterns['engineering'] as $ep) {
                $exams[] = ['name' => $ep[0], 'class_id' => $c($code), 'type' => $ep[2], 'max_marks' => $ep[1], 'date' => '2026-02-' . str_pad(mt_rand(10,28), 2, '0', STR_PAD_LEFT)];
            }
        }
        // Engineering - Sem 5 (Mar-Apr 2026)
        foreach ($engSem5 as $code) {
            foreach ($examPatterns['engineering'] as $ep) {
                $exams[] = ['name' => $ep[0], 'class_id' => $c($code), 'type' => $ep[2], 'max_marks' => $ep[1], 'date' => '2026-04-' . str_pad(mt_rand(10,28), 2, '0', STR_PAD_LEFT)];
            }
        }
        // Engineering - Sem 6 (May 2026)
        foreach ($engSem6 as $code) {
            foreach ($examPatterns['engineering'] as $ep) {
                $exams[] = ['name' => $ep[0], 'class_id' => $c($code), 'type' => $ep[2], 'max_marks' => $ep[1], 'date' => '2026-05-' . str_pad(mt_rand(10,28), 2, '0', STR_PAD_LEFT)];
            }
        }
        // Engineering - Sem 7 (current, Jun-Jul 2026)
        foreach ($engSem7 as $code) {
            foreach ($examPatterns['engineering'] as $ep) {
                $exams[] = ['name' => $ep[0], 'class_id' => $c($code), 'type' => $ep[2], 'max_marks' => $ep[1], 'date' => '2026-07-' . str_pad(mt_rand(10,28), 2, '0', STR_PAD_LEFT)];
            }
        }
        // Extra practical/project for Sem 7
        $exams[] = ['name' => 'Project Viva', 'class_id' => $c('BEC704'), 'type' => 'practical', 'max_marks' => 50, 'date' => '2026-07-25'];
        // Engineering - Sem 8 (future, Dec 2026)
        foreach ($engSem8 as $code) {
            foreach ($examPatterns['engineering'] as $ep) {
                $exams[] = ['name' => $ep[0], 'class_id' => $c($code), 'type' => $ep[2], 'max_marks' => $ep[1], 'date' => '2026-12-' . str_pad(mt_rand(10,20), 2, '0', STR_PAD_LEFT)];
            }
        }

        // Intermediate - Year 1
        foreach ($intYear1 as $code) {
            foreach ($examPatterns['intermediate'] as $ep) {
                $exams[] = ['name' => $ep[0], 'class_id' => $c($code), 'type' => $ep[2], 'max_marks' => $ep[1], 'date' => '2026-05-' . str_pad(mt_rand(10,28), 2, '0', STR_PAD_LEFT)];
            }
        }

        // Diploma - Sem 1 (Oct 2025)
        foreach ($dipSem1 as $code) {
            foreach ($examPatterns['diploma'] as $ep) {
                $exams[] = ['name' => $ep[0], 'class_id' => $c($code), 'type' => $ep[2], 'max_marks' => $ep[1], 'date' => '2025-10-' . str_pad(mt_rand(10,28), 2, '0', STR_PAD_LEFT)];
            }
        }
        // Diploma - Sem 2 (current, Apr-Jun 2026)
        foreach ($dipSem2 as $code) {
            foreach ($examPatterns['diploma'] as $ep) {
                $exams[] = ['name' => $ep[0], 'class_id' => $c($code), 'type' => $ep[2], 'max_marks' => $ep[1], 'date' => '2026-04-' . str_pad(mt_rand(10,28), 2, '0', STR_PAD_LEFT)];
            }
        }
        // Extra practicals for Diploma Sem 2
        foreach (['DSC201','DSC202'] as $code) {
            $exams[] = ['name' => 'Practical Exam', 'class_id' => $c($code), 'type' => 'practical', 'max_marks' => 50, 'date' => '2026-06-' . str_pad(mt_rand(10,20), 2, '0', STR_PAD_LEFT)];
        }

        $this->db->table('exams')->insertBatch($exams);

        // Build exam lookup: exam_name + class_id => id
        $examRows = $this->db->table('exams')->select('id, name, class_id')->get()->getResultArray();
        $eid = [];
        foreach ($examRows as $r) {
            $eid[$r['name'] . '_' . $r['class_id']] = $r['id'];
        }
        $ex = fn($name, $classCode) => $eid[$name . '_' . $c($classCode)];

        // ─── MARKS ───
        $marks = [];

        // Helper: add marks for a student across subjects and exams
        $addMarks = function($studentId, $subjectCodes, $examName, $scores, $remarks) use (&$marks, $c, $ex) {
            foreach ($subjectCodes as $i => $code) {
                $marks[] = [
                    'student_id' => $studentId,
                    'exam_id' => $ex($examName, $code),
                    'class_id' => $c($code),
                    'marks_obtained' => $scores[$i],
                    'remarks' => $remarks[$i] ?? 'Satisfactory',
                ];
            }
        };

        // ── AARAV - Sem 1 (Year 1) ──
        $addMarks(18, $engSem1, 'Midterm Exam',       [24, 22, 26, 28, 20],   ['Good','Satisfactory','Excellent','Very good','Average']);
        $addMarks(18, $engSem1, 'End Semester Exam',   [62, 55, 60, 65, 48],   ['Well done','Good','Very good','Excellent','Average']);

        // ── AARAV - Sem 2 (Year 1) ──
        $addMarks(18, $engSem2, 'Midterm Exam',       [26, 23, 21, 25, 27],   ['Excellent','Good','Satisfactory','Good','Very good']);
        $addMarks(18, $engSem2, 'End Semester Exam',   [60, 52, 58, 55, 63],   ['Very good','Good','Well done','Good','Excellent']);

        // ── AARAV - Sem 3 (current) ──
        $addMarks(18, $engSem3, 'Midterm Exam',       [27, 20, 22, 24, 25],   ['Excellent','Needs improvement','Satisfactory','Good','Good']);
        $addMarks(18, $engSem3, 'End Semester Exam',   [62, 50, 55, 56, 58],   ['Very good','Average','Good','Well prepared','Well done']);
        $marks[] = ['student_id' => 18, 'exam_id' => $ex('Assignment', 'BEC301'), 'class_id' => $c('BEC301'), 'marks_obtained' => 18, 'remarks' => 'Neat work'];

        // ── AARAV - Sem 4 (Year 2) ──
        $addMarks(18, $engSem4, 'Midterm Exam',       [25, 25, 23, 24, 22], ['Very good','Excellent','Good','Good','Satisfactory']);
        $addMarks(18, $engSem4, 'End Semester Exam',   [58, 62, 55, 60, 52], ['Good','Very good','Well done','Excellent','Average']);

        // ── AARAV - Sem 5 (Year 3) ──
        $addMarks(18, $engSem5, 'Midterm Exam',       [26, 24, 22, 27, 23], ['Excellent','Good','Satisfactory','Very good','Good']);
        $addMarks(18, $engSem5, 'End Semester Exam',   [60, 58, 52, 63, 55], ['Very good','Good','Average','Excellent','Well done']);

        // ── AARAV - Sem 6 (Year 3) ──
        $addMarks(18, $engSem6, 'Midterm Exam',       [24, 26, 23, 25, 22], ['Good','Excellent','Satisfactory','Very good','Average']);
        $addMarks(18, $engSem6, 'End Semester Exam',   [56, 60, 54, 58, 50], ['Well done','Very good','Good','Good','Satisfactory']);

        // ── AARAV - Sem 7 (current, Year 4) - midterm done, end sem pending ──
        $addMarks(18, $engSem7, 'Midterm Exam',       [28, 26, 25, 24, 27], ['Excellent','Very good','Good','Satisfactory','Very good']);
        $marks[] = ['student_id' => 18, 'exam_id' => $ex('Project Viva', 'BEC704'), 'class_id' => $c('BEC704'), 'marks_obtained' => 42, 'remarks' => 'Good progress'];

        // ── ISHA - Year 1 (current) ──
        $addMarks(19, $intYear1, 'Midterm Exam',     [38, 42, 35, 40, 44],   ['Good','Excellent','Satisfactory','Good','Very good']);
        $addMarks(19, $intYear1, 'Half Yearly Exam', [78, 85, 72, 82, 88],   ['Very good','Outstanding','Good improvement','Excellent','Outstanding']);

        // ── ROHAN - Sem 1 (Year 1) ──
        $addMarks(20, $dipSem1, 'Midterm Exam',       [22, 24, 20, 26, 21],   ['Good','Very good','Average','Excellent','Satisfactory']);
        $addMarks(20, $dipSem1, 'Semester End Exam',   [52, 56, 48, 60, 50],   ['Well done','Good','Satisfactory','Excellent','Good']);

        // ── ROHAN - Sem 2 (current) ──
        $addMarks(20, $dipSem2, 'Midterm Exam',       [24, 20, 26, 22, 18],   ['Good','Average','Very good','Satisfactory','Needs practice']);
        $addMarks(20, $dipSem2, 'Semester End Exam',   [55, 48, 58, 52, 45],   ['Well done','Satisfactory','Very good','Good','Improved']);
        $marks[] = ['student_id' => 20, 'exam_id' => $ex('Practical Exam', 'DSC201'), 'class_id' => $c('DSC201'), 'marks_obtained' => 42, 'remarks' => 'Good coding skills'];
        $marks[] = ['student_id' => 20, 'exam_id' => $ex('Practical Exam', 'DSC202'), 'class_id' => $c('DSC202'), 'marks_obtained' => 38, 'remarks' => 'Needs more practice'];

        $this->db->table('marks')->insertBatch($marks);

        // ─── ATTENDANCE ───
        $attendance = [];
        $statuses = ['present', 'present', 'absent', 'present', 'present'];
        $dates = ['2026-06-16','2026-06-17','2026-06-18','2026-06-19','2026-06-20'];

        // All subject groups for attendance
        $attGroups = [
            18 => $engSem7,   // Aarav - current sem subjects
            19 => $intYear1,  // Isha - current year subjects
            20 => $dipSem2,   // Rohan - current sem subjects
        ];
        foreach ($attGroups as $sid => $subjCodes) {
            foreach ($subjCodes as $i => $code) {
                foreach ($dates as $j => $d) {
                    $attendance[] = ['student_id' => $sid, 'class_id' => $c($code), 'date' => $d, 'status' => $statuses[($i + $j) % 5]];
                }
            }
        }
        $this->db->table('attendance')->insertBatch($attendance);

        // ─── FEES ───
        // Only current semester/year fees with partial payments for demo
        $fees = [];
        // Aarav Sem 7 fees (current - 4th Year)
        foreach ($engSem7 as $code) {
            $subjName = '';
            foreach ($classDefs as $cd) {
                if ($cd['code'] === $code) { $subjName = $cd['name']; break; }
            }
            $fees[] = ['name' => 'Tuition - ' . $subjName, 'class_id' => $c($code), 'type' => 'tuition', 'amount' => 40000, 'due_date' => '2026-06-15'];
        }
        $fees[] = ['name' => 'Project Lab Fee', 'class_id' => $c('BEC704'), 'type' => 'lab', 'amount' => 8000, 'due_date' => '2026-06-15'];
        $fees[] = ['name' => 'Library Fee', 'class_id' => $c('BEC701'), 'type' => 'library', 'amount' => 2500, 'due_date' => '2026-06-15'];

        // Isha Year 1 fees
        $fees[] = ['name' => 'Tuition Fee - Annual', 'class_id' => $c('IM1A'), 'type' => 'tuition', 'amount' => 25000, 'due_date' => '2026-05-01'];
        $fees[] = ['name' => 'Laboratory Fee', 'class_id' => $c('IPHY'), 'type' => 'lab', 'amount' => 3000, 'due_date' => '2026-05-01'];
        $fees[] = ['name' => 'Library Fee', 'class_id' => $c('IENG'), 'type' => 'library', 'amount' => 1500, 'due_date' => '2026-05-01'];
        $fees[] = ['name' => 'Exam Fee', 'class_id' => $c('ICHE'), 'type' => 'exam', 'amount' => 2000, 'due_date' => '2026-05-01'];

        // Rohan Sem 2 fees
        foreach ($dipSem2 as $code) {
            $subjName = '';
            foreach ($classDefs as $cd) {
                if ($cd['code'] === $code) { $subjName = $cd['name']; break; }
            }
            $fees[] = ['name' => 'Tuition - ' . $subjName, 'class_id' => $c($code), 'type' => 'tuition', 'amount' => 12000, 'due_date' => '2026-04-10'];
        }
        $fees[] = ['name' => 'Laboratory Fee', 'class_id' => $c('DSC201'), 'type' => 'lab', 'amount' => 3500, 'due_date' => '2026-04-10'];

        $this->db->table('fees')->insertBatch($fees);

        // Fee payments (partial - some paid, some pending)
        $feeRows = $this->db->table('fees')->select('id, type, class_id')->get()->getResultArray();
        $feeByKey = [];
        foreach ($feeRows as $r) {
            $feeByKey[$r['type'] . '_' . $r['class_id']] = $r['id'];
        }
        $fid = fn($type, $classCode) => $feeByKey[$type . '_' . $c($classCode)];

        $this->db->table('fee_payments')->insertBatch([
            // Aarav - paid 3 of 5 tuition, all library, some lab
            ['fee_id' => $fid('tuition', 'BEC701'), 'student_id' => 18, 'amount_paid' => 40000, 'payment_date' => '2026-06-10', 'payment_method' => 'online', 'transaction_id' => 'TXN' . strtoupper(bin2hex(random_bytes(8)))],
            ['fee_id' => $fid('tuition', 'BEC702'), 'student_id' => 18, 'amount_paid' => 40000, 'payment_date' => '2026-06-10', 'payment_method' => 'online', 'transaction_id' => 'TXN' . strtoupper(bin2hex(random_bytes(8)))],
            ['fee_id' => $fid('tuition', 'BEC703'), 'student_id' => 18, 'amount_paid' => 40000, 'payment_date' => '2026-06-10', 'payment_method' => 'online', 'transaction_id' => 'TXN' . strtoupper(bin2hex(random_bytes(8)))],
            ['fee_id' => $fid('library', 'BEC701'), 'student_id' => 18, 'amount_paid' => 2500,  'payment_date' => '2026-06-10', 'payment_method' => 'online', 'transaction_id' => 'TXN' . strtoupper(bin2hex(random_bytes(8)))],
            ['fee_id' => $fid('lab', 'BEC704'),     'student_id' => 18, 'amount_paid' => 4000,  'payment_date' => '2026-06-10', 'payment_method' => 'online', 'transaction_id' => 'TXN' . strtoupper(bin2hex(random_bytes(8)))],
            // Isha - paid tuition + exam, owes lab + library
            ['fee_id' => $fid('tuition', 'IM1A'), 'student_id' => 19, 'amount_paid' => 25000, 'payment_date' => '2026-05-05', 'payment_method' => 'upi', 'transaction_id' => 'UPI' . strtoupper(bin2hex(random_bytes(8)))],
            ['fee_id' => $fid('exam', 'ICHE'),    'student_id' => 19, 'amount_paid' => 2000,  'payment_date' => '2026-05-05', 'payment_method' => 'upi', 'transaction_id' => 'UPI' . strtoupper(bin2hex(random_bytes(8)))],
            // Rohan - paid 2 of 5 tuition + lab, owes 3 tuition
            ['fee_id' => $fid('tuition', 'DSC201'), 'student_id' => 20, 'amount_paid' => 12000, 'payment_date' => '2026-04-08', 'payment_method' => 'card', 'transaction_id' => 'CARD' . strtoupper(bin2hex(random_bytes(8)))],
            ['fee_id' => $fid('tuition', 'DSC202'), 'student_id' => 20, 'amount_paid' => 12000, 'payment_date' => '2026-04-08', 'payment_method' => 'card', 'transaction_id' => 'CARD' . strtoupper(bin2hex(random_bytes(8)))],
            ['fee_id' => $fid('lab', 'DSC201'),     'student_id' => 20, 'amount_paid' => 3500,  'payment_date' => '2026-04-08', 'payment_method' => 'card', 'transaction_id' => 'CARD' . strtoupper(bin2hex(random_bytes(8)))],
        ]);

        // ─── NOTIFICATIONS ───
        $this->db->table('notifications')->insertBatch([
            ['user_id' => 17, 'title' => 'Fee Due Reminder',       'message' => 'Aarav: Tuition for Major Project Phase I (₹40,000) & Professional Ethics (₹40,000) + Project Lab Fee (₹4,000 balance) pending.', 'type' => 'fee', 'created_at' => '2026-06-18 09:00:00'],
            ['user_id' => 17, 'title' => 'Fee Due Reminder',       'message' => 'Isha: Lab Fee (₹3,000) and Library Fee (₹1,500) are still outstanding.', 'type' => 'fee', 'created_at' => '2026-06-18 09:05:00'],
            ['user_id' => 17, 'title' => 'Fee Due Reminder',       'message' => 'Rohan: Tuition for Comp Org (₹12,000), Eng Chemistry (₹12,000) & Maths II (₹12,000) pending.', 'type' => 'fee', 'created_at' => '2026-06-18 09:10:00'],
            ['user_id' => 17, 'title' => 'End Semester Exams Begin','message' => 'Aarav\'s End Semester exams (Sem 7) start soon. Check timetable.', 'type' => 'exam', 'created_at' => '2026-06-01 10:00:00'],
            ['user_id' => 17, 'title' => 'Half Yearly Exams Begin', 'message' => 'Isha\'s Half Yearly exams start August 20, 2026. Prepare well!', 'type' => 'exam', 'created_at' => '2026-06-01 10:00:00'],
            ['user_id' => 17, 'title' => 'Semester Exams Begin',    'message' => 'Rohan\'s Semester End exams (Sem 2) start June 20, 2026.', 'type' => 'exam', 'created_at' => '2026-06-01 10:00:00'],
            ['user_id' => 17, 'title' => 'Holiday Notice',          'message' => 'College will remain closed on June 26 for Independence Day celebrations.', 'type' => 'announcement', 'created_at' => '2026-06-15 08:00:00'],
            ['user_id' => 17, 'title' => 'Library Books Due',       'message' => 'Please return borrowed books by end of June to avoid fines.', 'type' => 'general', 'created_at' => '2026-06-16 14:00:00'],
            ['user_id' => 17, 'title' => 'New Academic Calendar',   'message' => 'The academic calendar for the next term has been published.', 'type' => 'announcement', 'created_at' => '2026-06-17 11:00:00'],
        ]);

        // ─── ANNOUNCEMENTS ───
        $this->db->table('announcements')->insertBatch([
            ['title' => 'End Semester Exam Schedule',    'content' => 'B.Tech Sem 7 end semester exams from June 2026.', 'created_by' => 17, 'created_at' => '2026-06-01 10:00:00'],
            ['title' => 'Intermediate Half Yearly Schedule', 'content' => 'Half yearly exams for Intermediate students start August 20, 2026.', 'created_by' => 17, 'created_at' => '2026-06-01 10:00:00'],
            ['title' => 'Diploma Semester End Exams',    'content' => 'Diploma Sem 2 end exams from June 20-28, 2026.', 'created_by' => 17, 'created_at' => '2026-06-01 10:00:00'],
            ['title' => 'Summer Break Notice',           'content' => 'College closed from July 1-15 for summer break.', 'created_by' => 17, 'created_at' => '2026-06-10 09:00:00'],
        ]);

        // ─── GRADES (summary from previous sems) ───
        $this->db->table('grades')->insertBatch([
            ['student_id' => 18, 'class_id' => $c('BEM101'), 'grade' => 'B+', 'remarks' => 'Good - Sem 1'],
            ['student_id' => 18, 'class_id' => $c('BEC102'), 'grade' => 'A',  'remarks' => 'Excellent - Sem 1'],
            ['student_id' => 18, 'class_id' => $c('BEC201'), 'grade' => 'B+', 'remarks' => 'Good - Sem 2'],
            ['student_id' => 18, 'class_id' => $c('BEC401'), 'grade' => 'A-', 'remarks' => 'Very good - Sem 4'],
            ['student_id' => 18, 'class_id' => $c('BEC403'), 'grade' => 'B+', 'remarks' => 'Good - Sem 4'],
            ['student_id' => 18, 'class_id' => $c('BEC502'), 'grade' => 'A',  'remarks' => 'Excellent - Sem 5'],
            ['student_id' => 18, 'class_id' => $c('BEC601'), 'grade' => 'B+', 'remarks' => 'Good - Sem 6'],
            ['student_id' => 19, 'class_id' => $c('IM1A'),   'grade' => 'B',  'remarks' => 'Midterm performance'],
            ['student_id' => 19, 'class_id' => $c('IENG'),   'grade' => 'A',  'remarks' => 'Excellent English'],
            ['student_id' => 20, 'class_id' => $c('DSC101'), 'grade' => 'B+', 'remarks' => 'Good - Sem 1'],
            ['student_id' => 20, 'class_id' => $c('DSM201'), 'grade' => 'C',  'remarks' => 'Needs improvement'],
        ]);

        // ─── TIMETABLE ───
        $timetable = [];

        // Aarav - Engineering Sem 7 (current - 4th Year)
        $engTT = [
            [1, '09:00', '09:55', 'BEC701', 'AI Lab',  'Dr. Anil Sharma'],
            [1, '10:00', '10:55', 'BEC702', 'Rm 401',  'Prof. Sunita Verma'],
            [1, '11:00', '11:55', 'BEC703', 'Rm 402',  'Dr. Rajesh Patel'],
            [1, '13:00', '13:55', 'BEC704', 'Project Lab', 'Dr. Amit Gupta'],
            [1, '14:00', '14:55', 'BEC705', 'Rm 403',  'Dr. Priya Singh'],
            [2, '09:00', '09:55', 'BEC703', 'Rm 402',  'Dr. Rajesh Patel'],
            [2, '10:00', '10:55', 'BEC701', 'AI Lab',  'Dr. Anil Sharma'],
            [2, '11:00', '11:55', 'BEC702', 'Rm 401',  'Prof. Sunita Verma'],
            [2, '13:00', '13:55', 'BEC704', 'Project Lab', 'Dr. Amit Gupta'],
            [2, '14:00', '14:55', 'BEC705', 'Rm 403',  'Dr. Priya Singh'],
            [3, '09:00', '09:55', 'BEC702', 'Rm 401',  'Prof. Sunita Verma'],
            [3, '10:00', '10:55', 'BEC703', 'Rm 402',  'Dr. Rajesh Patel'],
            [3, '11:00', '11:55', 'BEC701', 'AI Lab',  'Dr. Anil Sharma'],
            [3, '13:00', '13:55', 'BEC705', 'Rm 403',  'Dr. Priya Singh'],
            [4, '09:00', '09:55', 'BEC701', 'AI Lab',  'Dr. Anil Sharma'],
            [4, '10:00', '10:55', 'BEC702', 'Rm 401',  'Prof. Sunita Verma'],
            [4, '11:00', '11:55', 'BEC703', 'Rm 402',  'Dr. Rajesh Patel'],
            [4, '13:00', '13:55', 'BEC704', 'Project Lab', 'Dr. Amit Gupta'],
            [4, '14:00', '14:55', 'BEC705', 'Rm 403',  'Dr. Priya Singh'],
            [5, '09:00', '09:55', 'BEC704', 'Project Lab', 'Dr. Amit Gupta'],
            [5, '10:00', '10:55', 'BEC701', 'AI Lab',  'Dr. Anil Sharma'],
            [5, '11:00', '11:55', 'BEC702', 'Rm 401',  'Prof. Sunita Verma'],
            [5, '13:00', '13:55', 'BEC703', 'Rm 402',  'Dr. Rajesh Patel'],
            [5, '14:00', '14:55', 'BEC705', 'Rm 403',  'Dr. Priya Singh'],
        ];
        foreach ($engTT as $e) {
            $timetable[] = ['student_id' => 18, 'class_id' => $c($e[3]), 'day_of_week' => $e[0], 'start_time' => $e[1], 'end_time' => $e[2], 'room' => $e[4], 'faculty' => $e[5]];
        }

        // Isha - Intermediate Year 1
        $intTT = [
            [1, '09:00', '09:55', 'IM1A',  'Rm 101', 'Mr. K. Rao'],
            [1, '10:00', '10:55', 'IPHY',  'Lab 2',  'Ms. L. Reddy'],
            [1, '11:00', '11:55', 'ICHE',  'Rm 102', 'Dr. S. Kumar'],
            [1, '13:00', '13:55', 'IENG',  'Rm 103', 'Ms. P. Devi'],
            [2, '09:00', '09:55', 'IM1B',  'Rm 101', 'Mr. K. Rao'],
            [2, '10:00', '10:55', 'ICHE',  'Rm 102', 'Dr. S. Kumar'],
            [2, '11:00', '11:55', 'IM1A',  'Rm 101', 'Mr. K. Rao'],
            [2, '13:00', '13:55', 'IPHY',  'Lab 2',  'Ms. L. Reddy'],
            [3, '09:00', '09:55', 'IENG',  'Rm 103', 'Ms. P. Devi'],
            [3, '10:00', '10:55', 'IM1B',  'Rm 101', 'Mr. K. Rao'],
            [3, '11:00', '11:55', 'IPHY',  'Lab 2',  'Ms. L. Reddy'],
            [3, '13:00', '13:55', 'ICHE',  'Rm 102', 'Dr. S. Kumar'],
            [4, '09:00', '09:55', 'IPHY',  'Lab 2',  'Ms. L. Reddy'],
            [4, '10:00', '10:55', 'IM1A',  'Rm 101', 'Mr. K. Rao'],
            [4, '11:00', '11:55', 'IENG',  'Rm 103', 'Ms. P. Devi'],
            [4, '13:00', '13:55', 'IM1B',  'Rm 101', 'Mr. K. Rao'],
            [5, '09:00', '09:55', 'ICHE',  'Rm 102', 'Dr. S. Kumar'],
            [5, '10:00', '10:55', 'IENG',  'Rm 103', 'Ms. P. Devi'],
            [5, '11:00', '11:55', 'IM1B',  'Rm 101', 'Mr. K. Rao'],
            [5, '13:00', '13:55', 'IM1A',  'Rm 101', 'Mr. K. Rao'],
        ];
        foreach ($intTT as $e) {
            $timetable[] = ['student_id' => 19, 'class_id' => $c($e[3]), 'day_of_week' => $e[0], 'start_time' => $e[1], 'end_time' => $e[2], 'room' => $e[4], 'faculty' => $e[5]];
        }

        // Rohan - Diploma Sem 2
        $dipTT = [
            [1, '09:00', '09:55', 'DSC201', 'Lab 3',  'Mr. R. Reddy'],
            [1, '10:00', '10:55', 'DSC202', 'Rm 204', 'Ms. N. Patel'],
            [1, '11:00', '11:55', 'DSC203', 'Rm 205', 'Dr. V. Rao'],
            [1, '13:00', '13:55', 'DSM201', 'Rm 206', 'Mr. K. Naidu'],
            [2, '09:00', '09:55', 'DSC204', 'Lab 4',  'Dr. M. Devi'],
            [2, '10:00', '10:55', 'DSC201', 'Lab 3',  'Mr. R. Reddy'],
            [2, '11:00', '11:55', 'DSC202', 'Rm 204', 'Ms. N. Patel'],
            [2, '13:00', '13:55', 'DSC203', 'Rm 205', 'Dr. V. Rao'],
            [3, '09:00', '09:55', 'DSM201', 'Rm 206', 'Mr. K. Naidu'],
            [3, '10:00', '10:55', 'DSC204', 'Lab 4',  'Dr. M. Devi'],
            [3, '11:00', '11:55', 'DSC201', 'Lab 3',  'Mr. R. Reddy'],
            [3, '13:00', '13:55', 'DSC202', 'Rm 204', 'Ms. N. Patel'],
            [4, '09:00', '09:55', 'DSC202', 'Rm 204', 'Ms. N. Patel'],
            [4, '10:00', '10:55', 'DSM201', 'Rm 206', 'Mr. K. Naidu'],
            [4, '11:00', '11:55', 'DSC204', 'Lab 4',  'Dr. M. Devi'],
            [4, '13:00', '13:55', 'DSC201', 'Lab 3',  'Mr. R. Reddy'],
            [5, '09:00', '09:55', 'DSC203', 'Rm 205', 'Dr. V. Rao'],
            [5, '10:00', '10:55', 'DSM201', 'Rm 206', 'Mr. K. Naidu'],
            [5, '11:00', '11:55', 'DSC204', 'Lab 4',  'Dr. M. Devi'],
            [5, '13:00', '13:55', 'DSC202', 'Lab 5',  'Ms. N. Patel'],
        ];
        foreach ($dipTT as $e) {
            $timetable[] = ['student_id' => 20, 'class_id' => $c($e[3]), 'day_of_week' => $e[0], 'start_time' => $e[1], 'end_time' => $e[2], 'room' => $e[4], 'faculty' => $e[5]];
        }

        $this->db->table('timetable')->insertBatch($timetable);

        echo "DemoSeeder: All years marks seeded for Aarav (Eng Sem 1-8, Yr 4 Sem 7 current), Isha (Inter Yr 1), Rohan (Dip Sem 1-2)\n";
    }
}
