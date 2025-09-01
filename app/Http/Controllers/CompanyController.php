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
    /**
     * Function index
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function index(): View
    {
        return view('company.index');
    }

    /**
     * Function companyListing
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function companyListing(): View
    {
        $company = Company::with('partners')->get();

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

        return view('company.edit', ['id' => $id, 'company' => $company, 'partners' => $partners, 'partnerIds' => $partnerIds]);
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
            ['title' => 'License', 'column' => 'license', 'file' => $company->license],
            ['title' => 'Establishment Card', 'column' => 'establishment_card', 'file' => $company->establishment_card],
            ['title' => 'EJARI', 'column' => 'EJARI', 'file' => $company->EJARI],
            ['title' => 'MEMORANDUM', 'column' => 'MEMORANDUM', 'file' => $company->MEMORANDUM],
            ['title' => 'LOCAL PASSPORT', 'column' => 'Local_Passport', 'file' => $company->Local_Passport],
            ['title' => 'LOCAL ID', 'column' => 'Local_ID', 'file' => $company->Local_ID],
            ['title' => 'PARTNER PASSPORT', 'column' => 'Partner_Passport', 'file' => $company->Partner_Passport],
            ['title' => 'PARTNER ID', 'column' => 'Partner_ID', 'file' => $company->Partner_ID],
            ['title' => 'PARTNER PASSPORT 2', 'column' => 'Partner_Passport_2', 'file' => $company->Partner_Passport_2],
            ['title' => 'PARTNER ID 2', 'column' => 'Partner_ID_2', 'file' => $company->Partner_ID_2],
        ];

        return view('company.details', ['id' => $id, 'company' => $company, 'documents' => $documents]);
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
            $company = new Company();
        }
        $fileFields = [
            'license'           => 'license',
            'establishment_card'=> 'establishment_card',
            'EJARI'             => 'EJARI',
            'MEMORANDUM'        => 'MEMORANDUM',
            'LocalPassport'     => 'Local_Passport',
            'LocalID'           => 'Local_ID',
            'PartnerPassport'   => 'Partner_Passport',
            'PartnerID'         => 'Partner_ID',
            'PartnerPassport2'  => 'Partner_Passport_2',
            'PartnerID2'        => 'Partner_ID_2',
        ];

        foreach ($fileFields as $inputName => $dbColumn) {
            if ($request->hasFile($inputName)) {
                $company->$dbColumn = uploadFile(
                    $request->file($inputName),
                    $company->$dbColumn ?? null
                );
            }
        }
        $company->name        = $request->string('name');
        $company->email       = $request->string('email');
        $company->contact     = $request->integer('contact');
        $company->traveler_id = auth()->user()->traveler_id; // 🔐 Ensure tenant separation
        $company->save();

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
    public function fileUpload(Request $request, int $id): Application | Redirector | RedirectResponse | \Illuminate\Contracts\Foundation\Application
    {
        $company = Company::find($id);
        if ($request->hasFile('file')) {
            $column = $request->input('column_name');
            $newPath = uploadFile($request->file('file'), $company->{$column});

            $company->setAttribute($column, $newPath);
            $company->save();

            $message = 'File updated successfully!';
        } else {
            $message = 'File is not Uploaded';
        }

        return redirect('/company')->with(['message' => $message]);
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
        Company::destroy($id);

        return json_encode(['status' => true, 'message' => 'Company deleted successfully!']);
    }
}
