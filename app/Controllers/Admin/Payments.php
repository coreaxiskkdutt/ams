<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\FeePaymentModel;

class Payments extends BaseController
{
    public function index()
    {
        $payments = (new FeePaymentModel())
            ->select('fee_payments.*, users.first_name, users.last_name, users.username, fees.name as fee_name, classes.name as class_name')
            ->join('users', 'users.id = fee_payments.student_id')
            ->join('fees', 'fees.id = fee_payments.fee_id')
            ->join('classes', 'classes.id = fees.class_id', 'left')
            ->orderBy('fee_payments.created_at', 'DESC')
            ->findAll();

        $data = [
            'payments' => $payments,
            'title'    => 'Manage Payments',
        ];

        return view('admin/payments/index', $data);
    }

    public function delete($id)
    {
        $model = new FeePaymentModel();
        $payment = $model->find($id);
        if (!$payment) {
            return redirect()->to('/admin/payments')->with('error', 'Payment not found');
        }

        $model->delete($id);

        return redirect()->to('/admin/payments')->with('success', 'Payment record deleted');
    }
}
