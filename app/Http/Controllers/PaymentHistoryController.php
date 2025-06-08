<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Invoice;
use Illuminate\Http\Request;

class PaymentHistoryController extends Controller
{
    public function index()
    {
        $payments = Payment::with(['paymentMode', 'user'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        // Calculate payment statistics
        $totalPayments = Invoice::sum("total_amount");
        $totalReceived = Payment::sum("amount");
        $totalDue = $totalPayments - $totalReceived;

        return view('payment-history.paymentHistory', compact('payments', 'totalPayments', 'totalReceived', 'totalDue'));
    }
}
