<?php
declare(strict_types = 1);
namespace App\Http\Controllers;

use App\Models\Documents\DashboardSection;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Class DashboardSectionController
 *
 * @package   App\Http\Controllers
 *
 * @author    Faisal Shah <faisalshah4004@gmail.com>
 *
 * @copyright 2025 CodeFlexTech.com
 * @version   1.0
 */
class DashboardSectionController extends Controller
{
    /**
     * Function store
     *
     * @param \Illuminate\Http\Request $request
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(Request $request): JsonResponse
    {
        $request->validate(['name' => 'required|string|max:255', 'sort_order' => 'nullable|integer',]);
        $section = DashboardSection::create([
                                                'name'        => $request->name,
                                                'sort_order'  => $request->sort_order,
                                                'traveler_id' => auth()->user()->traveler_id // 🔐 Ensure tenant separation
                                            ]);

        return response()->json(['section' => $section]);
    }

    /**
     * Function destroy
     *
     * @param \App\Models\Documents\DashboardSection $dashboardSection
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy(DashboardSection $dashboardSection): JsonResponse
    {
        $dashboardSection->delete();

        return response()->json(['message' => 'Section deleted successfully']);
    }
}
