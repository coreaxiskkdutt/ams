<?php

namespace App\Controllers\Parent;

use App\Controllers\BaseController;
use App\Models\FeeModel;
use App\Models\FeePaymentModel;
use App\Models\UserModel;
use Dompdf\Dompdf;
use Dompdf\Options;

class Fees extends BaseController
{
    public function index(): string
    {
        $parentId = session()->get('user')['id'];
        $children = (new UserModel())->where('role', 'student')->where('parent_id', $parentId)->findAll();
        $childIds = array_column($children, 'id');

        $allFees = (new FeeModel())
            ->select('fees.*, classes.name as class_name')
            ->join('classes', 'classes.id = fees.class_id')
            ->findAll();

        $payments = [];
        if (!empty($childIds)) {
            $payments = (new FeePaymentModel())
                ->select('fee_payments.*, fees.name as fee_name')
                ->join('fees', 'fees.id = fee_payments.fee_id')
                ->whereIn('fee_payments.student_id', $childIds)
                ->orderBy('fee_payments.payment_date', 'DESC')
                ->findAll(100);
        }

        // Index payments by student_id + fee_id
        $paidMap = [];
        $paymentIds = [];
        foreach ($payments as $p) {
            $key = $p['student_id'] . '_' . $p['fee_id'];
            if (!isset($paidMap[$key])) {
                $paidMap[$key] = 0;
                $paymentIds[$key] = $p['id'];
            }
            $paidMap[$key] += $p['amount_paid'];
        }

        // Build per-child fee status with due info
        $childrenData = [];
        foreach ($children as $child) {
            $totalFees = 0;
            $totalPaid = 0;
            $feeRows = [];
            foreach ($allFees as $fee) {
                $key = $child['id'] . '_' . $fee['id'];
                $paidAmt = $paidMap[$key] ?? 0;
                $dueAmt = max(0, $fee['amount'] - $paidAmt);
                $totalFees += $fee['amount'];
                $totalPaid += $paidAmt;
                $feeRows[] = [
                    'fee'       => $fee,
                    'paid'      => $paidAmt,
                    'due'       => $dueAmt,
                    'is_paid'   => $paidAmt >= $fee['amount'],
                    'payment_id'=> $paymentIds[$key] ?? null,
                ];
            }
            $childrenData[] = [
                'child'     => $child,
                'fees'      => $feeRows,
                'totalFees' => $totalFees,
                'totalPaid' => $totalPaid,
                'balance'   => max(0, $totalFees - $totalPaid),
            ];
        }

        $data['childrenData'] = $childrenData;
        $data['children'] = $children;
        $data['fees'] = $allFees;
        $data['payments'] = $payments;

        return view('parent/fees/index', $data);
    }

