<?php

namespace App\Http\Controllers;

use App\Models\Partner;
use Illuminate\Http\Request;

class PartnerController extends Controller
{
    public function index()
    {
        return view('Partner.index');
    }

    public function create()
    {

        return view('Partner.create');
    }

    public function checkEmail(Request $request)
    {
        $exists = Partner::where('email', $request->email)->exists();

        return response()->json(['exists' => $exists]);
    }

    public function store(Request $request)
    {
        $exists = Partner::where('email', $request->email)->exists();
        if ($exists) {
            return response()->json(['exists' => $exists]);
        }

        $email = Partner::where("email" ,$request->email)
            ->first();
        if ($email) {
            $message = "This email already exist!";
            return json_encode(['status' => true, 'message' => $message]);
        }

        $request->validate([
            'name' => 'required',
            'email' => 'required',
            'address' => 'required',
            'contact' => 'required',
        ]);
        $p = new Partner;
        $p->name = $request->get("name");
        $p->email = $request->email;
        $p->address = $request->address;
        $p->contact = $request->contact;
        $p->save();
        return json_encode(['status'=>true,'message' => 'New Partner Created successfully!']);
    }

    public function listing()
    {
        $partner = Partner::all();
        return view('Partner.listing', ['partners' => $partner]);
    }

    public function edit($id)
    {
        $partner = Partner::where('id', $id)->first();
        return view('Partner.edit', ['partner' => $partner]);
    }

    public function update(Request $request, $id)
    {
        $email = Partner::where("email" ,$request->email)
            ->where("id" ,"!=", $id)
            ->first();
        if ($email) {
            $message = "This email already exist!";
            return json_encode(['status' => true, 'message' => $message]);
        }
        $request->validate([
            'name' => 'required',
            'email' => 'required',
            'address' => 'required',
            'contact' => 'required',
        ]);
        $p = Partner::where('id', $id)->first();
        $p->name = $request->name;
        $p->email = $request->email;
        $p->address = $request->address;
        $p->contact = $request->contact;
        $p->save();

        return json_encode(['status'=>true,'message' => 'Partner updated successfully!']);
        //return redirect("/partner/show");
        //return redirect()->route('partner-listing');
        //redirect("/partner/show")->withsuccess('Partner Information Updated !!!!');
        // return back()->withsuccess('Partner Information Updated !!!!');
    }

    public function destroy($id): string
    {
        Partner::destroy($id);
        return json_encode(['status'=>true,'message' => 'Partner deleted successfully!']);
    }

}
