<?php
declare(strict_types = 1);
namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Partner;
use Illuminate\Contracts\View\View;
use Illuminate\Foundation\Application;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Redirector;

/**
 * Class CompanyController
 *
 * @package   App\Http\Controllers
 *
 * @author    Faisal Shah <faisalshah4004@gmail.com>
 *
 * @copyright 2025 CodeFlexTech.com
 * @version   1.0
 */
class CompanyController extends Controller
{
    public function index(): View
    {
        return view('company.index');
    }

    public function companyListing(): View
    {
        $company = Company::with("partners")->get();

        return view('company.listing', ['companies' => $company]);
    }

    /**
     * @param $id
     *
     * @return View
     */
    public function edit($id): View
    {
        $company    = Company::where('id', $id)->first();
        $partnerIds = [];
        if ($id) {
            $partnerIds = $company->partners->pluck('id')->toArray();
        }
        $partners = Partner::all();

        return view('company.edit', ["id" => $id, 'company' => $company, "partners" => $partners, "partnerIds" => $partnerIds]);
    }

    /**
     * @param $id
     *
     * @return View
     */
    public function documents($id): View
    {
        $company   = Company::where('id', $id)->first();
        $documents = [
            ["title" => "License", "column" => "license", "file" => $company->license, "path" => "license"],
            ["title" => "Establishment Card", "column" => "establishment_card", "file" => $company->establishment_card, "path" => "establishment_card"],
            ["title" => "EJARI", "column" => "EJARI", "file" => $company->EJARI, "path" => "EJARI"],
            ["title" => "MEMORANDUM", "column" => "MEMORANDUM", "file" => $company->MEMORANDUM, "path" => "MEMORANDUM"],
            ["title" => "LOCAL PASSPORT", "column" => "Local_Passport", "file" => $company->Local_Passport, "path" => "Local_Passport"],
            ["title" => "LOCAL ID", "column" => "Local_ID", "file" => $company->Local_ID, "path" => "Local_ID"],
            ["title" => "PARTNER PASSPORT", "column" => "Partner_Passport", "file" => $company->Partner_Passport, "path" => "Partner_Passport"],
            ["title" => "PARTNER ID", "column" => "Partner_ID", "file" => $company->Partner_ID, "path" => "Partner_ID"],
            ["title" => "PARTNER PASSPORT 2", "column" => "Partner_Passport_2", "file" => $company->Partner_Passport_2, "path" => "Partner_Passport_2"],
            ["title" => "PARTNER ID 2", "column" => "Partner_ID_2", "file" => $company->Partner_ID_2, "path" => "Partner_ID_2"],
        ];

        return view('company.details', ["id" => $id, 'company' => $company, 'documents' => $documents]);
    }

