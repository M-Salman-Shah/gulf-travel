<?php
declare(strict_types = 1);
namespace App\Http\Controllers;

use Illuminate\Foundation\Application;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Facades\Auth;

/**
 * Class LoginController
 *
 * @package   App\Http\Controllers
 *
 * @author    Faisal Shah <faisalshah4004@gmail.com>
 *
 * @copyright 2025 CodeFlexTech.com
 * @version   1.0
 */
class LoginController extends Controller
{
    /**
     * Function login
     *
     * @param \Illuminate\Http\Request $request
     *
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Foundation\Application|\Illuminate\Http\RedirectResponse|\Illuminate\Routing\Redirector
     */
    public function login(Request $request): Application | Redirector | RedirectResponse | \Illuminate\Contracts\Foundation\Application
    {
        if (Auth::attempt(['email' => $request->email, 'password' => $request->password])) {
            $request->session()->regenerate();
            // Set a session variable to indicate first login
            $request->session()->put('welcome_message_shown', false);

            return redirect('/');
        }

        // If login fails, redirect back with an error message
        return back()->withErrors([
                                      'invalid' => 'The provided credentials do not match our records.',
                                  ])->withInput($request->only('email'));  // Keep the email input so the user doesn't have to re-enter it
        // return redirect('/login');
    }

    /**
     * Function logout
     *
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Foundation\Application|\Illuminate\Http\RedirectResponse|\Illuminate\Routing\Redirector
     */
    public function logout(): Application | Redirector | RedirectResponse | \Illuminate\Contracts\Foundation\Application
    {
        Auth::logout();

        return redirect('/login');
    }
}
