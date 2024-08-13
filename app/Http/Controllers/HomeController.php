<?php

namespace App\Http\Controllers;

use App\Models\Partner;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(){
        //dd(config('constants.msg1'));
        return view('home.index');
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
