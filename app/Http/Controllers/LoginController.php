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

    function check(Request $request)
    {
        if (Auth::attempt(['email'=>$request->email, 'password'=>$request->password])) {
            $request->session()->regenerate();
            return view('home.index');
        }
        Auth::attempt(['email'=>$request->email, 'password'=>$request->password]);
        $request->session()->regenerate();
        return view('home.index');
        return redirect('/login');

    }
    public function logout()
    {
        Auth::logout();
        return redirect('/login');
    }
}
