<?php
declare(strict_types = 1);
namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * Class CompareController
 *
 * @package   App\Http\Controllers
 *
 * @author    Faisal Shah <faisalshah4004@gmail.com>
 *
 * @copyright 2025 CodeFlexTech.com
 * @version   1.0
 */
class CompareController extends Controller
{
    /**
     * Function index
     *
     * @param \Illuminate\Http\Request $request
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function index(Request $request): View
    {
        // Step 1: Create a union of dates from both tables
        $allDates = DB::table('payments')->where('traveler_id', auth()->user()->traveler_id)->select(DB::raw('DATE(created_at) as date'))->union(
            DB::table('received_amounts')->where('traveler_id', auth()->user()->traveler_id)->select(DB::raw('DATE(date) as date'))
        );
        // Step 2: Use the union of dates to join with daily totals for payments and received amounts
        $dailyTotals = DB::table(DB::raw("({$allDates->toSql()}) as all_dates"))->mergeBindings($allDates) // Ensure bindings are applied
                         ->leftJoinSub(
            DB::table('payments')->where('traveler_id', auth()->user()->traveler_id)->select(DB::raw('DATE(created_at) as date'), DB::raw('SUM(amount) as total_payments'))->groupBy(DB::raw('DATE(created_at)')),
            'payments',
            'all_dates.date',
            '=',
            'payments.date'
        )->leftJoinSub(
            DB::table('received_amounts')->where('traveler_id', auth()->user()->traveler_id)->select(DB::raw('DATE(date) as date'), DB::raw('SUM(amount) as total_received'))->groupBy(DB::raw('DATE(date)')),
            'received',
            'all_dates.date',
            '=',
            'received.date'
        )->select('all_dates.date', 'total_payments', 'total_received')->orderBy('all_dates.date', 'desc');
        // Use query builder to add where clause if compareDate is present
        $dailyTotals = $dailyTotals->when($request->filled('compareDate'), function ($query) use ($request) {
            $dateRange          = $request->input('compareDate');
            $dates              = explode(' - ', $dateRange);
            $startDate          = Carbon::parse(trim($dates[0]));
            $endDate            = Carbon::parse(trim($dates[1]));
            $startDateFormatted = $startDate->format('Y-m-d');
            $endDateFormatted   = $endDate->format('Y-m-d');

            return $query->whereBetween('all_dates.date', [$startDateFormatted, $endDateFormatted]);
        });
        $dailyTotals = $dailyTotals->paginate(30);

        return view('compare.index', compact('dailyTotals'));
    }
}
