<?php

namespace App\Controllers\Parent;

use App\Controllers\BaseController;
use App\Models\FeeModel;
use App\Models\FeePaymentModel;
use App\Models\UserModel;

class Payment extends BaseController
{
    public function checkout(int $feeId, int $studentId)
    {
        $parentId = session()->get('user')['id'];

        $student = (new UserModel())
            ->where('id', $studentId)
            ->where('parent_id', $parentId)
            ->first();

        if (!$student) {
            return redirect()->to('/parent/fees')->with('error', 'Student not found');
        }

        $fee = (new FeeModel())->find($feeId);

        if (!$fee) {
            return redirect()->to('/parent/fees')->with('error', 'Fee not found');
        }

        return view('parent/payment/checkout', [
            'fee' => $fee,
            'student' => $student,
        ]);
    }

    public function pay(int $feeId, int $studentId)
    {
        $parentId = session()->get('user')['id'];

        $student = (new UserModel())
            ->where('id', $studentId)
            ->where('parent_id', $parentId)
            ->first();

        if (!$student) {
            return redirect()->to('/parent/fees')->with('error', 'Student not found');
        }

        $fee = (new FeeModel())->find($feeId);

        if (!$fee) {
            return redirect()->to('/parent/fees')->with('error', 'Fee not found');
        }

        $paymentModel = new FeePaymentModel();
        $transactionId = 'TXN' . strtoupper(bin2hex(random_bytes(8)));

        $method = $this->request->getPost('payment_method') ?: 'card';

        $paymentModel->insert([
            'fee_id'        => $feeId,
            'student_id'    => $studentId,
            'amount_paid'   => $fee['amount'],
            'payment_method' => $method,
            'transaction_id' => $transactionId,
            'status'         => 'completed',
            'payment_date'   => date('Y-m-d H:i:s'),
        ]);

        return redirect()->to('/parent/fees')->with('success', 'Payment of ₹' . number_format($fee['amount'], 2) . ' for ' . esc($student['first_name'] . ' ' . $student['last_name']) . ' completed. TXN: ' . $transactionId);
    }
}
