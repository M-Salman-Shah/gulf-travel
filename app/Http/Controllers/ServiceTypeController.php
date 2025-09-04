<?php
declare(strict_types = 1);
namespace App\Http\Controllers;

use App\Models\ServiceType;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Spatie\Permission\Traits\HasRoles;

/**
 * Class ServiceTypeController
 *
 * @package   App\Http\Controllers
 *
 * @author    Faisal Shah <faisalshah4004@gmail.com>
 *
 * @copyright 2025 CodeFlexTech.com
 * @version   1.0
 */
class ServiceTypeController extends Controller
{
    use HasRoles;

    /**
     * Function index
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function index():  View
    {
        $serviceTypes = ServiceType::query()
            ->when(!Auth::user()->hasRole('super_admin'), function ($query) {
                $query->where('traveler_id', Auth::user()->traveler_id);
            })
            ->get();

        return view('service-types.index', compact('serviceTypes'));
    }

    /**
     * Function create
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function create():  View
    {
        return view('service-types.create');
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
        $validated = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $serviceType = new ServiceType($validated);
        $serviceType->traveler_id = Auth::user()->traveler_id;
        $serviceType->save();

        return redirect()->route('service-types.index')
            ->with('success', 'Service type created successfully.');
    }

    /**
     * Function edit
     *
     * @param \App\Models\ServiceType $serviceType
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function edit(ServiceType $serviceType):  View
    {
        return view('service-types.edit', compact('serviceType'));
    }

    /**
     * Function update
     *
     * @param \Illuminate\Http\Request $request
     * @param \App\Models\ServiceType  $serviceType
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, ServiceType $serviceType): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $serviceType->update($validated);

        return redirect()->route('service-types.index')
            ->with('success', 'Service type updated successfully.');
    }

    /**
     * Function destroy
     *
     * @param \App\Models\ServiceType $serviceType
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(ServiceType $serviceType): RedirectResponse
    {
        $serviceType->delete();

        return redirect()->route('service-types.index')
            ->with('success', 'Service type deleted successfully.');
    }
}
