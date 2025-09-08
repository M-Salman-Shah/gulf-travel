<?php

namespace App\Http\Controllers;

use App\Models\DefaultDocuments;
use App\Models\ServiceType;
use App\Models\TravelAgency;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class DefaultDocumentsController extends Controller
{
    /**
     * Function index
     *
     * @return View
     */
    public function index(): View
    {
        $serviceTypes = ServiceType::all();
        return view('default-documents.index', compact('serviceTypes'));
    }

    /**
     * Function create
     *
     * @return View
     */
    public function create(): View
    {
        return view('default-documents.create');
    }

    /**
     * Function store
     *
     * @param Request $request
     *
     * @return false|string
     */
    public function store(Request $request): bool|string
    {
        try {
            // Validate the request
            $request->validate([
                'title' => 'required|string|max:255',
                'service_type_id' => 'nullable|exists:service_types,id'
            ]);

            // Create new document
            $document = new DefaultDocuments();
            $document->title = $request->get('title');
            $document->service_type_id = $request->get('service_type_id');
            $document->save();

            return response()->json([
                'status' => true,
                'message' => 'New Document Created successfully!'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Error creating document: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Function listing
     *
     * @return View
     */
    public function listing(): View
    {
        $documents = DefaultDocuments::with('serviceType')->get();
        return view('default-documents.listing', ['documents' => $documents]);
    }

    /**
     * Function edit
     *
     * @param $id
     *
     * @return View
     */
    public function edit($id): View
    {
        $serviceTypes = ServiceType::all();

        $document = DefaultDocuments::with('serviceType')->where('id', $id)->first();
        //dd($document);
        return view('default-documents.edit', ['document' => $document, 'serviceTypes' => $serviceTypes]);
    }

    /**
     * Function update
     *
     * @param Request $request
     * @param $id
     *
     * @return false|string
     */
    public function update(Request $request, $id): bool|string
    {

        try {
            // Validate the request
            $request->validate([
                'name' => 'required|string|max:255',
                'service_type_id' => 'nullable|exists:service_types,id'
            ]);

            // Find and update document
            $document = DefaultDocuments::where('id', $id)->first();

            if (!$document) {
                return response()->json([
                    'status' => false,
                    'message' => 'Document not found!'
                ], 404);
            }

            $document->title = $request->get('title');
            $document->service_type_id = $request->get('service_type_id');
            $document->save();

            return response()->json([
                'status' => true,
                'message' => 'Default document updated successfully!'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Error updating document: ' . $e->getMessage()
            ], 500);
        }

    }

    /**
     * Function destroy
     *
     * @param $id
     *
     * @return string
     */
    public function destroy($id): string
    {
        DefaultDocuments::destroy($id);
        return json_encode(['status' => true, 'message' => 'Default document deleted successfully!']);
    }
}