    public function invoice($paymentId)
    {
        $parentId = session()->get('user')['id'];
        $parent = (new UserModel())->find($parentId);

        $payment = (new FeePaymentModel())
            ->select('fee_payments.*, fees.name as fee_name, fees.amount as fee_amount, fees.type as fee_type, classes.name as class_name, users.first_name, users.last_name, users.college_type')
            ->join('fees', 'fees.id = fee_payments.fee_id')
            ->join('classes', 'classes.id = fees.class_id')
            ->join('users', 'users.id = fee_payments.student_id')
            ->find($paymentId);

        if (!$payment || $payment['student_id'] !== $payment['student_id']) {
            return redirect()->to('/parent/fees')->with('error', 'Invoice not found.');
        }
        // Verify parent owns this student
        $student = (new UserModel())->find($payment['student_id']);
        if (!$student || $student['parent_id'] != $parentId) {
            return redirect()->to('/parent/fees')->with('error', 'Unauthorized.');
        }

        $invNo = 'INV-' . date('Y') . '-' . str_pad($payment['id'], 4, '0', STR_PAD_LEFT);
        $collegeName = 'College Management System';
        $collegeAddr = 'Hyderabad, Telangana, India';
        $payMethod = ucfirst($payment['payment_method']);
        $txnId = $payment['transaction_id'] ?? 'N/A';

        $html = <<<HTML
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Invoice $invNo</title>
<style>
* { margin: 0; padding: 0; box-sizing: border-box; }
body { font-family: 'DejaVu Sans', sans-serif; font-size: 12px; color: #333; padding: 40px; }
.header { text-align: center; border-bottom: 3px solid #0d6efd; padding-bottom: 20px; margin-bottom: 30px; }
.header h1 { font-size: 22px; color: #0d6efd; margin-bottom: 4px; }
.header p { font-size: 11px; color: #666; }
.invoice-title { font-size: 24px; font-weight: bold; color: #0d6efd; text-align: right; }
.invoice-meta { margin-bottom: 30px; }
.invoice-meta table { width: 100%; }
.invoice-meta td { vertical-align: top; padding: 4px 0; }
.invoice-meta .label { color: #888; font-size: 10px; text-transform: uppercase; }
.invoice-meta .value { font-weight: bold; }
table.details { width: 100%; border-collapse: collapse; margin: 20px 0; }
table.details th { background: #0d6efd; color: #fff; padding: 8px 10px; text-align: left; font-size: 11px; text-transform: uppercase; }
table.details td { padding: 10px; border-bottom: 1px solid #ddd; }
table.details .total-row td { font-weight: bold; border-top: 2px solid #333; border-bottom: none; font-size: 13px; }
.footer { margin-top: 40px; padding-top: 20px; border-top: 1px solid #ddd; font-size: 10px; color: #999; text-align: center; }
.thankyou { text-align: center; margin: 30px 0; font-size: 14px; color: #0d6efd; }
</style>
</head>
<body>
<div class="header">
    <h1>$collegeName</h1>
    <p>$collegeAddr | GST: 36AABC1234D1Z1</p>
</div>
<table style="width:100%;margin-bottom:30px;"><tr>
    <td style="width:50%;">
        <strong style="font-size:14px;">INVOICE</strong><br>
        <span style="color:#888;font-size:11px;">$invNo</span>
    </td>
    <td style="width:50%;text-align:right;">
        <strong>Date:</strong> {$payment['payment_date']}<br>
        <strong>Status:</strong> <span style="color:#198754;font-weight:bold;">PAID</span>
    </td>
</tr></table>

<div class="invoice-meta">
<table><tr>
    <td style="width:50%;">
        <div class="label">Bill To</div>
        <div class="value">{$parent['first_name']} {$parent['last_name']}</div>
        <div style="font-size:11px;color:#666;">{$parent['email']}<br>{$parent['phone']}</div>
    </td>
    <td style="width:50%;">
        <div class="label">Student</div>
        <div class="value">{$payment['first_name']} {$payment['last_name']}</div>
        <div style="font-size:11px;color:#666;">{$payment['class_name']} &middot; {$payment['college_type']}</div>
    </td>
</tr></table>
</div>

<table class="details">
<tr><th style="width:40%;">Description</th><th style="width:20%;">Type</th><th style="width:20%;text-align:right;">Amount</th><th style="width:20%;text-align:right;">Total</th></tr>
<tr>
    <td>{$payment['fee_name']}</td>
    <td><span style="background:#e9ecef;padding:2px 8px;border-radius:3px;font-size:10px;">{$payment['fee_type']}</span></td>
    <td style="text-align:right;">₹{$payment['amount_paid']}</td>
    <td style="text-align:right;">₹{$payment['amount_paid']}</td>
</tr>
<tr class="total-row"><td colspan="3" style="text-align:right;">Total Paid</td><td style="text-align:right;">₹{$payment['amount_paid']}</td></tr>
</table>

<table style="width:100%;margin-top:10px;">
<tr><td style="width:50%;vertical-align:top;">
    <strong style="font-size:11px;">Payment Method</strong><br>
    <span style="color:#666;font-size:11px;">{$payMethod}</span>
</td><td style="width:50%;vertical-align:top;">
    <strong style="font-size:11px;">Transaction ID</strong><br>
    <span style="color:#666;font-size:11px;">{$txnId}</span>
</td></tr>
</table>

<div class="thankyou">&#10003; Payment Received. Thank you!</div>

<div class="footer">
    $collegeName &middot; $collegeAddr<br>
    This is a computer-generated invoice.
</div>
</body>
</html>
HTML;

        $options = new Options();
        $options->set('isRemoteEnabled', false);
        $options->set('isHtml5ParserEnabled', true);
        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();
        $dompdf->stream("invoice-$invNo.pdf", ['Attachment' => true]);
        exit;
    }
}
