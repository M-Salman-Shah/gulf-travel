<?php
declare(strict_types = 1);
namespace App\Http\Controllers;

use App\Models\Documents\DashboardSection;
use App\Models\ServiceType;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/**
 * Class DashboardSectionController
 *
 * @package   App\Http\Controllers
 *
 * @author    Faisal Shah <faisalshah4004@gmail.com>
 *
 * @copyright 2025 CodeFlexTech.com
 * @version   1.0
 */
class DashboardSectionController extends Controller
{
    /**
     * Function create
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function create(): View
    {
        $serviceTypes = ServiceType::all();

        return view('dashboard-sections.create', compact('serviceTypes'));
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
                               'name'             => 'required|string|max:255',
                               'sort_order'       => 'nullable|integer',
                               'service_type_ids' => 'array',
                           ]);
        $section = DashboardSection::create([
                                                'name'        => $request->name,
                                                'sort_order'  => $request->sort_order,
                                                'traveler_id' => auth()->user()->traveler_id
                                            ]);
        $section->serviceTypes()->sync($request->service_type_ids ?? []);

        return redirect()->route('required-documents.index')->with('success', 'Section created successfully.');
    }

    /**
     * Function edit
     *
     * @param \App\Models\Documents\DashboardSection $dashboardSection
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function edit(DashboardSection $dashboardSection): View
    {
        $serviceTypes = ServiceType::all();
        $selectedIds  = $dashboardSection->serviceTypes->pluck('id')->toArray();

        return view('dashboard-sections.edit', compact('dashboardSection', 'serviceTypes', 'selectedIds'));
    }

    /**
     * Function update
     *
     * @param \Illuminate\Http\Request               $request
     * @param \App\Models\Documents\DashboardSection $dashboardSection
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, DashboardSection $dashboardSection): RedirectResponse
    {
        $request->validate([
                               'name'             => 'required|string|max:255',
                               'sort_order'       => 'nullable|integer',
                               'service_type_ids' => 'array',
                           ]);
        $dashboardSection->update([
                                      'name'       => $request->name,
                                      'sort_order' => $request->sort_order
                                  ]);
        $dashboardSection->serviceTypes()->sync($request->service_type_ids ?? []);

        return redirect()->route('required-documents.index')->with('success', 'Section updated successfully.');
    }

    /**
     * Function destroy
     *
     * @param \App\Models\Documents\DashboardSection $dashboardSection
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(DashboardSection $dashboardSection): RedirectResponse
    {
        $dashboardSection->delete();

        return redirect()->route('required-documents.index')->with('success', 'Section deleted successfully.');
    }
}
