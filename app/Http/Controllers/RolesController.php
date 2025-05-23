<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Route;
use Spatie\Permission\Models\Permission;

class RolesController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    function __construct()
    {

    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View|\Illuminate\Foundation\Application
     */
    public function index(Request $request)
    {
        $query = Role::orderBy('id', 'DESC');

        // Only allow super_admin to see provider_admin and super_admin roles
        if (!auth()->user()->hasRole('super_admin')) {
            $query->whereNotIn('name', ['super_admin', 'provider_admin', 'developer']);
        }

        // Filter roles by service provider
        if (!auth()->user()->hasRole('super_admin')) {
            $query->where('service_provider_id', auth()->user()->service_provider_id);
        }

        $roles = $query->paginate(10);

        return view('roles.index', compact('roles'))
            ->with('i', ($request->input('page', 1) - 1) * 5);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View|\Illuminate\Foundation\Application
     */
    public function create()
    {
        $permissions = Permission::get();
        return view('roles.create', compact('permissions'));
    }

    /**
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     * @throws \Illuminate\Validation\ValidationException
     */

    public function store(Request $request)
    {
        $this->validate($request, [
            'name' => 'required|unique:roles,name',
            'permission' => 'required',
        ]);

        $role = Role::create([
            'name' => $request->get('name'),
            'service_provider_id' => auth()->user()->service_provider_id // 🔐 Ensure tenant separation
        ]);
        $role->syncPermissions($request->get('permission'));

        return redirect()->route('roles.index')
            ->with('success', 'Role created successfully');
    }

    /**
     * @param Role $role
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View|\Illuminate\Foundation\Application
     */

    public function show(Role $role)
    {
        // Check if user has access to this role
        if (!auth()->user()->hasRole('super_admin') && $role->service_provider_id !== auth()->user()->service_provider_id) {
            abort(403, 'Unauthorized action.');
        }

        $role = $role;
        $rolePermissions = $role->permissions;

        return view('roles.show', compact('role', 'rolePermissions'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View|\Illuminate\Foundation\Application
     */
    public function edit(Role $role)
    {
        // Check if user has access to this role
        if (!auth()->user()->hasRole('super_admin') && $role->service_provider_id !== auth()->user()->service_provider_id) {
            abort(403, 'Unauthorized action.');
        }

        $role = $role;
        $rolePermissions = $role->permissions->pluck('name')->toArray();
        $permissions = Permission::get();

        return view('roles.edit', compact('role', 'rolePermissions', 'permissions'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Role $role, Request $request)
    {
        // Check if user has access to this role
        if (!auth()->user()->hasRole('super_admin') && $role->service_provider_id !== auth()->user()->service_provider_id) {
            abort(403, 'Unauthorized action.');
        }

        $this->validate($request, [
            'name' => 'required',
            'permission' => 'required',
        ]);

        $role->update([
            'name' => $request->get('name'),
            'service_provider_id' => auth()->user()->service_provider_id // 🔐 Ensure tenant separation
        ]);

        $role->syncPermissions($request->get('permission'));

        return redirect()->route('roles.index')
            ->with('success', 'Role updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Role $role)
    {
        // Check if user has access to this role
        if (!auth()->user()->hasRole('super_admin') && $role->service_provider_id !== auth()->user()->service_provider_id) {
            abort(403, 'Unauthorized action.');
        }

        $role->delete();

        return redirect()->route('roles.index')
            ->with('success', 'Role deleted successfully');
    }
}
