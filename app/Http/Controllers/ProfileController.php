<?php
declare(strict_types = 1);
namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

/**
 * Class ProfileController
 *
 * @package   App\Http\Controllers
 *
 * @author    Faisal Shah <faisalshah4004@gmail.com>
 *
 * @copyright 2025 CodeFlexTech.com
 * @version   1.0
 */
class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(): View
    {
        $user = Auth::user();

        $users      = [];
        $traveler   = auth()->user()->traveler;
        return view('profile.edit', compact('user','traveler', 'users'));
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $user = Auth::user();
        // Only update name
        $user->name = $request->name;
        // If password is given, update it
        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }
        $user->save();

        //traveller profile update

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

        return redirect()->route('profile.edit')->with('success', 'Profile updated successfully.');
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}
