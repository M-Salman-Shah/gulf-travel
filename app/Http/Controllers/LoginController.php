<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    function index(){
//        $user = new  User();
//        $user->name = "abc";
//        $user->email = "ab@gmail.com";
//        $user->password = hash::make( "ab@gmail.com" );
//        $user->save();
        return view("login.index");
    }

    function login(Request $request)
    {
        if (Auth::attempt(['email'=>$request->email, 'password'=>$request->password])) {
            $request->session()->regenerate();

            // Set a session variable to indicate first login
            $request->session()->put('welcome_message_shown', false);

            return redirect('/');
        }
        // If login fails, redirect back with an error message
        return back()->withErrors([
            'invalid' => 'The provided credentials do not match our records.',
        ])->withInput($request->only('email'));  // Keep the email input so the user doesn't have to re-enter it

       // return redirect('/login');
    }
    public function logout()
    {
        Auth::logout();
        return redirect('/login');
    }
}
