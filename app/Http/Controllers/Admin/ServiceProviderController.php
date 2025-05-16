<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ServiceProvider;

class ServiceProviderController extends Controller
{
    public function index()
    {
        $providers = ServiceProvider::all();
        return view('admin.service_providers.index', compact('providers'));
    }

    public function create()
    {
        return view('admin.service_providers.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:service_providers,email',
            'logo' => 'nullable|image|max:2048',
        ]);

        $data = $request->only('name', 'email');

        if ($request->hasFile('logo')) {
            $filename = $request->file('logo')->store('logos', 'public');
            $data['logo'] = $filename;
        }

        ServiceProvider::create($data);

        return redirect()->route('service-providers.index')->with('success', 'Service Provider created successfully.');
    }

    public function edit(ServiceProvider $service_provider)
    {
        return view('admin.service_providers.edit', compact('service_provider'));
    }

    public function update(Request $request, ServiceProvider $service_provider)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:service_providers,email,' . $service_provider->id,
            'logo' => 'nullable|image|max:2048',
        ]);

        $data = $request->only('name', 'email');

        if ($request->hasFile('logo')) {
            $filename = $request->file('logo')->store('logos', 'public');
            $data['logo'] = $filename;
        }

        $service_provider->update($data);

        return redirect()->route('service-providers.index')->with('success', 'Service Provider updated successfully.');
    }

    public function destroy(ServiceProvider $service_provider)
    {
        $service_provider->delete();
        return redirect()->route('service-providers.index')->with('success', 'Service Provider deleted successfully.');
    }
}
