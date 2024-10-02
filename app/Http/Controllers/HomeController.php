<?php

namespace App\Http\Controllers;

use App\Models\Client;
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

        $clients = Client::all();
        $pendingPassports =
        $pendingIDCards =
        $pendingImages =
        $pendingTourVisas =
        $pendingResidentVisas =
        $pendingMDs =
        $pendingSTs =
        $pendingLabourCards =
        $pendingMedicalIDs =
        $pendingEmiratesIDs =
        $pendingDegrees =
        $pendingVisaStampings =
            0 ;
        foreach ($clients as $client)
        {
            if (!$client->getAttribute("passport")){
                $pendingPassports++ ;
            }
            if (!$client->getAttribute("id_card_file")){
                $pendingIDCards++ ;
            }
            if (!$client->getAttribute("image")){
                $pendingImages++ ;
            }
            if (!$client->getAttribute("tour_visa")){
                $pendingTourVisas++ ;
            }
            if (!$client->getAttribute("resident_visa")){
                $pendingResidentVisas++ ;
            }
            if (!$client->getAttribute("md")){
                $pendingMDs++ ;
            }
            if (!$client->getAttribute("st")){
                $pendingSTs++ ;
            }
            if (!$client->getAttribute("labour_card")){
                $pendingLabourCards++ ;
            }
            if (!$client->getAttribute("medical_id")){
                $pendingMedicalIDs++ ;
            }
            if (!$client->getAttribute("emirates_id")){
                $pendingEmiratesIDs++ ;
            }
            if (!$client->getAttribute("degree")){
                $pendingDegrees++ ;
            }
            if (!$client->getAttribute("visa_stamping")){
                $pendingVisaStampings++ ;
            }
        }

        return view('home.index', compact('showWelcomeMessage','pendingPassports',
            'pendingIDCards','pendingImages','pendingTourVisas','pendingResidentVisas','pendingMDs','pendingSTs',
            'pendingLabourCards','pendingMedicalIDs','pendingEmiratesIDs','pendingDegrees','pendingVisaStampings'));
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