    /**
     * @param Request $request
     * @param         $id
     *
     * @return bool|string
     */
    public function update(Request $request, $id): bool | string
    {
        $partners = $request->partners ?? [];
        $company  = Company::find($id);
        if (! $company) {
            $company = new  Company();
        }
        if ($request->hasFile('license')) {
            $licenseExtension = $request->file('license')->getClientOriginalExtension();
            $randomNumber     = str_pad((string)rand(0, 99999), 5, '0', STR_PAD_LEFT);
            $license          = time() . $randomNumber . '.' . $licenseExtension;
            $request->file('license')->move(public_path('uploads/company/'), $license);
            $company->license = $license;
        }
        if ($request->hasFile('establishment_card')) {
            $establishmentCardExtension = $request->file('establishment_card')->getClientOriginalExtension();
            $randomNumber               = str_pad((string)rand(0, 99999), 5, '0', STR_PAD_LEFT);
            $establishmentCard          = time() . $randomNumber . '.' . $establishmentCardExtension;
            $request->file('establishment_card')->move(public_path('uploads/company/'), $establishmentCard);
            $company->establishment_card = $establishmentCard;
        }
        if ($request->hasFile('EJARI')) {
            $EJARIExtension = $request->file('EJARI')->getClientOriginalExtension();
            $randomNumber   = str_pad((string)rand(0, 99999), 5, '0', STR_PAD_LEFT);
            $EJARI          = time() . $randomNumber . '.' . $EJARIExtension;
            $request->file('EJARI')->move(public_path('uploads/company/'), $EJARI);
            $company->EJARI = $EJARI;
        }
        if ($request->hasFile('MEMORANDUM')) {
            $MEMORANDUMExtension = $request->file('MEMORANDUM')->getClientOriginalExtension();
            $randomNumber        = str_pad(rand(0, 99999), 5, '0', STR_PAD_LEFT);
            $MEMORANDUM          = time() . $randomNumber . '.' . $MEMORANDUMExtension;
            $request->file('MEMORANDUM')->move(public_path('uploads/company/'), $MEMORANDUM);
            $company->MEMORANDUM = $MEMORANDUM;
        }
        if ($request->hasFile('LocalPassport')) {
            $LocalPassportExtension = $request->file('LocalPassport')->getClientOriginalExtension();
            $randomNumber           = str_pad(rand(0, 99999), 5, '0', STR_PAD_LEFT);
            $LocalPassport          = time() . $randomNumber . '.' . $LocalPassportExtension;
            $request->file('LocalPassport')->move(public_path('uploads/company/'), $LocalPassport);
            $company->Local_Passport = $LocalPassport;
        }
        if ($request->hasFile('LocalID')) {
            $LocalIDExtension = $request->file('LocalID')->getClientOriginalExtension();
            $randomNumber     = str_pad(rand(0, 99999), 5, '0', STR_PAD_LEFT);
            $LocalID          = time() . $randomNumber . '.' . $LocalIDExtension;
            $request->file('LocalID')->move(public_path('uploads/company/'), $LocalID);
            $company->Local_ID = $LocalID;
        }
        if ($request->hasFile('PartnerPassport')) {
            $PartnerPassportExtension = $request->file('PartnerPassport')->getClientOriginalExtension();
            $randomNumber             = str_pad(rand(0, 99999), 5, '0', STR_PAD_LEFT);
            $PartnerPassport          = time() . $randomNumber . '.' . $PartnerPassportExtension;
            $request->file('PartnerPassport')->move(public_path('uploads/company/'), $PartnerPassport);
            $company->Partner_Passport = $PartnerPassport;
        }
        if ($request->hasFile('PartnerID')) {
            $PartnerIDExtension = $request->file('PartnerID')->getClientOriginalExtension();
            $randomNumber       = str_pad(rand(0, 99999), 5, '0', STR_PAD_LEFT);
            $PartnerID          = time() . $randomNumber . '.' . $PartnerIDExtension;
            $request->file('PartnerID')->move(public_path('uploads/company/'), $PartnerID);
            $company->Partner_ID = $PartnerID;
        }
        if ($request->hasFile('PartnerPassport2')) {
            $PartnerPassport2Extension = $request->file('PartnerPassport2')->getClientOriginalExtension();
            $randomNumber              = str_pad(rand(0, 99999), 5, '0', STR_PAD_LEFT);
            $PartnerPassport2          = time() . $randomNumber . '.' . $PartnerPassport2Extension;
            $request->file('PartnerPassport2')->move(public_path('uploads/company/'), $PartnerPassport2);
            $company->Partner_Passport_2 = $PartnerPassport2;
        }
        if ($request->hasFile('PartnerID2')) {
            $PartnerID2Extension = $request->file('PartnerID2')->getClientOriginalExtension();
            $randomNumber        = str_pad(rand(0, 99999), 5, '0', STR_PAD_LEFT);
            $PartnerID2          = time() . $randomNumber . '.' . $PartnerID2Extension;
            $request->file('PartnerID2')->move(public_path('uploads/company/'), $PartnerID2);
            $company->Partner_ID_2 = $PartnerID2;
        }
        $company->name        = $request->string('name');
        $company->email       = $request->string('email');
        $company->contact     = $request->integer('contact');
        $company->traveler_id = auth()->user()->traveler_id; // 🔐 Ensure tenant separation
        $company->save();
        //attach companies
        $company->partners()->sync($partners);
        $message = $id ? 'Company updated successfully!' : 'Company added successfully!';

        return json_encode(['status' => true, 'message' => $message]);
    }

    /**
     * @param Request $request
     * @param int     $id
     *
     * @return Application|Redirector|RedirectResponse|\Illuminate\Contracts\Foundation\Application
     */
    public function fileUpload(Request $request, int $id): \Illuminate\Foundation\Application | \Illuminate\Routing\Redirector | \Illuminate\Http\RedirectResponse | \Illuminate\Contracts\Foundation\Application
    {
        $company = Company::find($id);
        if ($request->hasFile('file')) {
            $fileExtension = $request->file('file')->getClientOriginalExtension();
            $randomNumber  = str_pad(rand(0, 99999), 5, '0', STR_PAD_LEFT);
            $fileName      = time() . $randomNumber . '.' . $fileExtension;
            $request->file('file')->move(public_path('uploads/company/'), $fileName);
            $company->setAttribute($request->input('column_name'), $fileName);
            //            // Get file extension and generate a unique file name
            //            $fileExtension = $request->file('file')->getClientOriginalExtension();
            //            $randomNumber = str_pad(rand(0, 99999), 5, '0', STR_PAD_LEFT);
            //            $fileName = time() . $randomNumber . '.' . $fileExtension;
            //            // Set the file path and column name dynamically
            //            $path = $request->input('file_path');
            //            $column = $request->input('column_name');
            //            // Move the file to the specified directory
            //            $request->file('file')->move(public_path('uploads/company/'), $fileName);
            //            // Dynamically set the file path in the specified column
            //            $company->setAttribute($column, $path . '/' . $fileName);
            $company->save();
            $message = $id ? 'File updated successfully!' : 'File added successfully!';
        } else {
            $message = "File is not Uploaded";
        }

        return redirect("/company")->with(['message' => $message]);
    }

    public function destroy($id): string
    {
        Company::destroy($id);

        return json_encode(['status' => true, 'message' => 'Company deleted successfully!']);
    }
}
