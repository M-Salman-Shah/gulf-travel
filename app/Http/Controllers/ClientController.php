<?php
declare(strict_types = 1);
namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Company;
use App\Models\Documents\Document;
use App\Models\Documents\RequiredDocument;
use App\Models\ServiceType;
use App\Models\TravelAgency;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Foundation\Application;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Redirector;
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

    /**
     * Function clientListing
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function clientListing(): View
    {
        $clients = Client::all();

        return view('client.listing', ['clients' => $clients]);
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
        if ($request->filled('service_type_id')) {
            $query->where('service_type_id', $request->input('service_type_id'));
        }
        $clients = $query->with('company')->paginate(30);

        return view('client.index', ['clients' => $clients]);
    }

    /**
     * @param $id
     *
     * @return View
     */
    public function edit($id): View
    {
        $client               = Client::where('id', $id)->first();
        $companies            = Company::all();
        $salesPerson          = DB::table('users')->join('model_has_roles', 'id', '=', 'model_id')->where('role_id', '!=', 1)->get();
        $travelAgencies       = TravelAgency::all();
        $previousTravelAgency = TravelAgency::find($client?->travel_agency_id);
        $serviceTypes         = ServiceType::all();

        return view('client.edit', compact('client', 'id', 'serviceTypes', 'companies', 'salesPerson', 'travelAgencies', 'previousTravelAgency'));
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
        $client            = Client::with('documents')->find($id);
        $documents         = [];
        $requiredDocuments = RequiredDocument::all();
        foreach ($requiredDocuments as $reqDoc) {
            $document = [
                'id'                   => null,
                'title'                => $reqDoc->name,
                'file'                 => '',
                'required_document_id' => $reqDoc->id,
            ];
            foreach ($client->documents as $cd) {
                if ($cd->required_document_id == $reqDoc->id) {
                    $document['id']   = $cd->id;
                    $document['file'] = $cd->file_path;
                }
            }
            $documents[] = $document;
        }

        return view('client.details', compact('client', 'id', 'documents'));
    }

    public function detailsOLD($id): View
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
    public function update(Request $request, $id): bool | string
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
        $client->travel_agency_id = $request->get('travel_agency_id');
        $client->service_type_id  = $request->get('service_type_id');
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
     * @return \Illuminate\Foundation\Application|\Illuminate\Routing\Redirector|\Illuminate\Http\RedirectResponse
     */
    public function fileUpload(Request $request, int $id): Application | Redirector | RedirectResponse
    {
        $request->validate([
                               'file'                 => 'required|file',
                               'document_id'          => 'nullable|exists:documents,id',
                               'required_document_id' => 'nullable|exists:required_documents,id',
                           ]);
        $client = Client::findOrFail($id);
        if ($request->hasFile('file')) {
            $documentId = $request->input('document_id');
            if ($documentId) {
                $document    = Document::findOrFail($documentId);
                $oldFilePath = $document->file_path ?? '';
                $newFilePath = uploadFile($request->file('file'), $oldFilePath);
                $document->update([
                                      'file_path' => $newFilePath,
                                  ]);
                $message = 'File updated successfully!';
            } else {
                $newFilePath = uploadFile($request->file('file'));
                $client->documents()->create([
                                                 'file_path'            => $newFilePath,
                                                 'required_document_id' => $request->required_document_id,
                                             ]);
                $message = 'File added successfully!';
            }
        } else {
            $message = 'File is not uploaded';
        }

        return redirect("/client/$id/details")->with(['message' => $message]);
    }

    /**
     * Function destroy
     *
     * @param $id
     *
     * @return string
     */
    public function destroy($id): string
    {
        Client::destroy($id);

        return json_encode(['status' => true, 'message' => 'Client deleted successfully!']);
    }

    /**
     * Function duePaymentTemplate
     *
     * @param $id
     *
     * @return \Illuminate\Contracts\View\View
     */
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

    /**
     * Function emailTemplate
     *
     * @param $id
     *
     * @return \Illuminate\Contracts\View\View
     */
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
