<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    function index(){
        return view("login.index");
    }

    function check(Request $request)
    {
        if (Auth::attempt(['email'=>$request->email, 'password'=>$request->password])) {
            $request->session()->regenerate();
            return view('home.index');

        }
//        return view('home.index');
        return redirect('/login');

    }
    public function logout()
    {
        Auth::logout();
        return redirect('/login');
    }
}
