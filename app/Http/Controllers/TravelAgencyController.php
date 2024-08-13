<?php

namespace App\Http\Controllers;

use App\Models\travel_agency;
use Illuminate\Http\Request;

class TravelAgencyController extends Controller
{
    public function index()
    {
        return view('travel-agency.index');
    }

    public function create()
    {
        return view('travel-agency.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
        ]);
        $p = new travel_agency;
        $p->name = $request->get("name");
        $p->save();
        return json_encode(['status'=>true,'message' => 'New agency Created successfully!']);
    }

    public function listing()
    {
        $agencies = Travel_agency::all();
        return view('travel-agency.listing', ['agencies' => $agencies]);
    }

    public function edit($id)
    {
        $agency = travel_agency::where('id', $id)->first();
        return view('travel-agency.edit', ['agency' => $agency]);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required',
        ]);
        $p = travel_agency::where('id', $id)->first();
        $p->name = $request->name;
        $p->save();

        return json_encode(['status'=>true,'message' => 'agency updated successfully!']);
        //return redirect("/agency/show");
        //return redirect()->route('agency-listing');
        //redirect("/agency/show")->withsuccess('agency Information Updated !!!!');
        // return back()->withsuccess('agency Information Updated !!!!');
    }

    public function destroy($id): string
    {
        travel_agency::destroy($id);
        return json_encode(['status'=>true,'message' => 'agency deleted successfully!']);
    }

}
