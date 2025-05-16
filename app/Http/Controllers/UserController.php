<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    public function index()
    {
        return view('user.index');
    }

    public function userListing()
    {
        $users = User::get();
        return view('user.listing', ['users' => $users]);
    }

    public function edit($id)
    {
        $roles = Role::all();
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
        $user = User::find($id);
        if (!$user) $user = new  User();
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
        User::destroy($id);
        return json_encode(['status' => true, 'message' => 'User deleted successfully!']);
    }
}
