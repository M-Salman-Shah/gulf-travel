<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    public function index()
    {
        return view('user.index');
    }

    public function userListing()
    {
        $users = User::with('serviceProvider')->get();
        return view('user.listing', ['users' => $users]);
    }

    public function edit($id)
    {
        // Get roles based on user's access level
        $query = Role::query();
        
        if (!auth()->user()->roles->contains('name', 'super_admin')) {
            // For non-super admin users, only show roles from their service provider
            // and exclude super_admin, provider_admin, and developer roles
            $query->whereNotIn('name', ['super_admin', 'provider_admin', 'developer'])
                  ->where('service_provider_id', auth()->user()->service_provider_id);
        }
        
        $roles = $query->orderBy('name')->get();
        
        $user = User::where('id', $id)->first();
        $userRoles = [];
        if ($id > 0) {
            foreach ($user->roles as $role) {
                $userRoles[] = $role->name;
            }
        }
        return view('user.edit', ["id" => $id ?? 0, "userRoles" => $userRoles, 'user' => $user, 'roles' => $roles]);
    }

    public function details($id)
    {
        $user = User::find($id);
        return view('user.details', ["id" => $id, 'user' => $user]);
    }

    public function update(Request $request, $id)
    {
        $email = User::where("email", $request->email)
            ->where("id", "!=", $id)
            ->first();
        if ($email) {
            $message = "this email already exist";
            return json_encode(['status' => true, 'message' => $message]);
        }

        // Check if user is trying to assign restricted roles
        if (!auth()->user()->roles->contains('name', 'super_admin')) {
            $restrictedRoles = ['super_admin', 'provider_admin', 'developer'];
            $requestedRoles = is_array($request->get('role')) ? $request->get('role') : [$request->get('role')];
            
            if (array_intersect($restrictedRoles, $requestedRoles)) {
                return json_encode(['status' => false, 'message' => 'You do not have permission to assign these roles']);
            }
        }

        $user = User::find($id);
        if (!$user) $user = new User();
        $user->name = $request->name;
        $user->email = $request->email;
        if ($request->password) {
            $user->password = hash::make($request->password);
        }
        $user->service_provider_id = auth()->user()->service_provider_id;
        $user->save();

        $user->syncRoles($request->get('role'));

        $message = $id ? 'User updated successfully!' : 'User added successfully!';
        return json_encode(['status' => true, 'message' => $message]);
    }

    public function destroy($id): string
    {
        try {
            User::destroy($id);
            return json_encode(['status' => true, 'message' => 'User deleted successfully!']);
        } catch (\Exception $e) {
            if (str_contains($e->getMessage(), 'foreign key constraint fails')) {
                return json_encode(['status' => false, 'message' => 'Cannot delete this user because they are assigned to one or more clients. Please reassign the clients to another user first.']);
            }
            return json_encode(['status' => false, 'message' => 'Error deleting user: ' . $e->getMessage()]);
        }
    }
}
