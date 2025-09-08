<?php
declare(strict_types = 1);
namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Route;
use Spatie\Permission\Models\Permission;

/**
 * Class PermissionsController
 *
 * @package   App\Http\Controllers
 *
 * @author    Faisal Shah <faisalshah4004@gmail.com>
 *
 * @copyright 2025 CodeFlexTech.com
 * @version   1.0
 */
class PermissionsController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return View
     */
    public function index(): View
    {
        $permissions = Permission::orderBy('name')->get();

        return view('permissions.index', [
            'permissions' => $permissions
        ]);
    }

    /**
     * Show form for creating permissions
     *
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Contracts\View\View
     */
    public function create(): RedirectResponse | View
    {
        // Get all named routes
        $routes = collect(Route::getRoutes())->filter(function ($route) {
            return $route->getName() !== null;
        })->map(function ($route) {
            return $route->getName();
        })->sort()->values();
        // Get existing permission names
        $existingPermissions = Permission::pluck('name')->toArray();
        // Filter out routes that already exist as permissions
        $availableRoutes = $routes->filter(function ($route) use ($existingPermissions) {
            return ! in_array($route, $existingPermissions);
        })->values();
        // If no routes are available, redirect back with a message
        if ($availableRoutes->isEmpty()) {
            return redirect()->route('permissions.index')->with('info', 'All possible permissions have already been created.');
        }

        return view('permissions.create', [
            'routes' => $availableRoutes
        ]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     *
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request): Response|RedirectResponse
    {
        // Get all valid route names
        $validRoutes = collect(Route::getRoutes())->filter(function ($route) {
            return $route->getName() !== null;
        })->map(function ($route) {
            return $route->getName();
        })->values()->toArray();
        $request->validate([
                               'name' => [
                                   'required',
                                   'string',
                                   'in:' . implode(',', $validRoutes),
                                   'unique:permissions,name'
                               ]
                           ]);
        Permission::create($request->only('name'));

        return redirect()->route('permissions.index')->withSuccess(__('Permission created successfully.'));
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param Permission $permission
     *
     * @return Response|RedirectResponse
     */
    public function destroy(Permission $permission): Response|RedirectResponse
    {
        $permission->delete();

        return redirect()->route('permissions.index')->withSuccess(__('Permission deleted successfully.'));
    }
}
