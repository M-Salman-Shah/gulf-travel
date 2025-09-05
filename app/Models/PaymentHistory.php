<?php
declare(strict_types = 1);
namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * Class PaymentHistory
 *
 * @property int $id
 * @property int $invoice_id
 * @property float $amount
 * @property int $payment_mode_id
 * @property string|null $transaction_id
 * @property int $created_by
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static Builder|PaymentHistory newModelQuery()
 * @method static Builder|PaymentHistory newQuery()
 * @method static Builder|PaymentHistory query()
 * @method static Builder|PaymentHistory whereAmount($value)
 * @method static Builder|PaymentHistory whereCreatedAt($value)
 * @method static Builder|PaymentHistory whereCreatedBy($value)
 * @method static Builder|PaymentHistory whereId($value)
 * @method static Builder|PaymentHistory whereInvoiceId($value)
 * @method static Builder|PaymentHistory wherePaymentModeId($value)
 * @method static Builder|PaymentHistory whereTransactionId($value)
 * @method static Builder|PaymentHistory whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class PaymentHistory extends BaseModel
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'invoice_id',
        'amount',
        'payment_mode_id',
        'transaction_id',
        'created_by'
    ];
}
