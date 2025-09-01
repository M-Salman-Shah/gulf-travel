<?php
declare(strict_types = 1);
namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\PaymentMode;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

/**
 * Class PaymentController
 *
 * @package   App\Http\Controllers
 *
 * @author    Faisal Shah <faisalshah4004@gmail.com>
 *
 * @copyright 2025 CodeFlexTech.com
 * @version   1.0
 */
class PaymentController extends Controller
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
        return view('Payment.index', ['invoiceId' => $request->invoice_id]);
    }

    /**
     * Function listing
     *
     * @param \Illuminate\Http\Request $request
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function listing(Request $request): View
    {
        $invoiceId = $request->get('invoiceId');
        $payments  = Payment::with('paymentMode')->where('invoice_id', $invoiceId)->get();

        //        $paymentModes = PaymentMode::all();
        return view('Payment.listing', ['payments' => $payments]);
    }

    /**
     * Function edit
     *
     * @param $id
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function edit($id): View
    {
        $payment      = Payment::where('id', $id)->first();
        $paymentModes = PaymentMode::all();

        return view('Payment.edit', ['id' => $id, 'payment' => $payment, 'paymentModes' => $paymentModes]);
    }

    /**
     * Function update
     *
     * @param \Illuminate\Http\Request $request
     * @param                          $id
     *
     * @return false|string
     */
    public function update(Request $request, $id): bool | string
    {
        $payment = Payment::find($id);
        if ($payment) {
            if (! auth()->user()->can('payment.update')) {
                abort(403, 'Unauthorized action.');
            }
        } else {
            if (! auth()->user()->can('payment.create')) {
                abort(403, 'Unauthorized action.');
            }
            $payment = new Payment();
        }
        $payment->amount          = $request->amount;
        $payment->invoice_id      = $request->invoiceId;
        $payment->payment_mode_id = $request->payment_mode_id;
        $payment->transaction_id  = $request->transaction_id;
        $payment->created_by      = auth()->user()->id;
        $payment->traveler_id     = auth()->user()->traveler_id; // 🔐 Ensure tenant separation
        $payment->save();
        $message = $id ? 'Payment updated successfully!' : 'Payment added successfully!';

        return json_encode(['status' => true, 'message' => $message]);
    }

    /**
     * Function destroy
     *
     * @param $id
     *
     * @return string
     */
    public function destroy($id): string
    {
        Payment::destroy($id);

        return json_encode(['status' => true, 'message' => 'Payment deleted successfully!']);
    }
}
