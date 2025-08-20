<?php
declare(strict_types = 1);
namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Payment;
use Illuminate\Contracts\View\View;

/**
 * Class PaymentHistoryController
 *
 * @package   App\Http\Controllers
 *
 * @author    Faisal Shah <faisalshah4004@gmail.com>
 *
 * @copyright 2025 CodeFlexTech.com
 * @version   1.0
 */
class PaymentHistoryController extends Controller
{
    /**
     * Function index
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function index(): View
    {
        $payments = Payment::with(['paymentMode', 'user'])->orderBy('created_at', 'desc')->paginate(10);
        // Calculate payment statistics
        $totalPayments = Invoice::sum('total_amount');
        $totalReceived = Payment::sum('amount');
        $totalDue      = $totalPayments - $totalReceived;

        return view('payment-history.paymentHistory', compact('payments', 'totalPayments', 'totalReceived', 'totalDue'));
    }
}
