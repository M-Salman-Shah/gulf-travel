<?php

namespace App\Http\Controllers;

use App\Models\TravelAgency;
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
        $p = new TravelAgency;
        $p->name = $request->get("name");
        $p->traveler_id = auth()->user()->traveler_id;
        $p->save();
        return json_encode(['status'=>true,'message' => 'New agency Created successfully!']);
    }

    public function listing()
    {
        $agencies = TravelAgency::all();
        return view('travel-agency.listing', ['agencies' => $agencies]);
    }

    public function edit($id)
    {
        $agency = TravelAgency::where('id', $id)->first();
        return view('travel-agency.edit', ['agency' => $agency]);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required',
        ]);
        $p = TravelAgency::where('id', $id)->first();
        $p->name = $request->name;
        $p->traveler_id = auth()->user()->traveler_id;
        $p->save();

        return json_encode(['status'=>true,'message' => 'agency updated successfully!']);
    }

    public function destroy($id): string
    {
        TravelAgency::destroy($id);
        return json_encode(['status'=>true,'message' => 'agency deleted successfully!']);
    }

}
//    public function destroy($id)
//    {
//        try {
//            $deleted = TravelAgency::destroy($id);
//
//            if (!$deleted) {
//                return response()->json([
//                    'status' => false,
//                    'message' => 'Travel agency not found or could not be deleted.'
//                ], 404);
//            }
//
//            return response()->json([
//                'status' => true,
//                'message' => 'Travel agency deleted successfully!'
//            ]);
//        } catch (\Exception $e) {
//            return response()->json([
//                'status' => false,
//                'message' => $e->getMessage()
//            ], 500);
//        }
//    }
//
