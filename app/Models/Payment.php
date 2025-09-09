<?php
declare(strict_types = 1);
namespace App\Models;

use App\Traits\BelongsToTraveler;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int                                                                                      $id
 * @property int|null                                                                                 $traveler_id
 * @property int                                                                                      $invoice_id
 * @property float                                                                                    $amount
 * @property int                                                                                      $payment_mode_id
 * @property string|null                                                                              $transaction_id
 * @property int                                                                                      $created_by
 * @property \Illuminate\Support\Carbon|null                                                          $created_at
 * @property \Illuminate\Support\Carbon|null                                                          $updated_at
 * @property-read \App\Models\PaymentMode                                                             $paymentMode
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Spatie\Permission\Models\Permission> $permissions
 * @property-read int|null                                                                            $permissions_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Spatie\Permission\Models\Role>       $roles
 * @property-read int|null                                                                            $roles_count
 * @property-read \App\Models\Traveler|null                                                           $traveler
 * @property-read \App\Models\User                                                                    $user
 * @method static Builder|Payment newModelQuery()
 * @method static Builder|Payment newQuery()
 * @method static Builder|Payment permission($permissions, $without = false)
 * @method static Builder|Payment query()
 * @method static Builder|Payment role($roles, $guard = null, $without = false)
 * @method static Builder|Payment whereAmount($value)
 * @method static Builder|Payment whereCreatedAt($value)
 * @method static Builder|Payment whereCreatedBy($value)
 * @method static Builder|Payment whereId($value)
 * @method static Builder|Payment whereInvoiceId($value)
 * @method static Builder|Payment wherePaymentModeId($value)
 * @method static Builder|Payment whereTransactionId($value)
 * @method static Builder|Payment whereTravelerId($value)
 * @method static Builder|Payment whereUpdatedAt($value)
 * @method static Builder|Payment withoutPermission($permissions)
 * @method static Builder|Payment withoutRole($roles, $guard = null)
 * @method static forServiceType(array|string|null $serviceTypeId)
 * @property-read \App\Models\Invoice                                                                 $invoice
 * @mixin \Eloquent
 */
class Payment extends BaseModel
{
    use BelongsToTraveler;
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
        'created_by',
        'traveler_id'
    ];

    /**
     * Function paymentMode
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function paymentMode(): BelongsTo
    {
        return $this->belongsTo(PaymentMode::class);
    }

    /**
     * Function traveler
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function traveler(): BelongsTo
    {
        return $this->belongsTo(Traveler::class);
    }

    /**
     * Function user
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Function invoice
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function invoice(): BelongsTo
    {
        return $this->belongsTo(Invoice::class);
    }

    /**
     * Function scopeForServiceType
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param                                       $serviceTypeIds
     *
     * @return mixed
     */
    public function scopeForServiceType(Builder $query, $serviceTypeIds): Builder
    {
        if ($serviceTypeIds) {
            $query->whereHas('invoice.client', function (Builder $q) use ($serviceTypeIds) {
                if (is_array($serviceTypeIds) && count($serviceTypeIds) > 0) {
                    $q->whereIn('service_type_id', $serviceTypeIds);
                } elseif ($serviceTypeIds) {
                    $q->where('service_type_id', $serviceTypeIds);
                }
            });
        }

        return $query;
    }
}
