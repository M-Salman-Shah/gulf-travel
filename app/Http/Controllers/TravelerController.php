<?php
declare(strict_types = 1);
namespace App\Http\Controllers;

use App\Models\Traveler;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Database\QueryException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/**
 * Class TravelerController
 *
 * @package   App\Http\Controllers\Admin
 *
 * @author    Faisal Shah <faisalshah4004@gmail.com>
 *
 * @copyright 2025 CodeFlexTech.com
 * @version   1.0
 */
class TravelerController extends Controller
{
    /**
     * Function index
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function index(): View
    {
        $travelers = Traveler::with(['users'])->get();

        return view('travelers.index', compact('travelers'));
    }

    /**
     * Function create
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function create(): View
    {
        $users      = User::whereHas('roles', function ($q) {
            $q->whereIn('name', ['admin','super_admin']);
        })->whereNull('traveler_id')->get();
        $formAction = route('travelers.store');

        return view('travelers.form', compact('users', 'formAction'));
    }

    /**
     * Function edit
     *
     * @param \App\Models\Traveler $traveler
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function edit(Traveler $traveler): View
    {
        $users      = User::whereHas('roles', function ($q) {
            $q->whereIn('name', ['admin','super_admin']);
        })->where(function ($q) use ($traveler) {
            $q->whereNull('traveler_id')->orWhere('traveler_id', $traveler->id);
        })->get();
        $formAction = route('travelers.update', $traveler);

        return view('travelers.form', compact('traveler', 'users', 'formAction'));
    }

    /**
     * Function store
     *
     * @param \Illuminate\Http\Request $request
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
                               'name'       => 'required|string|max:255',
                               'email'      => 'required|email|unique:travelers,email',
                               'logo'       => 'nullable|image|max:2048',
                               'signature'  => 'nullable|image|max:2048',
                               'stamp'      => 'nullable|image|max:2048',
                               'address'    => 'required|string',
                               'contact_no' => 'required|string',
                               'website'    => 'nullable|string',
                               'user_id'    => 'nullable|exists:users,id',
                           ]);
        $data = $request->only(['name', 'email', 'address', 'contact_no', 'website']);
        if ($request->hasFile('logo')) {
            $data['logo'] = uploadFile($request->file('logo'));
        }
        if ($request->hasFile('signature')) {
            $data['signature'] = uploadFile($request->file('signature'));
        }
        if ($request->hasFile('stamp')) {
            $data['stamp'] = uploadFile($request->file('stamp'));
        }
        $provider = Traveler::create($data);
        if (! empty($request->user_id)) {
            User::where('id', $request->user_id)->update(['traveler_id' => $provider->id]);
        }

        return redirect()->route('travelers.index')->with('success', 'Traveler created successfully.');
    }

    /**
     * Function update
     *
     * @param \Illuminate\Http\Request $request
     * @param \App\Models\Traveler     $traveler
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, Traveler $traveler): RedirectResponse
    {
        $request->validate([
                               'name'       => 'required|string|max:255',
                               'email'      => 'required|email|unique:travelers,email,' . $traveler->id,
                               'logo'       => 'nullable|image|max:2048',
                               'signature'  => 'nullable|image|max:2048',
                               'stamp'      => 'nullable|image|max:2048',
                               'address'    => 'required|string',
                               'contact_no' => 'required|string',
                               'website'    => 'nullable|string',
                               'user_id'    => 'nullable|exists:users,id',
                           ]);
        $data = $request->only(['name', 'email', 'address', 'contact_no', 'website']);
        if ($request->hasFile('logo')) {
            $data['logo'] = uploadFile($request->file('logo'), $traveler->logo);
        }
        if ($request->hasFile('signature')) {
            $data['signature'] = uploadFile($request->file('signature'), $traveler->signature);
        }
        if ($request->hasFile('stamp')) {
            $data['stamp'] = uploadFile($request->file('stamp'), $traveler->stamp);
        }
        $traveler->update($data);
        User::where('traveler_id', $traveler->id)->update(['traveler_id' => null]);
        if (! empty($request->user_id)) {
            User::where('id', $request->user_id)->update(['traveler_id' => $traveler->id]);
        }

        return redirect()->route('travelers.index')->with('success', 'Traveler updated successfully.');
    }

    /**
     * Function destroy
     *
     * @param \App\Models\Traveler $traveler
     *
     * @return \Illuminate\Http\JsonResponse|\Illuminate\Http\RedirectResponse
     */
    public function destroy(Traveler $traveler): JsonResponse | RedirectResponse
    {
        try {
            $traveler->delete();

            return redirect()->route('travelers.index')->with('success', 'Traveler deleted successfully.');
        } catch (QueryException $e) {
            if ($e->getCode() == 23000) {
                return response()->json([
                                            'message' => 'Cannot delete this Traveler because it has Assigned Users. Please reassign or delete the Assigned Users first.'
                                        ], 409);
            }

            return response()->json([
                                        'message' => 'An error occurred while deleting the Traveler. Please try again.'
                                    ], 500);
        }
    }

    /**
     * Function profile
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function profile(): View
    {
        $users      = [];
        $traveler   = auth()->user()->traveler;
        $formAction = route('traveler.profile.update');

        return view('travelers.form', compact('traveler', 'users', 'formAction'));
    }

    /**
     * Function updateProfile
     *
     * @param \Illuminate\Http\Request $request
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function updateProfile(Request $request): RedirectResponse
    {
        $traveler = auth()->user()->traveler;
        $request->validate([
                               'name'       => 'required|string|max:255',
                               'email'      => 'required|email|unique:travelers,email,' . $traveler->id,
                               'logo'       => 'nullable|image|max:2048',
                               'signature'  => 'nullable|image|max:2048',
                               'stamp'      => 'nullable|image|max:2048',
                               'address'    => 'required|string',
                               'contact_no' => 'required|string',
                               'website'    => 'nullable|string',
                           ]);
        $data = $request->only(['name', 'email', 'address', 'contact_no', 'website']);
        if ($request->hasFile('logo')) {
            $data['logo'] = uploadFile($request->file('logo'), $traveler->logo);
        }
        if ($request->hasFile('signature')) {
            $data['signature'] = uploadFile($request->file('signature'), $traveler->signature);
        }
        if ($request->hasFile('stamp')) {
            $data['stamp'] = uploadFile($request->file('stamp'), $traveler->stamp);
        }
        $traveler->update($data);

        return redirect()->route('traveler.profile')->with('success', 'Traveler Info updated successfully.');
    }
}
