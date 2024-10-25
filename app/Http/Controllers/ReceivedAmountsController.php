<?php

namespace App\Http\Controllers;

use App\Models\ReceivedAmounts;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class ReceivedAmountsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $receivedAmounts = ReceivedAmounts::all();
        return view("receivedAmounts.index" , ['receivedAmounts' => $receivedAmounts]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create() : View
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(ReceivedAmounts $receivedAmounts)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Request $request)
    {
        $receivedAmount = ReceivedAmounts::find($request->id);
        return view('receivedAmounts.edit',['receivedAmount' => $receivedAmount]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $receivedAmount = ReceivedAmounts::find($id);
        if (!$receivedAmount) $receivedAmount = new  ReceivedAmounts();

        $receivedAmount->amount = $request->integer('amount');
        $receivedAmount->date = $request->date('date');
        $receivedAmount->save();

        $message = $id?'Received Amount updated successfully!':'Received Amount added successfully!';
        return json_encode(['status'=>true,'message' => $message]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        ReceivedAmounts::destroy($id);
        return json_encode(['status'=>true,'message' => 'Payment deleted successfully!']);
    }
}
