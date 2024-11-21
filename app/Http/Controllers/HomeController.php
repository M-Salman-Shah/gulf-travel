<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Invoice;
use App\Models\Partner;
use App\Models\Payment;
use Carbon\Carbon;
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
        $TotalPayments = Invoice::sum("total_amount");
        $TotalReceived = Payment::sum("amount");
        $totalDue = $TotalPayments - $TotalReceived;

        $currentDate = Carbon::now();
        $sevenDaysLater = Carbon::now()->addDays(4);
        $expiringClientsVisa = Client::whereBetween('visa_expiry_date', [$currentDate->toDateString(), $sevenDaysLater->toDateString()])->count();

        $expiredClientsVisa = Client::where('visa_expiry_date', "<" , $currentDate->toDateString())->count();

        $cards = [
            ["title" => "Total Clients", "count" => Client::count(),"bgColor"=>"#f8e1b4"],
            ["title" => "Total Payments", "count" =>$TotalPayments ,"bgColor"=>"#ffe4b3"],
            ["title" => "Received payment", "count" => $TotalReceived,"bgColor"=>"#fff3e0"],
            ["title" => "Total Due Payment", "count" => $totalDue,"bgColor"=>"#fce1a7"],

            ["title" => "Expired Visa", "count" =>$expiredClientsVisa ,"bgColor"=>"#f37e7e"],
            ["title" => "Near to Expiry Visa", "count" =>$expiringClientsVisa ,"bgColor"=>"#f37e7e"],

            ["title" => "Pending Passport", "count" => Client::whereNull('passport_file')->count(),"bgColor"=>"#ffadad"],
            ["title" => "Pending ID Card", "count" => Client::whereNull('id_card_file')->count(),"bgColor"=>"#ffd6a5"],
            ["title" => "Pending Images", "count" => Client::whereNull('image')->count(),"bgColor"=>"#fdffb6"],
//            Pending cancellation paper or visa

            ["title" => "Pending MOL (MB)", "count" => Client::whereNull('md')->count(),"bgColor"=>"#a0c4ff"],
            ["title" => "Pending Offer letter ( ST )", "count" => Client::whereNull('st')->count(),"bgColor"=>"#bdb2ff"],
            ["title" => "Pending Labour Cards", "count" => Client::whereNull('labour_card')->count(),"bgColor"=>"#ffc6ff"],
            ["title" => "Pending Visas", "count" => Client::whereNull('resident_visa')->count(),"bgColor"=>"#9bf6ff"],
            ["title" => "Pending Change status ", "count" => Client::whereNull('visa_change_status')->count(),"bgColor"=>"#9b16ff"],
//            Pending Change status

            ["title" => "Pending Medical", "count" => Client::whereNull('medical_id')->count(),"bgColor"=>"#fffffc"],
//            Pending Biometrics

            ["title" => "Pending Stamping", "count" => Client::whereNull('visa_stamping')->count(),"bgColor"=>"#dcedc1"],

            ["title" => "Pending Tour Visas", "count" => Client::whereNull('tour_visa')->count(),"bgColor"=>"#caffbf"],
            ["title" => "Pending Emirates IDs", "count" => Client::whereNull('emirates_id')->count(),"bgColor"=>"#fdfd96"],
            ["title" => "Pending Degrees", "count" => Client::whereNull('degree')->count(),"bgColor"=>"#ffb6b9"],
        ];

        return view('home.index', compact('showWelcomeMessage','cards'));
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
