<?php
declare(strict_types = 1);
namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\UserRegistrationService;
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
     */
    public function store(Request $request, UserRegistrationService $userRegistrationService): RedirectResponse
    {
        $request->validate([
                               'name'     => 'required|string|max:255',
                               'email'    => 'required|email|unique:users',
                               'password' => 'required|confirmed|min:6',
                           ]);
        $user = $userRegistrationService->register($request->all());
        event(new Registered($user));
        auth()->login($user);

        return redirect()->route('dashboard')->with('success', 'Welcome! Your 14-day trial has started.');
    }
}
