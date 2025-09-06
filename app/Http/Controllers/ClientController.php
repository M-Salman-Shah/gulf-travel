<?php
declare(strict_types = 1);
namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Company;
use App\Models\TravelAgency;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * Class ClientController
 *
 * @package   App\Http\Controllers
 *
 * @author    Faisal Shah <faisalshah4004@gmail.com>
 *
 * @copyright 2025 CodeFlexTech.com
 * @version   1.0
 */
class ClientController extends Controller
{
    /**
     * @return View
     */
    public function index(): View
    {
        $clients = Client::with(['company', 'travelAgency', 'user', 'invoices.payments'])->paginate(30);
        // Calculate due payment for each client
        foreach ($clients as $client) {
            $totalAmount         = $client->invoices->sum('total_amount');
            $totalPaid           = $client->invoices->sum(function ($invoice) {
                return $invoice->payments->sum('amount');
            });
            $client->due_payment = $totalAmount - $totalPaid;
        }

        return view('client.index', ['clients' => $clients]);
    }

    public function clientListing() {
        $clients = Client::all();
        return( view( 'client.listing', ['clients' => $clients] ) );
    }

    /**
     * @param Request $request
     *
     * @return View
     */
    public function search(Request $request): View
    {
        $query = Client::query();
        if ($request->filled('client_name')) {
            $query->where('name', 'like', '%' . $request->input('client_name') . '%');
        }
        if ($request->filled('dateRange')) {
            $dateRange = $request->input('dateRange');
            $dates     = explode(' - ', $dateRange);
            $startDate = Carbon::parse(trim($dates[0]));
            $endDate   = Carbon::parse(trim($dates[1]))->endOfDay(); // Set to end of day
            $query->where('created_at', '>=', $startDate)->where('created_at', '<=', $endDate);
        }
        $clients = $query->with("company")->paginate(30);

        return view('client.index', ['clients' => $clients]);
    }

    /**
     * @param $id
     *
     * @return View
     */
    public function edit($id): View
    {
        $client                 = Client::where('id', $id)->first();
        $companies              = Company::all();
        $salesPerson            = DB::table('users')->join('model_has_roles', 'id', '=', 'model_id')->where('role_id', '!=', 1)->get();
        $travel_agencies        = TravelAgency::all();
        $previous_travel_agency = TravelAgency::find($client?->travel_agency_id);

        return view('client.edit', ["id" => $id, 'client' => $client, "companies" => $companies, 'salesPerson' => $salesPerson, 'travel_agencies' => $travel_agencies, 'previous_travel_agency' => $previous_travel_agency]);
    }

    /**
     * Function details
     *
     * @param $id
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function details($id): View
    {
        $client    = Client::find($id);
        $documents = [
            ['title' => 'ID Card', 'column' => 'id_card_file', 'file' => $client->id_card_file],
            ['title' => 'Photo', 'column' => 'image', 'file' => $client->image],
            ['title' => 'Tour Visa', 'column' => 'tour_visa', 'file' => $client->tour_visa],
            ['title' => 'Passport', 'column' => 'passport_file', 'file' => $client->passport_file],
            ['title' => 'Resident Visa', 'column' => 'resident_visa', 'file' => $client->resident_visa],
            ['title' => 'MD', 'column' => 'md', 'file' => $client->md],
            ['title' => 'ST', 'column' => 'st', 'file' => $client->st],
            ['title' => 'Labour Card', 'column' => 'labour_card', 'file' => $client->labour_card],
            ['title' => 'Medical ID', 'column' => 'medical_id', 'file' => $client->medical_id],
            ['title' => 'Emirates ID', 'column' => 'emirates_id', 'file' => $client->emirates_id],
            ['title' => 'Degree', 'column' => 'degree', 'file' => $client->degree],
            ['title' => 'Visa Stamping', 'column' => 'visa_stamping', 'file' => $client->visa_stamping],
            ['title' => 'Visa Change Status', 'column' => 'visa_change_status', 'file' => $client->visa_change_status],
        ];

        return view('client.details', ['id' => $id, 'client' => $client, 'documents' => $documents]);
    }

    /**
     * Function update
     *
     * @param \Illuminate\Http\Request $request
     * @param                          $id
     *
     * @return false|string
     */
    public function update(Request $request, $id)
    {
        $client = Client::find($id);
        if (! $client) {
            $client = new Client();
        }
        $client->name             = $request->name;
        $client->gender           = $request->gender;
        $client->dob              = $request->dob;
        $client->father_name      = $request->father_name;
        $client->email            = $request->email;
        $client->passport         = $request->passport;
        $client->phone            = $request->phone;
        $client->company_id       = $request->company_id;
        $client->id_card          = $request->id_card;
        $client->passport_type    = $request->passport_type;
        $client->nationality      = $request->nationality;
        $client->visa_expiry_date = $request->visa_expiry_date;
        $client->sales_person_id  = $request->integer('sales_person');
        $client->travel_agency_id = $request->get("travel_agency_id");
        $client->traveler_id      = auth()->user()->traveler_id; // 🔐 Ensure tenant separation
        $client->save();
        $message = $id ? 'Client updated successfully!' : 'Client added successfully!';

        return json_encode(['status' => true, 'message' => $message]);
    }

