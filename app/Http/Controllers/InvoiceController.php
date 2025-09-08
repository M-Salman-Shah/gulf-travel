<?php
declare(strict_types = 1);
namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\PaymentMode;
use App\Models\TravelAgency;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Contracts\Routing\ResponseFactory;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Foundation\Application;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Facades\Route;

/**
 * Class InvoiceController
 *
 * @package   App\Http\Controllers
 *
 * @author    Faisal Shah <faisalshah4004@gmail.com>
 *
 * @copyright 2025 CodeFlexTech.com
 * @version   1.0
 */
class InvoiceController extends Controller
{
    /**
     * Function index
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function index(): View
    {
        $invoices = Invoice::with(['client', 'travelAgency', 'payments.paymentMode'])->orderByDesc('id')->paginate(20);
        $prefix   = Invoice::PREFIX;
        return view('invoice.index', compact('invoices', 'prefix'));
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
            $dateRange          = $request->input('invoiceDate');
            $dates              = explode(' - ', $dateRange);
            $startDate          = Carbon::parse(trim($dates[0]));
            $endDate            = Carbon::parse(trim($dates[1]));
            $startDateFormatted = $startDate->format('Y-m-d');
            $endDateFormatted   = $endDate->format('Y-m-d');
            $query->whereBetween('invoice_date', [$startDateFormatted, $endDateFormatted]);
        }
        if ($request->filled('createdDate')) {
            $dateRange          = $request->input('createdDate');
            $dates              = explode(' - ', $dateRange);
            $startDate          = Carbon::parse(trim($dates[0]));
            $endDate            = Carbon::parse(trim($dates[1]));
            $startDateFormatted = $startDate->format('Y-m-d');
            $endDateFormatted   = $endDate->format('Y-m-d');
            $query->whereBetween('created_at', [$startDateFormatted, $endDateFormatted]);
        }
        $invoices = $query->with(['client', 'travelAgency', 'payments.paymentMode'])->paginate(20);
        $prefix   = Invoice::PREFIX;

        return view('invoice.index', compact('invoices', 'prefix'));
    }

    /**
     * Function create
     *
     * @param $clint_id
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function create($clint_id): View
    {
        $travelAgencies = TravelAgency::all();
        $client         = Client::find($clint_id);
        $paymentModes   = PaymentMode::all();


        return view('invoice.create', compact('travelAgencies', 'client', 'paymentModes'));
    }

    /**
     * Function edit
     *
     * @param $invoice_id
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function edit($invoice_id): View
    {
        $invoice              = Invoice::find($invoice_id);
        $client               = Client::find($invoice->client_id);
        $travelAgencies       = TravelAgency::all();
        $previousTravelAgency = TravelAgency::find($invoice->travel_agency_id);

        return view('invoice.edit', compact('travelAgencies', 'client', 'invoice', 'previousTravelAgency'));
    }

    /**
     * Function update
     *
     * @param \Illuminate\Http\Request $request
     * @param                          $invoice_id
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, $invoice_id): RedirectResponse
    {
        $request->validate([
                               'invoice_date' => 'required',
                               'total_amount' => 'required',
                           ]);
        $userId                    = auth()->user()->id;
        $invoice                   = Invoice::find($invoice_id);
        $client                    = Client::find($invoice->client_id);
        $invoice->travel_agency_id = $client->travel_agency_id;
        $invoice->total_amount     = $request->get('total_amount');
        $invoice->invoice_date     = $request->get('invoice_date');
        $invoice->created_by       = $userId;
        $invoice->traveler_id      = auth()->user()->traveler_id;
        $invoice->save();

        return redirect(route('invoices'));
    }

    /**
     * Function store
     *
     * @param                          $clint_id
     * @param \Illuminate\Http\Request $request
     *
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Foundation\Application|\Illuminate\Http\RedirectResponse|\Illuminate\Routing\Redirector
     */
    public function store($clint_id, Request $request): Application | Redirector | RedirectResponse | \Illuminate\Contracts\Foundation\Application
    {
        $request->validate([
                               'invoice_date'   => 'required',
                               'total_amount'   => 'required',
                               'paid_amount'    => 'required',
                               'payment_method' => 'required',
                           ]);
        $userId  = auth()->user()->id;
        $client  = Client::find($clint_id);
        $invoice = Invoice::create([
                                       'client_id'        => $clint_id,
                                       'travel_agency_id' => $client->travel_agency_id,
                                       'total_amount'     => $request->get('total_amount'),
                                       'invoice_date'     => $request->get('invoice_date'),
                                       'created_by'       => $userId,
                                       'traveler_id'      => auth()->user()->traveler_id
                                   ]);
        Payment::create([
                            'invoice_id'      => $invoice->id,
                            'amount'          => $request->get('paid_amount'),
                            'payment_mode_id' => $request->get('payment_method'),
                            'transaction_id'  => $request->get('transaction_id'),
                            'created_by'      => $userId,
                            'traveler_id'     => auth()->user()->traveler_id
                        ]);

        return redirect(url('/invoice'));
    }

    /**
     * Function download
     *
     * this function will generate pdf and download the invoice and also show in the browser based on the route
     *
     * @param $invoice_id
     *
     * @return \Illuminate\Foundation\Application|\Illuminate\Contracts\View\View|\Illuminate\Contracts\View\Factory|\Illuminate\Http\Response|\Illuminate\Contracts\Routing\ResponseFactory
     */
    public function download($invoice_id): Application | View | Factory | Response | ResponseFactory
    {
        $prefix  = Invoice::PREFIX;
        $invoice = Invoice::with(['client', 'travelAgency', 'payments.paymentMode', 'user'])->find($invoice_id);
        if (! $invoice) {
            return response('Invoice not found', 404);
        }
        $traveler = auth()->user()->traveler;
        $logo     = $stamp = $signature = '';
        if ($traveler && $traveler->logo) {
            $logo = 'data:image/jpg;base64,' . base64_encode(file_get_contents(public_path(STORAGE . $traveler->logo)));
        }
        if ($traveler && $traveler->stamp) {
            $stamp = 'data:image/jpg;base64,' . base64_encode(file_get_contents(public_path(STORAGE . $traveler->stamp)));
        }
        if ($traveler && $traveler->signature) {
            $signature = 'data:image/jpg;base64,' . base64_encode(file_get_contents(public_path(STORAGE . $traveler->signature)));
        }
        $downloadBtn = true;
        if (Route::currentRouteName() == 'previewInvoice') {
            return view('invoice.download', compact('invoice', 'traveler', 'prefix', 'logo', 'stamp', 'signature', 'downloadBtn'));
        }
        $downloadBtn = false;
        $pdf         = Pdf::loadView('invoice.download', compact('invoice', 'traveler', 'prefix', 'logo', 'stamp', 'signature', 'downloadBtn'));

        return $pdf->download("invoice-$invoice_id.pdf");
    }

    /**
     * Function delete
     *
     * @param $invoice_id
     *
     * @return false|string
     */
    public function delete($invoice_id): bool | string
    {
        Invoice::destroy($invoice_id);

        return json_encode(['status' => true, 'message' => 'Invoice deleted successfully!']);
    }
}
