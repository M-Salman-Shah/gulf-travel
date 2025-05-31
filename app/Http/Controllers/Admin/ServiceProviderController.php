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
        $users = User::withoutGlobalScope('provider')
            ->whereNull('service_provider_id')
            ->get();

        return view('admin.service_providers.form', compact('users'));
    }

    public function edit(ServiceProvider $service_provider)
    {
        $users = User::withoutGlobalScope('provider')->get();
        return view('admin.service_providers.form', compact('service_provider', 'users'));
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
            'assigned_user_ids' => 'nullable|array',
            'assigned_user_ids.*' => 'exists:users,id',
        ]);

        $data = $request->only('name', 'email');

        if ($request->hasFile('logo')) {
            $data['logo'] = $request->file('logo')->store('logos', 'public');
        }

        $service_provider->update($data);

        // Get all users that should be assigned to this provider
        $usersToAssign = array_merge(
            $request->user_ids ?? [], // New users to assign
            $request->assigned_user_ids ?? [] // Currently assigned users that should stay assigned
        );

        // Unassign all users from this provider first
        User::withoutGlobalScope('provider')
            ->where('service_provider_id', $service_provider->id)
            ->update(['service_provider_id' => null]);

        // Assign the selected users
        if (!empty($usersToAssign)) {
            User::withoutGlobalScope('provider')
                ->whereIn('id', $usersToAssign)
                ->update([
                    'service_provider_id' => $service_provider->id
                ]);
        }

        return redirect()->route('service-providers.index')->with('success', 'Service Provider updated successfully.');
    }

    public function destroy(ServiceProvider $service_provider)
    {
        try {
            $service_provider->delete();
            return redirect()->route('service-providers.index')->with('success', 'Service Provider deleted successfully.');
        } catch (\Illuminate\Database\QueryException $e) {
            if ($e->getCode() == 23000) { // Integrity constraint violation
                return response()->json([
                    'message' => 'Cannot delete this service provider because it has Assigned Users. Please reassign or delete the Assigned Users first.'
                ], 409);
            }
            return response()->json([
                'message' => 'An error occurred while deleting the service provider. Please try again.'
            ], 500);
        }
    }
}
