<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\UserModel;
use App\Models\FeePaymentModel;
use App\Models\ClassModel;
use App\Models\StaffModel;
use App\Models\BookModel;
use App\Models\HostelRoomModel;
use App\Models\TransportRouteModel;
use App\Models\BookIssueModel;
use App\Models\HostelAllocationModel;
use App\Models\TransportAssignmentModel;
use App\Models\AdmissionModel;

class Dashboard extends BaseController
{
    public function index(): string
    {
        $data['totalStudents'] = (new UserModel())->where('role', 'student')->countAllResults();
        $data['totalParents']  = (new UserModel())->where('role', 'parent')->countAllResults();
        $data['totalStaff']    = (new StaffModel())->countAllResults();
        $data['totalClasses']  = (new ClassModel())->countAllResults();
        $data['totalBooks']    = (new BookModel())->countAllResults();
        $data['totalRooms']    = (new HostelRoomModel())->countAllResults();
        $data['totalRoutes']   = (new TransportRouteModel())->countAllResults();
        $data['totalRevenue']  = (new FeePaymentModel())->where('status', 'completed')->selectSum('amount_paid')->get()->getRow()->amount_paid ?? 0;
        $data['pendingAdmissions'] = (new AdmissionModel())->where('status', 'pending')->countAllResults();

        $data['collegeBreakdown'] = [
            'engineering'  => (new UserModel())->where('role', 'student')->where('college_type', 'engineering')->countAllResults(),
            'intermediate' => (new UserModel())->where('role', 'student')->where('college_type', 'intermediate')->countAllResults(),
            'diploma'      => (new UserModel())->where('role', 'student')->where('college_type', 'diploma')->countAllResults(),
        ];

        $data['totalBookIssues'] = (new BookIssueModel())->where('status', 'issued')->countAllResults();
        $data['totalActiveAllocations'] = (new HostelAllocationModel())->where('status', 'active')->countAllResults();
        $data['totalActiveTransport'] = (new TransportAssignmentModel())->where('status', 'active')->countAllResults();

        $recentPayments = (new FeePaymentModel())
            ->select('fee_payments.*, users.first_name, users.last_name, fees.name as fee_name')
            ->join('users', 'users.id = fee_payments.student_id')
            ->join('fees', 'fees.id = fee_payments.fee_id')
            ->orderBy('fee_payments.created_at', 'DESC')
            ->limit(10)
            ->findAll();
        $data['recentPayments'] = $recentPayments;

        return view('admin/dashboard', $data);
    }
}
