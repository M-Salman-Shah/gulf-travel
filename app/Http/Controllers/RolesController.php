<?php
declare(strict_types = 1);
namespace App\Http\Controllers;

use App\Models\Role;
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
     * Check if user is super_admin or has access to the role
     */
    private function checkRoleAccess(?Role $role = null)
    {
        $isSuperAdmin = auth()->user()->roles->contains('name', 'super_admin');

        if (!$isSuperAdmin) {
            if ($role && $role->traveler_id !== auth()->user()->traveler_id) {
                abort(403, 'Unauthorized action.');
            }
            return false;
        }

        return true;
    }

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
        $query = Role::with('traveler')->orderBy('id', 'DESC');

        // Only allow super_admin to see provider_admin and super_admin roles
        if (!$this->checkRoleAccess()) {
            $query->whereNotIn('name', ['super_admin', 'provider_admin', 'developer'])
                  ->where('traveler_id', auth()->user()->traveler_id);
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
        $permissions = Permission::orderBy('name')->get();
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
            'name' => 'required|unique:roles,name|not_in:super_admin',
            'permission' => 'required',
        ], [
            'name.not_in' => 'The role name "super_admin" is reserved and cannot be used.'
        ]);

        $role = Role::create([
            'name' => $request->get('name'),
            'traveler_id' => auth()->user()->traveler_id // 🔐 Ensure tenant separation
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
        $this->checkRoleAccess($role);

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
        $this->checkRoleAccess($role);

        $rolePermissions = $role->permissions->pluck('name')->toArray();
        $permissions = Permission::orderBy('name')->get();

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
        $this->checkRoleAccess($role);

        // Prevent renaming super_admin role
        if ($role->name === 'super_admin' && $request->get('name') !== 'super_admin') {
            return redirect()->route('roles.index')
                ->with('error', 'The super_admin role is a system role and cannot be renamed.');
        }

        $this->validate($request, [
            'name' => 'required',
            'permission' => 'required',
        ]);

        $role->update([
            'name' => $request->get('name'),
            'traveler_id' => auth()->user()->traveler_id // 🔐 Ensure tenant separation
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
        $this->checkRoleAccess($role);

        // Prevent deleting super_admin role
        if ($role->name === 'super_admin') {
            return redirect()->route('roles.index')
                ->with('error', 'The super_admin role is a system role and cannot be deleted.');
        }

        $role->delete();

        return redirect()->route('roles.index')
            ->with('success', 'Role deleted successfully');
    }
}
