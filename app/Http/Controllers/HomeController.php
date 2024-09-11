<?php

namespace App\Http\Controllers;

use App\Models\Partner;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request){

        // Check if the welcome message has been shown
        $welcomeMessage = $request->session()->get('welcome_message_shown', false);

        // If not shown, set it to true
        if (!$welcomeMessage) {
            $request->session()->put('welcome_message_shown', true);
            $showWelcomeMessage = true;
        } else {
            $showWelcomeMessage = false;
        }

        return view('home.index', compact('showWelcomeMessage'));
        //dd(config('constants.msg1'));
        //return view('home.index');
    }
    public function abc(){
        echo "hello ABC ";
    }
    public function abcd(){
        echo "hello ABCD ";
    }
    public function java(){
        $partners = Partner::all() ;
        return view('java',['partners'=> $partners]);
    }

}
