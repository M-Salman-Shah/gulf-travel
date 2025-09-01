<?php
declare(strict_types = 1);
namespace App\Http\Controllers;

use App\Models\Partner;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Class PartnerController
 *
 * @package   App\Http\Controllers
 *
 * @author    Faisal Shah <faisalshah4004@gmail.com>
 *
 * @copyright 2025 CodeFlexTech.com
 * @version   1.0
 */
class PartnerController extends Controller
{
    /**
     * Function index
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function index(): View
    {
        return view('Partner.index');
    }

    /**
     * Function create
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function create(): View
    {

        return view('Partner.create');
    }

    /**
     * Function checkEmail
     *
     * @param \Illuminate\Http\Request $request
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function checkEmail(Request $request): JsonResponse
    {
        $exists = Partner::where('email', $request->email)->exists();

        return response()->json(['exists' => $exists]);
    }

    /**
     * Function store
     *
     * @param \Illuminate\Http\Request $request
     *
     * @return false|\Illuminate\Http\JsonResponse|string
     */
    public function store(Request $request): bool | JsonResponse | string
    {
        $exists = Partner::where('email', $request->email)->exists();
        if ($exists) {
            return response()->json(['exists' => $exists]);
        }

        $email = Partner::where("email" ,$request->email)
            ->first();
        if ($email) {
            $message = 'This email already exist!';
            return json_encode(['status' => true, 'message' => $message]);
        }

        $request->validate([
            'name' => 'required',
            'email' => 'required',
            'address' => 'required',
            'contact' => 'required',
        ]);
        $p = new Partner();
        $p->name = $request->get('name');
        $p->email = $request->email;
        $p->address = $request->address;
        $p->contact = $request->contact;
        $p->traveler_id = auth()->user()->traveler_id;
        $p->save();
        return json_encode(['status'=>true,'message' => 'New Partner Created successfully!']);
    }

    /**
     * Function listing
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function listing(): View
    {
        $partner = Partner::all();
        return view('Partner.listing', ['partners' => $partner]);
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
        $partner = Partner::where('id', $id)->first();
        return view('Partner.edit', ['partner' => $partner]);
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
        $email = Partner::where('email', $request->email)
            ->where('id', '!=', $id)
            ->first();
        if ($email) {
            $message = 'This email already exist!';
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
        $p->traveler_id = auth()->user()->traveler_id;
        $p->save();

        return json_encode(['status'=>true,'message' => 'Partner updated successfully!']);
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
        Partner::destroy($id);
        return json_encode(['status'=>true,'message' => 'Partner deleted successfully!']);
    }

}
