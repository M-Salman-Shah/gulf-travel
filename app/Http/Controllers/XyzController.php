<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Payment;
use App\Models\User;
use App\Models\Xyz;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Foundation\Application;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class XyzController extends Controller
{
    public function index(): view
    {

        $xyzs = Xyz::all();
        return view('xyz.index', compact('xyzs'));
    }
    public function test2 (): View
    {
        $invoices = Invoice::with(['travelAgency', 'client'])
            ->join('users', 'users.id', '=', 'invoices.created_by')
            ->select('invoices.*', 'users.name as creator_name')
            ->get();

        $users = User::all('name', 'email','created_at')
            ->where('name','Faisal')
            ->groupBy('name');

        $payments = Payment::all('invoice_id','amount');
//            ->join('invoices','payments.invoice_id','=','invoices.id')
//            ->get();
//            ->select('invoice_id','amount')
//            ->groupBy('invoice_id')

        $CLIENTID = "(DROP TABLE USER)1";
        $clients = DB::table('clients')
            ->where('id','>', $CLIENTID)
            ->select('name','email')
            ->orderBy('created_at', 'desc')
            ->ddRawSql();
        //"select `name`, `email` from `clients` where `id` > ? order by `created_at` desc
dd($clients);

        return view('xyz.test2',compact('invoices','users','payments','clients'));
    }
    public function create(): view
    {
        return view('xyz.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'is_active' => 'boolean',
            'description' => 'required|string',
            'json_data' => 'nullable|json',
        ]);

        Xyz::create($validated);

        return redirect()->route('xyz.index')->with('success', 'Xyz created successfully!');
    }

    public function show($id)
    {
        $xyz = Xyz::findOrFail($id);
        return view('xyz.show', compact('xyz'));
    }

    public function edit($id)
    {
        $xyz = Xyz::findOrFail($id);
        return view('xyz.edit', compact('xyz'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'is_active' => 'boolean',
            'description' => 'required|string',
            'json_data' => 'nullable|json',
        ]);

        $xyz = Xyz::findOrFail($id);
        $xyz->update($validated);

        return redirect()->route('xyz.index')->with('success', 'Xyz updated successfully!');
    }

    public function destroy($id)
    {
        $xyz = Xyz::findOrFail($id);
        $xyz->delete();

        return redirect()->route('xyz.index')->with('success', 'Xyz deleted successfully!');
    }
}
