<?php
declare(strict_types = 1);
namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int                                                                     $id
 * @property string                                                                  $mode
 * @property \Illuminate\Support\Carbon|null                                         $created_at
 * @property \Illuminate\Support\Carbon|null                                         $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Payment> $payments
 * @property-read int|null                                                           $payments_count
 * @method static Builder|PaymentMode newModelQuery()
 * @method static Builder|PaymentMode newQuery()
 * @method static Builder|PaymentMode query()
 * @method static Builder|PaymentMode whereCreatedAt($value)
 * @method static Builder|PaymentMode whereId($value)
 * @method static Builder|PaymentMode whereMode($value)
 * @method static Builder|PaymentMode whereUpdatedAt($value)
 */
class PaymentMode extends BaseModel
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'payment_mode'
    ];

    /**
     * Function payments
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }
}
