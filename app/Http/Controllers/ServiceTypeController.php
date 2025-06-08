<?php

namespace App\Http\Controllers;

use App\Models\ServiceType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Spatie\Permission\Traits\HasRoles;

class ServiceTypeController extends Controller
{
    use HasRoles;

    public function index()
    {
        $serviceTypes = ServiceType::query()
            ->when(!Auth::user()->hasRole('super_admin'), function ($query) {
                $query->where('service_provider_id', Auth::user()->service_provider_id);
            })
            ->get();

        return view('service-types.index', compact('serviceTypes'));
    }

    public function create()
    {
        return view('service-types.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $serviceType = new ServiceType($validated);
        $serviceType->service_provider_id = Auth::user()->service_provider_id;
        $serviceType->save();

        return redirect()->route('service-types.index')
            ->with('success', 'Service type created successfully.');
    }

    public function edit(ServiceType $serviceType)
    {
        return view('service-types.edit', compact('serviceType'));
    }

    public function update(Request $request, ServiceType $serviceType)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $serviceType->update($validated);

        return redirect()->route('service-types.index')
            ->with('success', 'Service type updated successfully.');
    }

    public function destroy(ServiceType $serviceType)
    {
        $serviceType->delete();

        return redirect()->route('service-types.index')
            ->with('success', 'Service type deleted successfully.');
    }
} 