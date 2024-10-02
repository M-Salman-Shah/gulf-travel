<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Company;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    public function index()
    {
        return view('client.index');
    }

    public function clientListing()
    {
        $clients = Client::with("company")->get();
        return view('client.listing', ['clients' => $clients]);
    }

    public function edit($id)
    {
        $client = Client::where('id', $id)->first();
        $companies = Company::all();
        return view('client.edit', ["id" => $id, 'client' => $client, "companies" => $companies]);
    }

    public function details($id)
    {
        $client = Client::find($id);
        $companies = Company::all();
        return view('client.details', ["id" => $id, 'client' => $client, "companies" => $companies]);
    }

    public function update(Request $request, $id)
    {
        $client = Client::find($id);
        if (!$client) $client = new  Client();

        $client->name = $request->name;
        $client->gender = $request->gender;
        $client->dob = $request->dob;
        $client->father_name = $request->father_name;
        $client->email = $request->email;
        $client->passport = $request->passport;
        $client->phone = $request->phone;
        $client->company_id = $request->company_id;
        $client->id_card = $request->id_card;
        $client->passport_type = $request->passport_type;
        $client->nationality = $request->nationality;
        $client->total_payment = $request->total_payment;
        $client->paid = $request->paid;
        $client->save();

        $message = $id ? 'Client updated successfully!' : 'Client added successfully!';
        return json_encode(['status' => true, 'message' => $message]);
    }

    public function fileUpload(Request $request, int $id)
    {
        $client = Client::find($id);
        if ($request->hasFile('file')) {
            // Get file extension and generate a unique file name
            $fileExtension = $request->file('file')->getClientOriginalExtension();
            $randomNumber = str_pad(rand(0, 99999), 5, '0', STR_PAD_LEFT);
            $fileName = time() . $randomNumber . '.' . $fileExtension;
            // Set the file path and column name dynamically
            $path = $request->input('file_path');
            $column = $request->input('column_name');
            // Move the file to the specified directory
            $request->file('file')->move(public_path('uploads/' . $path . '/'), $fileName);
            // Dynamically set the file path in the specified column
            $client->setAttribute($column, $path . '/' . $fileName);
            $client->save();
            $message = $id ? 'File updated successfully!' : 'File added successfully!';
        } else {
            $message = "File is not Uploaded";
        }
        return redirect("/client/$id/details")
            ->with(['message' => $message]);
    }


    public function updateFiles(Request $request, $id)
    {
        $client = Client::find($id);
        if (!$client) {
            return "Client not found";
        }
        $client = new  Client();

        if ($request->hasFile('passport')) {
            $file = $this->generateFileName();
            $file = $file . '.' . $request->file('passport')->getClientOriginalExtension();
            $request->file('passport')->move(public_path('uploads'), $file);
            $client->passport = $file;
        }
        if ($request->hasFile('id_card')) {
            $file = $this->generateFileName();
            $file = $file . '.' . $request->file('passport')->getClientOriginalExtension();
            $request->file('passport')->move(public_path('uploads'), $file);
            $client->passport = $file;
        }
        if ($request->hasFile('image')) {
            $file = $this->generateFileName();
            $file = $file . '.' . $request->file('passport')->getClientOriginalExtension();
            $request->file('passport')->move(public_path('uploads'), $file);
            $client->passport = $file;
        }
        if ($request->hasFile('e_visa')) {
            $file = $this->generateFileName();
            $file = $file . '.' . $request->file('passport')->getClientOriginalExtension();
            $request->file('passport')->move(public_path('uploads'), $file);
            $client->passport = $file;
        }
        if ($request->hasFile('md')) {
            $file = $this->generateFileName();
            $file = $file . '.' . $request->file('passport')->getClientOriginalExtension();
            $request->file('passport')->move(public_path('uploads'), $file);
            $client->passport = $file;
        }
        if ($request->hasFile('st')) {
            $file = $this->generateFileName();
            $file = $file . '.' . $request->file('passport')->getClientOriginalExtension();
            $request->file('passport')->move(public_path('uploads'), $file);
            $client->passport = $file;
        }
        if ($request->hasFile('labour_card')) {
            $file = $this->generateFileName();
            $file = $file . '.' . $request->file('passport')->getClientOriginalExtension();
            $request->file('passport')->move(public_path('uploads'), $file);
            $client->passport = $file;
        }
        if ($request->hasFile('e_visa_file')) {
            $file = $this->generateFileName();
            $file = $file . '.' . $request->file('passport')->getClientOriginalExtension();
            $request->file('passport')->move(public_path('uploads'), $file);
            $client->passport = $file;
        }
        if ($request->hasFile('medical_id')) {
            $file = $this->generateFileName();
            $file = $file . '.' . $request->file('passport')->getClientOriginalExtension();
            $request->file('passport')->move(public_path('uploads'), $file);
            $client->passport = $file;
        }
        if ($request->hasFile('emirates_id')) {
            $file = $this->generateFileName();
            $file = $file . '.' . $request->file('passport')->getClientOriginalExtension();
            $request->file('passport')->move(public_path('uploads'), $file);
            $client->passport = $file;
        }
        if ($request->hasFile('degree')) {
            $file = $this->generateFileName();
            $file = $file . '.' . $request->file('passport')->getClientOriginalExtension();
            $request->file('passport')->move(public_path('uploads'), $file);
            $client->passport = $file;
        }
        $client->save();

        $message = $id ? 'Client updated successfully!' : 'Client added successfully!';
        return json_encode(['status' => true, 'message' => $message]);
    }

    public function generateFileName(): string
    {
        return time() . '-' . str_pad(rand(0, 99999), 5, '0', STR_PAD_LEFT);
    }

    public function destroy($id): string
    {
        Client::destroy($id);
        return json_encode(['status' => true, 'message' => 'Client deleted successfully!']);
    }
}
