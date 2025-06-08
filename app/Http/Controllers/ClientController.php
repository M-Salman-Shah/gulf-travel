<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Company;
use App\Models\TravelAgency;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ClientController extends Controller
{
    /**
     * @return View
     */
    public function index(): View
    {
        $clients = Client::with(["company", "travelAgency", "user", "invoices.payments"])->paginate(30);
        
        // Calculate due payment for each client
        foreach ($clients as $client) {
            $totalAmount = $client->invoices->sum('total_amount');
            $totalPaid = $client->invoices->sum(function($invoice) {
                return $invoice->payments->sum('amount');
            });
            $client->due_payment = $totalAmount - $totalPaid;
        }
        
        return view('client.index', ['clients' => $clients]);
    }

    /**
     * @param Request $request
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
            $dates = explode(' - ', $dateRange);
            $startDate = Carbon::parse(trim($dates[0]));
            $endDate = Carbon::parse(trim($dates[1]))->endOfDay(); // Set to end of day
            $query->where('created_at', '>=', $startDate)
                ->where('created_at', '<=', $endDate);
        }

        $clients = $query->with("company")->paginate(30);
        return view('client.index', ['clients' => $clients]);
    }

    /**
     * @param $id
     * @return View
     */
    public function edit($id): View
    {
        $client = Client::where('id', $id)->first();
        $companies = Company::all();
        $salesPerson = DB::table('users')
            ->join('model_has_roles', 'id', '=', 'model_id')
            ->where('role_id', '!=', 1)->get();
        $travel_agencies = TravelAgency::all();
        $previous_travel_agency = TravelAgency::find($client?->travel_agency_id);
        return view('client.edit', ["id" => $id, 'client' => $client, "companies" => $companies, 'salesPerson' => $salesPerson, 'travel_agencies' => $travel_agencies, 'previous_travel_agency' => $previous_travel_agency]);
    }

    public function details($id): View
    {
        $client = Client::find($id);
        $documents = [
            ["title" => "ID Card", "column" => "id_card_file", "file" => $client->id_card_file, "path" => "id_card_file"],
            ["title" => "Photo", "column" => "image", "file" => $client->image, "path" => "image"],
            ["title" => "Tour Visa", "column" => "tour_visa", "file" => $client->tour_visa, "path" => "tour_visa"],
            ["title" => "Passport", "column" => "passport_file", "file" => $client->passport_file, "path" => "passport_file"],
            ["title" => "Resident Visa", "column" => "resident_visa", "file" => $client->resident_visa, "path" => "resident_visa"],
            ["title" => "MD", "column" => "md", "file" => $client->md, "path" => "md"],
            ["title" => "ST", "column" => "st", "file" => $client->st, "path" => "st"],
            ["title" => "Labour Card", "column" => "labour_card", "file" => $client->labour_card, "path" => "labour_card"],
            ["title" => "Medical ID", "column" => "medical_id", "file" => $client->medical_id, "path" => "medical_id"],
            ["title" => "Emirates ID", "column" => "emirates_id", "file" => $client->emirates_id, "path" => "emirates_id"],
            ["title" => "Degree", "column" => "degree", "file" => $client->degree, "path" => "degree"],
            ["title" => "Visa Stamping", "column" => "visa_stamping", "file" => $client->visa_stamping, "path" => "visa_stamping"],
            ["title" => "Visa Change Status", "column" => "visa_change_status", "file" => $client->visa_change_status, "path" => "visa_change_status"],
        ];
        return view('client.details', ["id" => $id, 'client' => $client, "documents" => $documents]);
    }

    public function update(Request $request, $id)
    {
        $client = Client::find($id);
        if (!$client)
            $client = new Client();

        $client->name = $request->name;
        $client->gender = $request->gender;
        $client->dob = $request->dob;
        $client->father_name = $request->father_name;
        $client->email = $request->email;
        $client->passport = $request->passport;
        $client->phone = $request->phone;
        $client->company_id = $request->company_id;
        $client->id_card = $request->id_card;
        $client->passport_type = $request->passport_type;
        $client->nationality = $request->nationality;
        $client->visa_expiry_date = $request->visa_expiry_date;
        $client->sales_person_id = $request->integer('sales_person');
        $client->travel_agency_id = $request->get("travel_agency_id");
        $client->service_provider_id = auth()->user()->service_provider_id; // 🔐 Ensure tenant separation
        $client->save();

        $message = $id ? 'Client updated successfully!' : 'Client added successfully!';
        return json_encode(['status' => true, 'message' => $message]);
    }

    public function fileUpload(Request $request, int $id)
    {
        $client = Client::find($id);
        if ($request->hasFile('file')) {
            // Get file extension and generate a unique file name
            $fileExtension = $request->file('file')->getClientOriginalExtension();
            $randomNumber = str_pad(rand(0, 99999), 5, '0', STR_PAD_LEFT);
            $fileName = time() . $randomNumber . '.' . $fileExtension;
            // Set the file path and column name dynamically
            $path = $request->input('file_path');
            $column = $request->input('column_name');
            // Move the file to the specified directory
            $request->file('file')->move(public_path('uploads/' . $path . '/'), $fileName);
            // Dynamically set the file path in the specified column
            $client->setAttribute($column, $path . '/' . $fileName);
            $client->save();
            $message = $id ? 'File updated successfully!' : 'File added successfully!';
        } else {
            $message = "File is not Uploaded";
        }
        return redirect("/client/$id/details")
            ->with(['message' => $message]);
    }


    public function updateFiles(Request $request, $id)
    {
        $client = Client::find($id);
        if (!$client) {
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
        return time() . '-' . str_pad(rand(0, 99999), 5, '0', STR_PAD_LEFT);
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
        $totalAmount = $client->invoices->sum('total_amount');
        $totalPaid = $client->invoices->sum(function($invoice) {
            return $invoice->payments->sum('amount');
        });
        $client->due_payment = $totalAmount - $totalPaid;
        
        return view('client.due_payment_template', ['client' => $client]);
    }

    public function emailTemplate($id): View
    {
        $client = Client::with(['travelAgency', 'invoices.payments'])->find($id);
        
        // Calculate due payment
        $totalAmount = $client->invoices->sum('total_amount');
        $totalPaid = $client->invoices->sum(function($invoice) {
            return $invoice->payments->sum('amount');
        });
        $client->due_payment = $totalAmount - $totalPaid;
        
        return view('client.email_template', ['client' => $client]);
    }
}
