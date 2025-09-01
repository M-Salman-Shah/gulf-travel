<?php
declare(strict_types = 1);
namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Invoice;
use App\Models\Payment;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Traits\HasRoles;

/**
 * Class HomeController
 *
 * @package   App\Http\Controllers
 *
 * @author    Faisal Shah <faisalshah4004@gmail.com>
 *
 * @copyright 2025 CodeFlexTech.com
 * @version   1.0
 */
class HomeController extends Controller
{
    use HasRoles;

    /**
     * Function home
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function home(): View
    {
        return view('home.home');
    }

    /**
     * Function pricing
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function pricing(): View
    {
        return view('home.pricing');
    }

    /**
     * Function about
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function about(): View
    {
        return view('home.about');
    }

    /**
     * Function contact
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function contact(): View
    {
        return view('home.contact');
    }

    /**
     * Function contactSubmit
     *
     * @param \Illuminate\Http\Request $request
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function contactSubmit(Request $request): RedirectResponse
    {
        //        $validated = $request->validate([
        //                                            'name'    => ['required', 'string', 'max:255'],
        //                                            'email'   => ['required', 'email', 'max:255'],
        //                                            'message' => ['required', 'string', 'max:5000'],
        //                                        ]);
        // TODO: Replace with your real recipient or store in DB/Slack/etc.
        // Mail::to(config('mail.from.address'))->send(new \App\Mail\PublicContact($validated));
        return back()->with('success', 'Thanks! We received your message and will get back to you shortly.');
    }

    /**
     * Function dashboard
     *
     * @param \Illuminate\Http\Request $request
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function dashboard(Request $request): View
    {
        $welcomeMessage = $request->session()->get('welcome_message_shown', false);
        if (! $welcomeMessage) {
            $request->session()->put('welcome_message_shown', true);
            $showWelcomeMessage = true;
        } else {
            $showWelcomeMessage = false;
        }
        $totalPayments       = Invoice::sum('total_amount');
        $totalReceived       = Payment::sum('amount');
        $totalDue            = $totalPayments - $totalReceived;
        $currentDate         = Carbon::now();
        $sevenDaysLater      = Carbon::now()->addDays(4);
        $expiringClientsVisa = Client::whereBetween('visa_expiry_date', [$currentDate->toDateString(), $sevenDaysLater->toDateString()])->count();
        $expiredClientsVisa  = Client::where('visa_expiry_date', '<', $currentDate->toDateString())->count();
        $cards               = [
            ['title' => 'Totals', 'count' => 'line'],
            ['title' => 'Clients', 'count' => Client::count(), 'bgColor' => '#f8e1b4'],
            ['title' => 'Payments', 'count' => $totalPayments, 'bgColor' => '#ffe4b3'],
            ['title' => 'Received payment', 'count' => $totalReceived, 'bgColor' => '#fff3e0'],
            ['title' => 'Due Payment', 'count' => $totalDue, 'bgColor' => '#fce1a7'],
            ['title' => 'Expired Visas', 'count' => $expiredClientsVisa, 'bgColor' => '#f37e7e'],
            ['title' => 'Near to Expiry Visas', 'count' => $expiringClientsVisa, 'bgColor' => '#f37e7e'],
            ['title' => 'Pending', 'count' => 'line'],
            ['title' => 'Passport', 'count' => Client::whereNull('passport_file')->count(), 'bgColor' => '#ffadad'],
            ['title' => 'ID Card', 'count' => Client::whereNull('id_card_file')->count(), 'bgColor' => '#ffd6a5'],
            ['title' => 'Images', 'count' => Client::whereNull('image')->count(), 'bgColor' => '#fdffb6'],
            ['title' => 'tour visas / Cancellation papers', 'count' => Client::whereNull('tour_visa')->count(), 'bgColor' => '#caffbf'],
            ['title' => 'Pending', 'count' => 'line'],
            ['title' => 'MOL (MB)', 'count' => Client::whereNull('md')->count(), 'bgColor' => '#a0c4ff'],
            ['title' => 'Offer letter ( ST )', 'count' => Client::whereNull('st')->count(), 'bgColor' => '#bdb2ff'],
            ['title' => 'Labour Cards', 'count' => Client::whereNull('labour_card')->count(), 'bgColor' => '#ffc6ff'],
            ['title' => 'Visas', 'count' => Client::whereNull('resident_visa')->count(), 'bgColor' => '#9bf6ff'],
            ['title' => 'Change status ', 'count' => Client::whereNull('visa_change_status')->count(), 'bgColor' => '#9b16ff'],
            ['title' => 'Medical', 'count' => Client::whereNull('medical_id')->count(), 'bgColor' => '#fffffc'],
            ['title' => 'Emirates IDs', 'count' => Client::whereNull('emirates_id')->count(), 'bgColor' => '#fdfd96'],
            ['title' => 'Visa Stamping', 'count' => Client::whereNull('visa_stamping')->count(), 'bgColor' => '#dcedc1'],
            ['title' => 'Degrees', 'count' => Client::whereNull('degree')->count(), 'bgColor' => '#ffb6b9'],
        ];

        return view('home.dashboard', compact('showWelcomeMessage', 'cards'));
    }

    /**
     * Function resetSuperAdminPermission
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function resetSuperAdminPermission(): JsonResponse
    {
        $superAdminRole = Role::findByName('super_admin');
        // Get all named routes
        $routes = collect(Route::getRoutes())->filter(function ($route) {
            return $route->getName() !== null;
        })->map(function ($route) {
            return $route->getName();
        })->unique()->values()->toArray();
        // Get all existing permissions
        $existingPermissions     = Permission::all();
        $existingPermissionNames = $existingPermissions->pluck('name')->toArray();
        // Find permissions that need to be created (routes that don't have permissions)
        $permissionsToCreate = array_diff($routes, $existingPermissionNames);
        // Find permissions that need to be deleted (permissions for routes that no longer exist)
        $permissionsToDelete = array_diff($existingPermissionNames, $routes);
        // Create new permissions
        foreach ($permissionsToCreate as $routeName) {
            Permission::create(['name' => $routeName]);
        }
        // Delete permissions for removed routes
        if (! empty($permissionsToDelete)) {
            Permission::whereIn('name', $permissionsToDelete)->delete();
        }
        // Get all permissions (including newly created ones)
        $allPermissions = Permission::all();
        // Sync all permissions to super admin role
        $superAdminRole->syncPermissions($allPermissions);

        return response()->json(['success' => true, 'message' => 'Permissions updated successfully.']);
    }
}
