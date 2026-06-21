<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class SetupSeeder extends Seeder
{
    public function run()
    {
        // 1. Seed roles
        $roles = [
            ['name' => 'Super Admin', 'slug' => 'super_admin', 'description' => 'Full CRUD across all datasets', 'hierarchy_level' => 1, 'category' => 'governance'],
            ['name' => 'Principal', 'slug' => 'principal', 'description' => 'Read/Update summary datasets, approvals', 'hierarchy_level' => 2, 'category' => 'governance'],
            ['name' => 'Vice Principal', 'slug' => 'vice_principal', 'description' => 'Discipline logs, daily operations', 'hierarchy_level' => 3, 'category' => 'governance'],
            ['name' => 'Head of Department', 'slug' => 'hod', 'description' => 'CRUD departmental datasets', 'hierarchy_level' => 4, 'category' => 'academic'],
            ['name' => 'Faculty', 'slug' => 'faculty', 'description' => 'CRUD class-level datasets', 'hierarchy_level' => 5, 'category' => 'academic'],
            ['name' => 'Admin Staff', 'slug' => 'admin_staff', 'description' => 'Admissions, fees, certificates CRUD', 'hierarchy_level' => 6, 'category' => 'administrative'],
            ['name' => 'Exam Controller', 'slug' => 'exam_controller', 'description' => 'Exam schedules, seating, results', 'hierarchy_level' => 6, 'category' => 'administrative'],
            ['name' => 'Finance Officer', 'slug' => 'finance_officer', 'description' => 'Payroll, scholarships, audits', 'hierarchy_level' => 6, 'category' => 'administrative'],
            ['name' => 'Placement Officer', 'slug' => 'placement_officer', 'description' => 'Placement datasets CRUD', 'hierarchy_level' => 7, 'category' => 'specialized'],
            ['name' => 'Hostel Warden', 'slug' => 'hostel_warden', 'description' => 'Hostel datasets CRUD', 'hierarchy_level' => 7, 'category' => 'specialized'],
            ['name' => 'IT Administrator', 'slug' => 'it_admin', 'description' => 'Technical datasets, system maintenance', 'hierarchy_level' => 7, 'category' => 'specialized'],
            ['name' => 'Librarian', 'slug' => 'librarian', 'description' => 'Library datasets CRUD', 'hierarchy_level' => 7, 'category' => 'specialized'],
            ['name' => 'Counselor', 'slug' => 'counselor', 'description' => 'Counseling datasets (restricted/encrypted)', 'hierarchy_level' => 7, 'category' => 'specialized'],
            ['name' => 'Alumni Coordinator', 'slug' => 'alumni_coordinator', 'description' => 'Alumni datasets CRUD', 'hierarchy_level' => 7, 'category' => 'specialized'],
            ['name' => 'Research Coordinator', 'slug' => 'research_coordinator', 'description' => 'Research datasets CRUD', 'hierarchy_level' => 7, 'category' => 'specialized'],
            ['name' => 'Student', 'slug' => 'student', 'description' => 'Read-only self-service + assignment uploads', 'hierarchy_level' => 10, 'category' => 'end_user'],
            ['name' => 'Parent', 'slug' => 'parent', 'description' => 'Read-only access to child datasets', 'hierarchy_level' => 10, 'category' => 'end_user'],
        ];
        $this->db->table('roles')->insertBatch($roles);

        // 2. Seed datasets
        $datasets = [
            ['name' => 'User Accounts', 'slug' => 'users', 'description' => 'User accounts and profiles', 'category' => 'administrative', 'is_sensitive' => 0],
            ['name' => 'Roles & Permissions', 'slug' => 'roles', 'description' => 'Role definitions and CRUD permissions', 'category' => 'administrative', 'is_sensitive' => 0],
            ['name' => 'Student Records', 'slug' => 'students', 'description' => 'Student personal and academic records', 'category' => 'academic', 'is_sensitive' => 0],
            ['name' => 'Staff Records', 'slug' => 'staff', 'description' => 'Staff personal and employment records', 'category' => 'administrative', 'is_sensitive' => 0],
            ['name' => 'Admissions', 'slug' => 'admissions', 'description' => 'Admission applications and approvals', 'category' => 'administrative', 'is_sensitive' => 0],
            ['name' => 'Courses', 'slug' => 'courses', 'description' => 'Course/class definitions', 'category' => 'academic', 'is_sensitive' => 0],
            ['name' => 'Enrollments', 'slug' => 'enrollments', 'description' => 'Student course enrollments', 'category' => 'academic', 'is_sensitive' => 0],
            ['name' => 'Attendance', 'slug' => 'attendance', 'description' => 'Daily attendance records', 'category' => 'academic', 'is_sensitive' => 0],
            ['name' => 'Exams', 'slug' => 'exams', 'description' => 'Exam schedules and definitions', 'category' => 'examination', 'is_sensitive' => 0],
            ['name' => 'Marks & Grades', 'slug' => 'marks', 'description' => 'Student marks, grades, and assessments', 'category' => 'examination', 'is_sensitive' => 0],
            ['name' => 'Fees', 'slug' => 'fees', 'description' => 'Fee structures', 'category' => 'finance', 'is_sensitive' => 0],
            ['name' => 'Fee Payments', 'slug' => 'fee_payments', 'description' => 'Payment transactions and receipts', 'category' => 'finance', 'is_sensitive' => 0],
            ['name' => 'Payroll', 'slug' => 'payroll', 'description' => 'Staff salary and payroll data', 'category' => 'finance', 'is_sensitive' => 1],
            ['name' => 'Scholarships', 'slug' => 'scholarships', 'description' => 'Scholarship awards and disbursements', 'category' => 'finance', 'is_sensitive' => 0],
            ['name' => 'Hostel', 'slug' => 'hostel', 'description' => 'Room allocations, mess, hostel discipline', 'category' => 'hostel', 'is_sensitive' => 0],
            ['name' => 'Library', 'slug' => 'library', 'description' => 'Book inventory, issue/return, digital resources', 'category' => 'library', 'is_sensitive' => 0],
            ['name' => 'Placements', 'slug' => 'placements', 'description' => 'Company contacts, student resumes, stats', 'category' => 'placement', 'is_sensitive' => 0],
            ['name' => 'Research', 'slug' => 'research', 'description' => 'Projects, grants, publications', 'category' => 'research', 'is_sensitive' => 0],
            ['name' => 'Alumni', 'slug' => 'alumni', 'description' => 'Alumni database, contributions, events', 'category' => 'alumni', 'is_sensitive' => 0],
            ['name' => 'Counseling', 'slug' => 'counseling', 'description' => 'Mentorship logs, psychological records', 'category' => 'administrative', 'is_sensitive' => 1],
            ['name' => 'Certificates', 'slug' => 'certificates', 'description' => 'Student certificates and verifications', 'category' => 'administrative', 'is_sensitive' => 0],
            ['name' => 'Discipline', 'slug' => 'discipline', 'description' => 'Student conduct and discipline records', 'category' => 'administrative', 'is_sensitive' => 1],
            ['name' => 'Notifications', 'slug' => 'notifications', 'description' => 'System notifications and announcements', 'category' => 'administrative', 'is_sensitive' => 0],
            ['name' => 'Documents', 'slug' => 'documents', 'description' => 'Uploaded documents and files', 'category' => 'administrative', 'is_sensitive' => 0],
            ['name' => 'Reports', 'slug' => 'reports', 'description' => 'Generated reports and analytics', 'category' => 'administrative', 'is_sensitive' => 0],
            ['name' => 'System Config', 'slug' => 'system_config', 'description' => 'System configuration and settings', 'category' => 'technical', 'is_sensitive' => 0],
            ['name' => 'Audit Logs', 'slug' => 'audit_logs', 'description' => 'Audit trail of all dataset changes', 'category' => 'technical', 'is_sensitive' => 1],
        ];
        $this->db->table('datasets')->insertBatch($datasets);

        // 3. Build permission map: role_slug => [dataset_slug => [create, read, update, delete]]
        $perms = [
            'super_admin' => [],
            'principal' => [],
            'vice_principal' => ['discipline' => [0,1,1,0], 'attendance' => [0,1,1,0], 'students' => [0,1,1,0], 'reports' => [0,1,0,0]],
            'hod' => ['courses' => [1,1,1,1], 'students' => [0,1,1,0], 'staff' => [0,1,1,0], 'marks' => [0,1,1,0], 'exams' => [0,1,1,0], 'attendance' => [0,1,1,0], 'enrollments' => [1,1,1,0], 'reports' => [0,1,0,0]],
            'faculty' => ['attendance' => [1,1,1,0], 'marks' => [1,1,1,0], 'exams' => [0,1,0,0], 'students' => [0,1,0,0], 'courses' => [0,1,0,0]],
            'admin_staff' => ['admissions' => [1,1,1,1], 'certificates' => [1,1,1,1], 'students' => [0,1,1,0], 'fees' => [0,1,1,0], 'fee_payments' => [1,1,1,1], 'hostel' => [1,1,1,1], 'documents' => [1,1,1,1], 'notifications' => [1,1,1,1]],
            'exam_controller' => ['exams' => [1,1,1,1], 'marks' => [0,1,1,0], 'courses' => [0,1,0,0], 'students' => [0,1,0,0], 'reports' => [0,1,0,0]],
            'finance_officer' => ['payroll' => [1,1,1,1], 'scholarships' => [1,1,1,1], 'fees' => [0,1,1,0], 'fee_payments' => [0,1,1,0], 'reports' => [0,1,0,0]],
            'placement_officer' => ['placements' => [1,1,1,1], 'students' => [0,1,0,0], 'documents' => [0,1,0,0]],
            'hostel_warden' => ['hostel' => [1,1,1,1], 'discipline' => [1,1,1,1], 'students' => [0,1,0,0], 'fees' => [0,1,0,0]],
            'it_admin' => ['audit_logs' => [0,1,0,0], 'system_config' => [1,1,1,1], 'users' => [0,1,1,0], 'roles' => [0,1,0,0]],
            'librarian' => ['library' => [1,1,1,1], 'students' => [0,1,0,0]],
            'counselor' => ['counseling' => [1,1,1,1], 'students' => [0,1,0,0]],
            'alumni_coordinator' => ['alumni' => [1,1,1,1]],
            'research_coordinator' => ['research' => [1,1,1,1]],
            'student' => ['attendance' => [0,1,0,0], 'marks' => [0,1,0,0], 'fees' => [0,1,0,0], 'fee_payments' => [0,1,0,0], 'exams' => [0,1,0,0], 'notifications' => [0,1,0,0], 'documents' => [1,1,0,0], 'library' => [0,1,0,0]],
            'parent' => ['attendance' => [0,1,0,0], 'marks' => [0,1,0,0], 'fees' => [0,1,0,0], 'fee_payments' => [0,1,0,0], 'students' => [0,1,0,0], 'notifications' => [0,1,0,0]],
        ];

        // For super_admin, grant everything
        $datasetSlugs = array_column($datasets, 'slug');
        $perms['super_admin'] = [];
        foreach ($datasetSlugs as $ds) {
            $perms['super_admin'][$ds] = [1, 1, 1, 1];
        }
        // Principal gets read/update on everything
        foreach ($datasetSlugs as $ds) {
            $perms['principal'][$ds] = [0, 1, 1, 0];
        }

        // Get role IDs and dataset IDs
        $roleRows = $this->db->table('roles')->get()->getResultArray();
        $datasetRows = $this->db->table('datasets')->get()->getResultArray();
        $roleMap = [];
        foreach ($roleRows as $r) $roleMap[$r['slug']] = $r['id'];
        $datasetMap = [];
        foreach ($datasetRows as $d) $datasetMap[$d['slug']] = $d['id'];

        $permInserts = [];
        foreach ($perms as $roleSlug => $dsPerms) {
            $roleId = $roleMap[$roleSlug] ?? null;
            if (!$roleId) continue;
            foreach ($dsPerms as $dsSlug => $crud) {
                $datasetId = $datasetMap[$dsSlug] ?? null;
                if (!$datasetId) continue;
                $permInserts[] = [
                    'role_id' => $roleId,
                    'dataset_id' => $datasetId,
                    'can_create' => $crud[0],
                    'can_read' => $crud[1],
                    'can_update' => $crud[2],
                    'can_delete' => $crud[3],
                ];
            }
        }
        if (!empty($permInserts)) {
            $this->db->table('role_dataset_permissions')->insertBatch($permInserts);
        }

        // 4. Seed users with role_id
        $this->db->table('users')->insertBatch([
            ['username' => 'admin', 'email' => 'admin@college.edu', 'password' => password_hash('password', PASSWORD_DEFAULT), 'role_id' => $roleMap['super_admin'], 'role' => 'super_admin', 'first_name' => 'System', 'last_name' => 'Admin', 'phone' => '1000000000', 'status' => 'active'],
            ['username' => 'principal', 'email' => 'principal@college.edu', 'password' => password_hash('password', PASSWORD_DEFAULT), 'role_id' => $roleMap['principal'], 'role' => 'principal', 'first_name' => 'David', 'last_name' => 'Principal', 'phone' => '1000000001', 'status' => 'active'],
            ['username' => 'vp', 'email' => 'vp@college.edu', 'password' => password_hash('password', PASSWORD_DEFAULT), 'role_id' => $roleMap['vice_principal'], 'role' => 'vice_principal', 'first_name' => 'Eve', 'last_name' => 'VicePrincipal', 'phone' => '1000000002', 'status' => 'active'],
            ['username' => 'hod', 'email' => 'hod@college.edu', 'password' => password_hash('password', PASSWORD_DEFAULT), 'role_id' => $roleMap['hod'], 'role' => 'hod', 'first_name' => 'Frank', 'last_name' => 'DepartmentHead', 'phone' => '1000000003', 'status' => 'active'],
            ['username' => 'faculty', 'email' => 'faculty@college.edu', 'password' => password_hash('password', PASSWORD_DEFAULT), 'role_id' => $roleMap['faculty'], 'role' => 'faculty', 'first_name' => 'Grace', 'last_name' => 'Faculty', 'phone' => '1000000004', 'status' => 'active'],
            ['username' => 'adminstaff', 'email' => 'adminstaff@college.edu', 'password' => password_hash('password', PASSWORD_DEFAULT), 'role_id' => $roleMap['admin_staff'], 'role' => 'admin_staff', 'first_name' => 'Henry', 'last_name' => 'AdminStaff', 'phone' => '1000000005', 'status' => 'active'],
            ['username' => 'examctrl', 'email' => 'examctrl@college.edu', 'password' => password_hash('password', PASSWORD_DEFAULT), 'role_id' => $roleMap['exam_controller'], 'role' => 'exam_controller', 'first_name' => 'Iris', 'last_name' => 'ExamControl', 'phone' => '1000000006', 'status' => 'active'],
            ['username' => 'finance', 'email' => 'finance@college.edu', 'password' => password_hash('password', PASSWORD_DEFAULT), 'role_id' => $roleMap['finance_officer'], 'role' => 'finance_officer', 'first_name' => 'Jack', 'last_name' => 'Finance', 'phone' => '1000000007', 'status' => 'active'],
            ['username' => 'placement', 'email' => 'placement@college.edu', 'password' => password_hash('password', PASSWORD_DEFAULT), 'role_id' => $roleMap['placement_officer'], 'role' => 'placement_officer', 'first_name' => 'Kate', 'last_name' => 'Placement', 'phone' => '1000000008', 'status' => 'active'],
            ['username' => 'warden', 'email' => 'warden@college.edu', 'password' => password_hash('password', PASSWORD_DEFAULT), 'role_id' => $roleMap['hostel_warden'], 'role' => 'hostel_warden', 'first_name' => 'Leo', 'last_name' => 'Warden', 'phone' => '1000000009', 'status' => 'active'],
            ['username' => 'itadmin', 'email' => 'itadmin@college.edu', 'password' => password_hash('password', PASSWORD_DEFAULT), 'role_id' => $roleMap['it_admin'], 'role' => 'it_admin', 'first_name' => 'Maria', 'last_name' => 'ITAdmin', 'phone' => '1000000010', 'status' => 'active'],
            ['username' => 'librarian', 'email' => 'librarian@college.edu', 'password' => password_hash('password', PASSWORD_DEFAULT), 'role_id' => $roleMap['librarian'], 'role' => 'librarian', 'first_name' => 'Nathan', 'last_name' => 'Librarian', 'phone' => '1000000011', 'status' => 'active'],
            ['username' => 'counselor', 'email' => 'counselor@college.edu', 'password' => password_hash('password', PASSWORD_DEFAULT), 'role_id' => $roleMap['counselor'], 'role' => 'counselor', 'first_name' => 'Olivia', 'last_name' => 'Counselor', 'phone' => '1000000012', 'status' => 'active'],
            ['username' => 'alumni', 'email' => 'alumni@college.edu', 'password' => password_hash('password', PASSWORD_DEFAULT), 'role_id' => $roleMap['alumni_coordinator'], 'role' => 'alumni_coordinator', 'first_name' => 'Paul', 'last_name' => 'Alumni', 'phone' => '1000000013', 'status' => 'active'],
            ['username' => 'research', 'email' => 'research@college.edu', 'password' => password_hash('password', PASSWORD_DEFAULT), 'role_id' => $roleMap['research_coordinator'], 'role' => 'research_coordinator', 'first_name' => 'Quinn', 'last_name' => 'Research', 'phone' => '1000000014', 'status' => 'active'],
            ['username' => 'student', 'email' => 'student@college.edu', 'password' => password_hash('password', PASSWORD_DEFAULT), 'role_id' => $roleMap['student'], 'role' => 'student', 'first_name' => 'Alice', 'last_name' => 'Johnson', 'phone' => '1000000015', 'status' => 'active'],
            ['username' => 'parent', 'email' => 'parent@college.edu', 'password' => password_hash('password', PASSWORD_DEFAULT), 'role_id' => $roleMap['parent'], 'role' => 'parent', 'first_name' => 'Robert', 'last_name' => 'Johnson', 'phone' => '1000000016', 'status' => 'active'],
        ]);
    }
}
