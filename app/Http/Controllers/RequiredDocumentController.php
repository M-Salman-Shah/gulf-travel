<?php
declare(strict_types = 1);
namespace App\Http\Controllers;

use App\Models\Documents\DashboardSection;
use App\Models\Documents\RequiredDocument;
use App\Models\ServiceType;
use App\Models\Traveler;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/**
 * Class RequiredDocumentController
 *
 * @package   App\Http\Controllers
 *
 * @author    Faisal Shah <faisalshah4004@gmail.com>
 *
 * @copyright 2025 CodeFlexTech.com
 * @version   1.0
 */
class RequiredDocumentController extends Controller
{
    /**
     * Function index
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function index(): View
    {
        $requiredDocuments = RequiredDocument::with(['serviceType', 'traveler', 'dashboardSection'])->get();

        return view('required-documents.index', compact('requiredDocuments'));
    }

    /**
     * Function create
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function create(): View
    {
        $serviceTypes      = ServiceType::all();
        $travelers         = Traveler::all();
        $dashboardSections = DashboardSection::all();

        return view('required-documents.create', compact('serviceTypes', 'travelers', 'dashboardSections'));
    }

    /**
     * Function store
     *
     * @param \Illuminate\Http\Request $request
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
                               'name'                 => 'required|string|max:255',
                               'service_type_id'      => 'nullable|exists:service_types,id',
                               'dashboard_section_id' => 'nullable|exists:dashboard_sections,id',
                               'sort_order'           => 'nullable|integer',
                           ]);
        $requestData                = $request->all();
        $requestData['traveler_id'] = auth()->user()->traveler_id; // 🔐 Ensure tenant separation
        RequiredDocument::create($requestData);

        return redirect()->route('required-documents.index')->with('message', 'Required Document created successfully!');
    }

    /**
     * Function edit
     *
     * @param \App\Models\Documents\RequiredDocument $requiredDocument
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function edit(RequiredDocument $requiredDocument): View
    {
        $serviceTypes      = ServiceType::all();
        $travelers         = Traveler::all();
        $dashboardSections = DashboardSection::all();

        return view('required-documents.edit', compact('requiredDocument', 'serviceTypes', 'travelers', 'dashboardSections'));
    }

    /**
     * Function update
     *
     * @param \Illuminate\Http\Request               $request
     * @param \App\Models\Documents\RequiredDocument $requiredDocument
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, RequiredDocument $requiredDocument): RedirectResponse
    {
        $request->validate([
                               'name'                 => 'required|string|max:255',
                               'service_type_id'      => 'nullable|exists:service_types,id',
                               'dashboard_section_id' => 'nullable|exists:dashboard_sections,id',
                               'sort_order'           => 'nullable|integer',
                           ]);
        $requiredDocument->update($request->all());

        return redirect()->route('required-documents.index')->with('message', 'Required Document updated successfully!');
    }

    /**
     * Function destroy
     *
     * @param \App\Models\Documents\RequiredDocument $requiredDocument
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(RequiredDocument $requiredDocument): RedirectResponse
    {
        $requiredDocument->delete();

        return redirect()->route('required-documents.index')->with('message', 'Required Document deleted successfully!');
    }
}
