<?php
declare(strict_types = 1);
namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\ServiceType;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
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
     * @used-by \App\Models\Invoice::scopeForServiceType()
     * @used-by \App\Models\Client::scopeForServiceType()
     * @used-by \App\Models\Payment::scopeForServiceType()
     * @return \Illuminate\Contracts\View\View
     */
    public function dashboard(Request $request): View
    {
        // Show welcome message once
        $welcomeMessage = $request->session()->get('welcome_message_shown', false);
        if (! $welcomeMessage) {
            $request->session()->put('welcome_message_shown', true);
            $showWelcomeMessage = true;
        } else {
            $showWelcomeMessage = false;
        }
        // Read service type from query or cookie
        $serviceTypeId = $request->query('service_type_id', Cookie::get('service_type_id'));
        if ($request->has('service_type_id')) {
            Cookie::queue('service_type_id', $serviceTypeId, 60 * 24 * 30); // 30 days
        }
        // ===== CLIENT STATS =====
        $clientQuery = Client::forServiceType($serviceTypeId);
        $totalClients            = (clone $clientQuery)->count();
        $passportMissing         = (clone $clientQuery)->whereNull('passport_file')->count();
        $idCardMissing           = (clone $clientQuery)->whereNull('id_card_file')->count();
        $imageMissing            = (clone $clientQuery)->whereNull('image')->count();
        $tourVisaMissing         = (clone $clientQuery)->whereNull('tour_visa')->count();
        $mdMissing               = (clone $clientQuery)->whereNull('md')->count();
        $stMissing               = (clone $clientQuery)->whereNull('st')->count();
        $labourCardMissing       = (clone $clientQuery)->whereNull('labour_card')->count();
        $residentVisaMissing     = (clone $clientQuery)->whereNull('resident_visa')->count();
        $visaChangeStatusMissing = (clone $clientQuery)->whereNull('visa_change_status')->count();
        $medicalIdMissing        = (clone $clientQuery)->whereNull('medical_id')->count();
        $emiratesIdMissing       = (clone $clientQuery)->whereNull('emirates_id')->count();
        $visaStampingMissing     = (clone $clientQuery)->whereNull('visa_stamping')->count();
        $degreeMissing           = (clone $clientQuery)->whereNull('degree')->count();
        // ===== PAYMENTS =====
        $totalPayments = Invoice::forServiceType($serviceTypeId)->sum('total_amount');
        $totalReceived = Payment::forServiceType($serviceTypeId)->sum('amount');
        $totalDue      = $totalPayments - $totalReceived;
        // ===== VISA EXPIRY =====
        $currentDate         = Carbon::now();
        $sevenDaysLater      = Carbon::now()->addDays(4);
        $expiringClientsVisa = (clone $clientQuery)->whereBetween('visa_expiry_date', [$currentDate->toDateString(), $sevenDaysLater->toDateString()])->count();
        $expiredClientsVisa  = (clone $clientQuery)->where('visa_expiry_date', '<', $currentDate->toDateString())->count();
        // ===== CARDS =====
        $cards = [
            ['title' => 'Overview', 'count' => 'line'],
            ['title' => 'Clients', 'count' => $totalClients, 'bgColor' => '#f8e1b4'],
            ['title' => 'Payments', 'count' => $totalPayments, 'bgColor' => '#ffe4b3'],
            ['title' => 'Received payment', 'count' => $totalReceived, 'bgColor' => '#fff3e0'],
            ['title' => 'Due Payment', 'count' => $totalDue, 'bgColor' => '#fce1a7'],
            ['title' => 'Expired Visas', 'count' => $expiredClientsVisa, 'bgColor' => '#f37e7e'],
            ['title' => 'Near to Expiry Visas', 'count' => $expiringClientsVisa, 'bgColor' => '#f37e7e'],
            ['title' => 'Required Documents', 'count' => 'line'],
            ['title' => 'Passport', 'count' => $passportMissing, 'bgColor' => '#ffadad'],
            ['title' => 'ID Card', 'count' => $idCardMissing, 'bgColor' => '#ffd6a5'],
            ['title' => 'Images', 'count' => $imageMissing, 'bgColor' => '#fdffb6'],
            ['title' => 'tour visas / Cancellation papers', 'count' => $tourVisaMissing, 'bgColor' => '#caffbf'],
            ['title' => 'Status Overview (pending)', 'count' => 'line'],
            ['title' => 'MainLand', 'count' => 'line'],
            ['title' => 'MOL (MB)', 'count' => $mdMissing, 'bgColor' => '#a0c4ff'],
            ['title' => 'Offer letter ( ST )', 'count' => $stMissing, 'bgColor' => '#bdb2ff'],
            ['title' => 'Labour Cards', 'count' => $labourCardMissing, 'bgColor' => '#ffc6ff'],
            ['title' => 'Visas', 'count' => $residentVisaMissing, 'bgColor' => '#9bf6ff'],
            ['title' => 'Change status ', 'count' => $visaChangeStatusMissing, 'bgColor' => '#9b16ff'],
            ['title' => 'Medical', 'count' => $medicalIdMissing, 'bgColor' => '#fffffc'],
            ['title' => 'Emirates IDs', 'count' => $emiratesIdMissing, 'bgColor' => '#fdfd96'],
            ['title' => 'Visa Stamping', 'count' => $visaStampingMissing, 'bgColor' => '#dcedc1'],
            ['title' => 'Degrees', 'count' => $degreeMissing, 'bgColor' => '#ffb6b9'],
        ];
        $serviceTypes = ServiceType::all();

        return view(
            'home.dashboard',
            compact(
                'showWelcomeMessage',
                'cards',
                'serviceTypes',
                'serviceTypeId'
            )
        );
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
