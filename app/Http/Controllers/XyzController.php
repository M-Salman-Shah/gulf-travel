<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Xyz;
use Illuminate\Http\Request;

class XyzController extends Controller
{
    public function index()
    {

        $xyzs = Xyz::all();
        return view('xyz.index', compact('xyzs'));
    }
    public function test2 ()
    {
        $invoice = Invoice::
            with("travelAgency")
            ->with("client")
            ->with("user")
            ->get();
        return view('xyz.test2',compact('invoice'));
    }
    public function create()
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
