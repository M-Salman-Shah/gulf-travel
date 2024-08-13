<?php

namespace App\Http\Controllers;

use App\Models\Roll;
use Illuminate\Http\Request;

class RollController extends Controller
{
    public function index()
    {
        return view('roll.index');
    }
    public function listing()
    {
        $rolls = Roll::all();
        return view('roll.listing', ['rolls' => $rolls]);
    }

    public function edit($id)
    {
        $roll = Roll::where('id', $id)->first();
        return view('roll.edit', ["id"=>$id,'roll' => $roll]);
    }

    public function details($id)
    {
        $roll = Roll::find($id);
        return view('roll.details', ["id"=>$id,'roll' => $roll]);
    }

    public function update(Request $request, $id)
    {
        $roll = Roll::find($id);
        if (!$roll) $roll = new  Roll();

        $roll->roll = $request->roll;
        $roll->save();

        $message = $id?'Roll updated successfully!':'Roll added successfully!';
        return json_encode(['status'=>true,'message' => $message]);
    }

    public function destroy($id): string
    {
        Roll::destroy($id);
        return json_encode(['status'=>true,'message' => 'Roll deleted successfully!']);
    }
}
