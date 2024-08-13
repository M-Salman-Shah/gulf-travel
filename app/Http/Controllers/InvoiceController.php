<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Company;
use App\Models\Payment;
use App\Models\travel_agency;
use App\Models\invoice;

use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class InvoiceController extends Controller
{
    public function index()
    {
        $invoices = Invoice::with(["client", "travelAgency", "payments"])->get();
        return view("invoice.index", compact('invoices'));
    }

    public function create($clint_id)
    {
        $travel_agencies = travel_agency::all();
        $client = Client::find($clint_id);
        return view("invoice.create", compact('travel_agencies', 'client'));
    }

    public function store($clint_id, Request $request)
    {
        $request->validate([
            'travel_agency_id' => 'required',
            'invoice_date' => 'required',
            'total_amount' => 'required',
            'paid_amount' => 'required',
            'payment_method' => 'required',
        ]);
        $invoice = Invoice::create([
            "client_id" => $clint_id,
            "travel_agency_id" => $request->get("travel_agency_id"),
            "total_amount" => $request->get("total_amount"),
            "invoice_date" => $request->get("invoice_date"),
        ]);
        Payment::create([
            "invoice_id" => $invoice->id,
            "amount" => $request->get("paid_amount"),
            "payment_mode" => $request->get("payment_method"),
            "transaction_id" => $request->get("transaction_id"),
        ]);
        return redirect(url("/invoice"));
    }

    public function preview($invoice_id)
    {
        $invoice = Invoice::with(["client", "travelAgency", "payments"])->find($invoice_id);
        return view('invoice.preview', compact('invoice'));
    }

    public function download($invoice_id)
    {
        $invoice = Invoice::with(["client", "travelAgency", "payments"])->find($invoice_id);
        $pdf = PDF::loadView('invoice.download', ["invoice" => $invoice]);
        return $pdf->download("invoice-$invoice_id.pdf");
    }

}
