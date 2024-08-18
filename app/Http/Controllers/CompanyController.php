<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Company_Partners;
use App\Models\Partner;
use Illuminate\Auth\Events\Validated;
use Illuminate\Http\Request;
use PharIo\Manifest\Extension;

class CompanyController extends Controller
{
    public function index()
    {
        return view('company.index');
    }
    public function companyListing()
    {
        $company = Company::with("partners")->get();
        return view('company.listing', ['companies' => $company]);
    }

    public function   edit($id)
    {
        $company = Company::where('id', $id)->first();
        $partnerIds = [];
        if ($id){
            $partnerIds = $company->partners->pluck('id')->toArray();
        }
        $partners = Partner::all();
        return view('company.edit', ["id"=>$id,'company' => $company,"partners"=>$partners,"partnerIds"=>$partnerIds]);
    }

    public function update(Request $request, $id)
    {
        $partners = $request->partners??[];
        $company = Company::find($id);
        if (!$company) $company = new  Company();
        if ($request->hasFile('license')) {
            $licenseExtension = $request->file('license')->getClientOriginalExtension();
            $randomNumber = str_pad(rand(0, 99999), 5, '0', STR_PAD_LEFT);
            $license = time().$randomNumber.'.' . $licenseExtension;
            $request->file('license')->move(public_path('uploads/cnic/'), $license);
            $company->license = 'cnic/'.$license;
        }
        if ($request->hasFile('establishment_card')) {
            $establishmentCardExtension = $request->file('establishment_card')->getClientOriginalExtension();
            $randomNumber = str_pad(rand(0, 99999), 5, '0', STR_PAD_LEFT);
            $establishmentCard = time().$randomNumber.'.' . $establishmentCardExtension;
            $request->file('establishment_card')->move(public_path('uploads'), $establishmentCard);
            $company->establishment_card = $establishmentCard;
        }
        $company->name = $request->name;
        $company->email = $request->email;
        $company->contact = $request->contact;
        $company->save();
        //attach companies
        $company->partners()->sync($partners);
        $message = $id?'Company updated successfully!':'Company added successfully!';
        return json_encode(['status'=>true,'message' => $message]);
    }

    public function destroy($id): string
    {
        Company::destroy($id);
        return json_encode(['status'=>true,'message' => 'Company deleted successfully!']);
    }
}
