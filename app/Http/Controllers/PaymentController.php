<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\PaymentMode;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index(Request $request)
    {
        return view('Payment.index',['invoiceId' => $request->invoice_id]);
    }
    public function listing(Request $request)
    {
        $invoiceId = $request->get("invoiceId");
        $payments =  Payment::with("paymentMode")
            ->where("invoice_id",$invoiceId)->get();
//        $paymentModes = PaymentMode::all();
        return view('Payment.listing', ['payments' => $payments ]);
    }

    public function edit($id)
    {
        $payment = Payment::where('id', $id)->first();
        $paymentModes = PaymentMode::all();
        return view('Payment.edit', ["id"=>$id,'payment' => $payment,'paymentModes' => $paymentModes]);
    }

    public function update(Request $request, $id)
    {
        $payment = Payment::find($id);
        if (!$payment) $payment = new  Payment();

        $payment->amount = $request->amount;
        $payment->invoice_id = $request->invoiceId;
        $payment->payment_mode_id = $request->payment_mode_id;
        $payment->transaction_id = $request->transaction_id;
        $payment->created_by = auth()->user()->id;
        $payment->service_provider_id = auth()->user()->service_provider_id; // 🔐 Ensure tenant separation
        $payment->save();


//        strorecord in payment historo

//        $paymentHisrtory = paymentHistory::all();
//        dd($paymentHisrtory);
//        $paymentHisrtory->amount = $request->amount;
//        $paymentHisrtory->invoice_id = $request->invoiceId;
//        $paymentHisrtory->payment_mode_id = $request->payment_mode_id;
//        $paymentHisrtory->transaction_id = $request->transaction_id;
//        $paymentHisrtory->created_by = auth()->user()->id;
//        $paymentHisrtory->save();

        $message = $id?'Payment updated successfully!':'Payment added successfully!';
        return json_encode(['status'=>true,'message' => $message]);
    }

    public function destroy($id): string
    {
        Payment::destroy($id);
        return json_encode(['status'=>true,'message' => 'Payment deleted successfully!']);
    }
}
