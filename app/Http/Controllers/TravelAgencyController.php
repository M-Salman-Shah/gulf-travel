<?php
declare(strict_types = 1);
namespace App\Http\Controllers;

use App\Models\TravelAgency;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

/**
 * Class TravelAgencyController
 *
 * @package   App\Http\Controllers
 *
 * @author    Faisal Shah <faisalshah4004@gmail.com>
 *
 * @copyright 2025 CodeFlexTech.com
 * @version   1.0
 */
class TravelAgencyController extends Controller
{
    /**
     * Function index
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function index(): View
    {
        return view('travel-agency.index');
    }

    /**
     * Function create
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function create(): View
    {
        return view('travel-agency.create');
    }

    /**
     * Function store
     *
     * @param \Illuminate\Http\Request $request
     *
     * @return false|string
     */
    public function store(Request $request): bool | string
    {
        $request->validate([
                               'name' => 'required',
                           ]);
        $p              = new TravelAgency();
        $p->name        = $request->get('name');
        $p->traveler_id = auth()->user()->traveler_id;
        $p->save();

        return json_encode(['status' => true, 'message' => 'New agency Created successfully!']);
    }

    /**
     * Function listing
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function listing(): View
    {
        $agencies = TravelAgency::all();

        return view('travel-agency.listing', ['agencies' => $agencies]);
    }

    /**
     * Function edit
     *
     * @param $id
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function edit($id): View
    {
        $agency = TravelAgency::where('id', $id)->first();

        return view('travel-agency.edit', ['agency' => $agency]);
    }

    /**
     * Function update
     *
     * @param \Illuminate\Http\Request $request
     * @param                          $id
     *
     * @return false|string
     */
    public function update(Request $request, $id): bool | string
    {
        $request->validate([
                               'name' => 'required',
                           ]);
        $travelAgency              = TravelAgency::where('id', $id)->first();
        $travelAgency->name        = $request->name;
        $travelAgency->traveler_id = auth()->user()->traveler_id;
        $travelAgency->save();

        return json_encode(['status' => true, 'message' => 'agency updated successfully!']);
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
        TravelAgency::destroy($id);

        return json_encode(['status' => true, 'message' => 'agency deleted successfully!']);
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
