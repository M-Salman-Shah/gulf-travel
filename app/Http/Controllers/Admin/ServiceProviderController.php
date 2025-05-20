<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ServiceProvider;
use App\Models\User;

class ServiceProviderController extends Controller
{
    public function index()
    {
        $providers = ServiceProvider::with(['users' => function($query) {
            $query->withoutGlobalScope('provider');
        }])->get();
        return view('admin.service_providers.index', compact('providers'));
    }

    public function create()
    {
        $assignedUsers = collect(); // none yet
        $unassignedUsers = User::whereNull('service_provider_id')->get();

        return view('admin.service_providers.form', compact('unassignedUsers', 'assignedUsers'));
    }

    public function edit(ServiceProvider $service_provider)
    {
        $assignedUsers = $service_provider->users()->withoutGlobalScope('provider')->get();
        $unassignedUsers = User::withoutGlobalScope('provider')
            ->whereNull('service_provider_id')
            ->orWhere('service_provider_id', '!=', $service_provider->id)
            ->get();

        return view('admin.service_providers.form', compact('service_provider', 'assignedUsers', 'unassignedUsers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:service_providers,email',
            'logo' => 'nullable|image|max:2048',
            'user_ids' => 'nullable|array',
            'user_ids.*' => 'exists:users,id',
        ]);

        $data = $request->only('name', 'email');

        if ($request->hasFile('logo')) {
            $data['logo'] = $request->file('logo')->store('logos', 'public');
        }

        $provider = ServiceProvider::create($data);

        // Assign selected users to this provider
        if (!empty($request->user_ids)) {
            User::withoutGlobalScope('provider')
                ->whereIn('id', $request->user_ids)
                ->update([
                    'service_provider_id' => $provider->id
                ]);
        }

        return redirect()->route('service-providers.index')->with('success', 'Service Provider created successfully.');
    }

    public function update(Request $request, ServiceProvider $service_provider)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:service_providers,email,' . $service_provider->id,
            'logo' => 'nullable|image|max:2048',
            'user_ids' => 'nullable|array',
            'user_ids.*' => 'exists:users,id',
        ]);

        $data = $request->only('name', 'email');

        if ($request->hasFile('logo')) {
            $data['logo'] = $request->file('logo')->store('logos', 'public');
        }

        $service_provider->update($data);

        // Unassign users that are no longer selected
        User::withoutGlobalScope('provider')
            ->where('service_provider_id', $service_provider->id)
            ->whereNotIn('id', $request->user_ids ?? [])
            ->update(['service_provider_id' => null]);

        // Assign selected users to this provider
        if (!empty($request->user_ids)) {
            User::withoutGlobalScope('provider')
                ->whereIn('id', $request->user_ids)
                ->update([
                    'service_provider_id' => $service_provider->id
                ]);
        }

        return redirect()->route('service-providers.index')->with('success', 'Service Provider updated successfully.');
    }

    public function destroy(ServiceProvider $service_provider)
    {
        $service_provider->delete();
        return redirect()->route('service-providers.index')->with('success', 'Service Provider deleted successfully.');
    }
}
