<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index(Request $request)
    {
        return view('payment.index',['invoiceId' => $request->invoice_id]);
    }
    public function listing(Request $request)
    {
        $invoiceId = $request->get("invoiceId");
        $payments =  Payment::where("invoice_id",$invoiceId)->get();
        return view('payment.listing', ['payments' => $payments]);
    }

    public function edit($id)
    {
        $payment = Payment::where('id', $id)->first();
        return view('payment.edit', ["id"=>$id,'payment' => $payment]);
    }

    public function update(Request $request, $id)
    {
        $payment = Payment::find($id);
        if (!$payment) $payment = new  Payment();

        $payment->amount = $request->amount;
        $payment->invoice_id = $request->invoiceId;
        $payment->payment_mode = $request->payment_mode;
        $payment->transaction_id = $request->transaction_id;
        $payment->save();

        $message = $id?'Payment updated successfully!':'Payment added successfully!';
        return json_encode(['status'=>true,'message' => $message]);
    }

    public function destroy($id): string
    {
        Payment::destroy($id);
        return json_encode(['status'=>true,'message' => 'Payment deleted successfully!']);
    }
}
