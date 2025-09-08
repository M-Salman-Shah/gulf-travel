<?php
declare(strict_types = 1);
namespace App\Http\Controllers;

use App\Models\ReceivedAmounts;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

/**
 * Class ReceivedAmountsController
 *
 * @package   App\Http\Controllers
 *
 * @author    Faisal Shah <faisalshah4004@gmail.com>
 *
 * @copyright 2025 CodeFlexTech.com
 * @version   1.0
 */
class ReceivedAmountsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $receivedAmounts = ReceivedAmounts::paginate(20);

        return view("receivedAmounts.index", ['receivedAmounts' => $receivedAmounts]);
    } /**
 * Show the form for creating a new resource.
 */
    //    public function create() : View
    //    {
    //        //
    //    }
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        return view('receivedAmounts.index', ['receivedAmounts' => $receivedAmounts]);
    }

    /**
     * Display the specified resource.
     */
    public function search(Request $request): View
    {
        $query = ReceivedAmounts::query();
        if ($request->filled('receivedAmountsDate')) {
            $dateRange = $request->input('receivedAmountsDate');
            $dates     = explode(' - ', $dateRange);
            $startDate = Carbon::parse(trim($dates[0]));
            $endDate   = Carbon::parse(trim($dates[1]));
            $query->whereBetween('date', [$startDate->format('Y-m-d'), $endDate->format('Y-m-d')]);
        }
        $receivedAmounts = $query->paginate(20);

        return view('receivedAmounts.index', ['receivedAmounts' => $receivedAmounts]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Request $request): View
    {
        $receivedAmount = ReceivedAmounts::find($request->id);

        return view('receivedAmounts.edit', ['receivedAmount' => $receivedAmount]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id): bool | string
    {
        $receivedAmount = ReceivedAmounts::find($id);
        if (! $receivedAmount) {
            $receivedAmount = new  ReceivedAmounts();
        }
        $receivedAmount->amount      = $request->integer('amount');
        $receivedAmount->date        = $request->date('date');
        $receivedAmount->traveler_id = auth()->user()->traveler_id;
        $receivedAmount->save();
        $message = $id ? 'Received Amount updated successfully!' : 'Received Amount added successfully!';

        return json_encode(['status' => true, 'message' => $message]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id): bool | string
    {
        ReceivedAmounts::destroy($id);

        return json_encode(['status' => true, 'message' => 'Payment deleted successfully!']);
    }
}
