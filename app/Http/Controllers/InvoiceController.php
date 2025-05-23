<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\PaymentMode;
use App\Models\TravelAgency;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    public function index()
    {
        $invoices = Invoice::with(["client", "travelAgency", "payments.paymentMode"])->orderByDesc('id')->paginate(20);
        $prefix = Invoice::PREFIX;
        return view("invoice.index", compact('invoices', 'prefix'));
    }

    /**
     * Function search
     *
     * @param Request $request
     *
     * @return View
     */
    public function search(Request $request): View
    {
        $query = Invoice::query();

        if ($request->filled('client_name')) {
            $query->whereHas('client', function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->input('client_name') . '%');
            });
        }

        if ($request->filled('invoiceDate')) {
            $dateRange = $request->input('invoiceDate');
            $dates = explode(' - ', $dateRange);
            $startDate = Carbon::parse(trim($dates[0]));
            $endDate = Carbon::parse(trim($dates[1]));
            $start_date = $startDate->format('Y-m-d');
            $end_date = $endDate->format('Y-m-d');
            $query->whereBetween('invoice_date', [$start_date, $end_date]);
        }

        if ($request->filled('createdDate')) {
            $dateRange = $request->input('createdDate');
            $dates = explode(' - ', $dateRange);
            $startDate = Carbon::parse(trim($dates[0]));
            $endDate = Carbon::parse(trim($dates[1]));
            $start_date = $startDate->format('Y-m-d');
            $end_date = $endDate->format('Y-m-d');
            $query->whereBetween('created_at', [$start_date, $end_date]);
        }

        $invoices = $query->with(["client", "travelAgency", "payments.paymentMode"])->paginate(20);

        $prefix = Invoice::PREFIX;
        return view("invoice.index", compact('invoices', 'prefix'));
    }

    public function create($clint_id)
    {
        $travel_agencies = TravelAgency::all();
        $client = Client::find($clint_id);
        $paymentModes = PaymentMode::all();
        return view("invoice.create", compact('travel_agencies', 'client', 'paymentModes'));
    }

    public function edit($invoice_id)
    {
        $invoice = Invoice::find($invoice_id);
        $client = Client::find($invoice->client_id);
        $travel_agencies = TravelAgency::all();
        $previous_travel_agency = TravelAgency::find($invoice->travel_agency_id);
        return view("invoice.edit", compact('travel_agencies', 'client', 'invoice', 'previous_travel_agency'));
    }

    public function update(Request $request, $invoice_id)
    {
        $request->validate([
            'invoice_date' => 'required',
            'total_amount' => 'required',
        ]);

        $userId = auth()->user()->id;
        $invoice = Invoice::find($invoice_id);

        $client = Client::find($invoice->client_id);

        $invoice->travel_agency_id = $client->travel_agency_id;
        $invoice->total_amount = $request->get("total_amount");
        $invoice->invoice_date = $request->get("invoice_date");
        $invoice->created_by = $userId;
        $invoice->service_provider_id = auth()->user()->service_provider_id; // 🔐 Ensure tenant separation
        dd($invoice->service_provider_id);
        $invoice->save();

        return redirect(route('invoices'));
    }

    public function store($clint_id, Request $request)
    {
        $request->validate([
            'invoice_date' => 'required',
            'total_amount' => 'required',
            'paid_amount' => 'required',
            'payment_method' => 'required',
        ]);
        $userId = auth()->user()->id;
        $client = Client::find($clint_id);

        $invoice = Invoice::create([
            "client_id" => $clint_id,
            "travel_agency_id" => $client->travel_agency_id,
            "total_amount" => $request->get("total_amount"),
            "invoice_date" => $request->get("invoice_date"),
            "created_by" => $userId,
            "service_provider_id" => auth()->user()->service_provider_id // 🔐 Ensure tenant separation
        ]);
        Payment::create([
            "invoice_id" => $invoice->id,
            "amount" => $request->get("paid_amount"),
            "payment_mode_id" => $request->get("payment_method"),
            "transaction_id" => $request->get("transaction_id"),
            "created_by" => $userId,
            "service_provider_id" => auth()->user()->service_provider_id // 🔐 Ensure tenant separation
        ]);
        return redirect(url("/invoice"));
    }

    public function preview($invoice_id)
    {
        $invoice = Invoice::with(["client", "travelAgency", "payments.paymentMode"])->find($invoice_id);
        $prefix = Invoice::PREFIX;
        return view('invoice.download', compact('invoice', 'prefix'));
    }

    public function download($invoice_id)
    {
        $invoice = Invoice::with(["client", "travelAgency", "payments.paymentMode"])->find($invoice_id);
        $prefix = Invoice::PREFIX;
        $pdf = PDF::loadView('invoice.download', ["invoice" => $invoice, 'prefix' => $prefix]);
        return $pdf->download("invoice-$invoice_id.pdf");
    }

    public function delete($invoice_id)
    {
        Invoice::destroy($invoice_id);
        return json_encode(['status' => true, 'message' => 'Invoice deleted successfully!']);
    }

}
