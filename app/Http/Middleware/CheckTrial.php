<?php
declare(strict_types = 1);
namespace App\Http\Middleware;

use Closure;

/**
 * Class CheckTrial
 *
 * @package   App\Http\Middleware
 *
 * @author    Faisal Shah <faisalshah4004@gmail.com>
 *
 * @copyright 2025 CodeFlexTech.com
 * @version   1.0
 */
class CheckTrial
{
    /**
     * Function handle
     *
     * @param          $request
     * @param \Closure $next
     *
     * @return \Illuminate\Http\RedirectResponse|mixed
     */
    public function handle($request, Closure $next)
    {
        $user = auth()->user();

        if ($user && $user->trial_ends_at && now()->greaterThan($user->trial_ends_at)) {
            return redirect()->route('pricing')->with('error', 'Your free trial has ended. Please upgrade.');
        }

        return $next($request);
    }
}