    /**
     * Function fileUpload
     *
     * @param \Illuminate\Http\Request $request
     * @param int                      $id
     *
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Foundation\Application|\Illuminate\Http\RedirectResponse|\Illuminate\Routing\Redirector
     */
    public function fileUpload(Request $request, int $id)
    {
        $client = Client::find($id);
        if ($request->hasFile('file')) {
            $column      = $request->input('column_name');
            $oldFilePath = $client->{$column};
            $newFilePath = uploadFile(
                $request->file('file'),
                $oldFilePath
            );
            $client->setAttribute($column, $newFilePath);
            $client->save();
            $message = $id ? 'File updated successfully!' : 'File added successfully!';
        } else {
            $message = 'File is not uploaded';
        }

        return redirect("/client/$id/details")->with(['message' => $message]);
    }

    public function updateFiles(Request $request, $id)
    {
        $client = Client::find($id);
        if (! $client) {
            return "Client not found";
        }
        $client = new Client();
        if ($request->hasFile('passport')) {
            $file = $this->generateFileName();
            $file = $file . '.' . $request->file('passport')->getClientOriginalExtension();
            $request->file('passport')->move(public_path('uploads'), $file);
            $client->passport = $file;
        }
        if ($request->hasFile('id_card')) {
            $file = $this->generateFileName();
            $file = $file . '.' . $request->file('passport')->getClientOriginalExtension();
            $request->file('passport')->move(public_path('uploads'), $file);
            $client->passport = $file;
        }
        if ($request->hasFile('image')) {
            $file = $this->generateFileName();
            $file = $file . '.' . $request->file('passport')->getClientOriginalExtension();
            $request->file('passport')->move(public_path('uploads'), $file);
            $client->passport = $file;
        }
        if ($request->hasFile('e_visa')) {
            $file = $this->generateFileName();
            $file = $file . '.' . $request->file('passport')->getClientOriginalExtension();
            $request->file('passport')->move(public_path('uploads'), $file);
            $client->passport = $file;
        }
        if ($request->hasFile('md')) {
            $file = $this->generateFileName();
            $file = $file . '.' . $request->file('passport')->getClientOriginalExtension();
            $request->file('passport')->move(public_path('uploads'), $file);
            $client->passport = $file;
        }
        if ($request->hasFile('st')) {
            $file = $this->generateFileName();
            $file = $file . '.' . $request->file('passport')->getClientOriginalExtension();
            $request->file('passport')->move(public_path('uploads'), $file);
            $client->passport = $file;
        }
        if ($request->hasFile('labour_card')) {
            $file = $this->generateFileName();
            $file = $file . '.' . $request->file('passport')->getClientOriginalExtension();
            $request->file('passport')->move(public_path('uploads'), $file);
            $client->passport = $file;
        }
        if ($request->hasFile('e_visa_file')) {
            $file = $this->generateFileName();
            $file = $file . '.' . $request->file('passport')->getClientOriginalExtension();
            $request->file('passport')->move(public_path('uploads'), $file);
            $client->passport = $file;
        }
        if ($request->hasFile('medical_id')) {
            $file = $this->generateFileName();
            $file = $file . '.' . $request->file('passport')->getClientOriginalExtension();
            $request->file('passport')->move(public_path('uploads'), $file);
            $client->passport = $file;
        }
        if ($request->hasFile('emirates_id')) {
            $file = $this->generateFileName();
            $file = $file . '.' . $request->file('passport')->getClientOriginalExtension();
            $request->file('passport')->move(public_path('uploads'), $file);
            $client->passport = $file;
        }
        if ($request->hasFile('degree')) {
            $file = $this->generateFileName();
            $file = $file . '.' . $request->file('passport')->getClientOriginalExtension();
            $request->file('passport')->move(public_path('uploads'), $file);
            $client->passport = $file;
        }
        $client->save();
        $message = $id ? 'Client updated successfully!' : 'Client added successfully!';

        return json_encode(['status' => true, 'message' => $message]);
    }

    public function generateFileName(): string
    {
        return time() . '-' . str_pad((string)rand(0, 99999), 5, '0', STR_PAD_LEFT);
    }

    public function destroy($id): string
    {
        Client::destroy($id);

        return json_encode(['status' => true, 'message' => 'Client deleted successfully!']);
    }

    public function duePaymentTemplate($id): View
    {
        $client = Client::with(['travelAgency', 'invoices.payments'])->find($id);
        // Calculate due payment
        $totalAmount         = $client->invoices->sum('total_amount');
        $totalPaid           = $client->invoices->sum(function ($invoice) {
            return $invoice->payments->sum('amount');
        });
        $client->due_payment = $totalAmount - $totalPaid;

        return view('client.due_payment_template', ['client' => $client]);
    }

    public function emailTemplate($id): View
    {
        $client = Client::with(['travelAgency', 'invoices.payments'])->find($id);
        // Calculate due payment
        $totalAmount         = $client->invoices->sum('total_amount');
        $totalPaid           = $client->invoices->sum(function ($invoice) {
            return $invoice->payments->sum('amount');
        });
        $client->due_payment = $totalAmount - $totalPaid;

        return view('client.email_template', ['client' => $client]);
    }
}
