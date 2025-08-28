<?php
declare(strict_types = 1);
namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

/**
 * Class RegisteredUserController
 *
 * @package   App\Http\Controllers\Auth
 *
 * @author    Faisal Shah <faisalshah4004@gmail.com>
 *
 * @copyright 2025 CodeFlexTech.com
 * @version   1.0
 */
class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
                               'name'     => 'required|string|max:255',
                               'email'    => 'required|email|unique:users',
                               'password' => 'required|confirmed|min:6',
                           ]);
        $user = User::create([
                                 'name'          => $request->name,
                                 'email'         => $request->email,
                                 'password'      => Hash::make($request->password),
                                 'trial_ends_at' => now()->addDays(14),
                             ]);
        event(new Registered($user));
        auth()->login($user);

        return redirect()->route('dashboard')->with('success', 'Welcome! Your 14-day trial has started.');
    }
}
