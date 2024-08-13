<?php

namespace App\Http\Controllers;

use App\Models\Permission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PermissionController extends Controller
{
    public function index()
    {
        if (Auth::check()) {
            // The user is logged in
            $user = Auth::user();
            return view('permission.index');
        } else {
            // The user is not logged in
            return redirect('/login');
        }
    }
    public function permissionListing()
    {
        $permissions = Permission::all();
        return view('permission.listing', ['permissions' => $permissions]);
    }

    public function edit($id)
    {
        $permission = Permission::where('id', $id)->first();
        return view('permission.edit', ["id"=>$id,'permission' => $permission]);
    }

    public function details($id)
    {
        $permission = Permission::find($id);
        return view('permission.details', ["id"=>$id,'permission' => $permission]);
    }

    public function update(Request $request, $id)
    {
        $permission = Permission::find($id);
        if (!$permission) $permission = new  Permission();

        $permission->permission = $request->permission;
        $permission->save();

        $message = $id?'Permission updated successfully!':'Permission added successfully!';
        return json_encode(['status'=>true,'message' => $message]);
    }

    public function destroy($id): string
    {
        Permission::destroy($id);
        return json_encode(['status'=>true,'message' => 'Permission deleted successfully!']);
    }
}
