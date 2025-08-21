<?php
declare(strict_types = 1);
namespace App\Http\Controllers;

use App\Models\Role;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Traits\HasRoles;

/**
 * Class RolesController
 *
 * @package   App\Http\Controllers
 *
 * @author    Faisal Shah <faisalshah4004@gmail.com>
 *
 * @copyright 2025 CodeFlexTech.com
 * @version   1.0
 */
class RolesController extends Controller
{
    use HasRoles;

    /**
     * Display a listing of the resource.
     *
     * @param \Illuminate\Http\Request $request
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function index(Request $request): View
    {
        $query = Role::orderBy('id', 'DESC');
        $roles = $query->paginate(10);

        return view('roles.index', compact('roles'))->with('i', ($request->input('page', 1) - 1) * 5);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function create(): View
    {
        $permissions = Permission::orderBy('name')->get();

        return view('roles.create', compact('permissions'));
    }

    /**
     * @param Request $request
     *
     * @throws \Illuminate\Validation\ValidationException
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request): RedirectResponse
    {
        $this->validate($request, [
            'name'       => 'required|unique:roles,name|not_in:super_admin',
            'permission' => 'required',
        ],              [
                            'name.not_in' => 'The role name "super_admin" is reserved and cannot be used.'
                        ]);
        $role = Role::create(['name' => $request->get('name')]);
        $role->syncPermissions($request->get('permission'));

        return redirect()->route('roles.index')->with('success', 'Role created successfully');
    }

    /**
     * @param Role $role
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function show(Role $role): View
    {
        $rolePermissions = $role->permissions;

        return view('roles.show', compact('role', 'rolePermissions'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param \App\Models\Role $role
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function edit(Role $role): View
    {
        $rolePermissions = $role->permissions->pluck('name')->toArray();
        $permissions     = Permission::orderBy('name')->get();

        return view('roles.edit', compact('role', 'rolePermissions', 'permissions'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param \App\Models\Role         $role
     * @param \Illuminate\Http\Request $request
     *
     * @throws \Illuminate\Validation\ValidationException
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Role $role, Request $request): RedirectResponse
    {
        if ($role->name === 'super_admin' && $request->get('name') !== 'super_admin') {
            return redirect()->route('roles.index')->with('error', 'The super_admin role is a system role and cannot be renamed.');
        }
        $this->validate($request, [
            'name'       => 'required',
            'permission' => 'required',
        ]);
        $role->update([
                          'name' => $request->get('name')
                      ]);
        $role->syncPermissions($request->get('permission'));

        return redirect()->route('roles.index')->with('success', 'Role updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param \App\Models\Role $role
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Role $role): RedirectResponse
    {
        if ($role->name === 'super_admin') {
            return redirect()->route('roles.index')->with('error', 'The super_admin role is a system role and cannot be deleted.');
        }
        $role->delete();

        return redirect()->route('roles.index')->with('success', 'Role deleted successfully');
    }
}
