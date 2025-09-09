<?php
declare(strict_types = 1);
namespace App\Models;

use App\Traits\BelongsToTraveler;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int                                                                                      $id
 * @property int|null                                                                                 $traveler_id
 * @property int                                                                                      $client_id
 * @property int                                                                                      $travel_agency_id
 * @property float                                                                                    $total_amount
 * @property string                                                                                   $invoice_date
 * @property int                                                                                      $created_by
 * @property \Illuminate\Support\Carbon|null                                                          $created_at
 * @property \Illuminate\Support\Carbon|null                                                          $updated_at
 * @property-read \App\Models\Client                                                                  $client
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Payment>                  $payments
 * @property-read int|null                                                                            $payments_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Spatie\Permission\Models\Permission> $permissions
 * @property-read int|null                                                                            $permissions_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Spatie\Permission\Models\Role>       $roles
 * @property-read int|null                                                                            $roles_count
 * @property-read \App\Models\TravelAgency                                                            $travelAgency
 * @property-read \App\Models\Traveler|null                                                           $traveler
 * @property-read \App\Models\User                                                                    $user
 * @method static Builder|Invoice newModelQuery()
 * @method static Builder|Invoice newQuery()
 * @method static Builder|Invoice permission($permissions, $without = false)
 * @method static Builder|Invoice query()
 * @method static Builder|Invoice role($roles, $guard = null, $without = false)
 * @method static Builder|Invoice whereClientId($value)
 * @method static Builder|Invoice whereCreatedAt($value)
 * @method static Builder|Invoice whereCreatedBy($value)
 * @method static Builder|Invoice whereId($value)
 * @method static Builder|Invoice whereInvoiceDate($value)
 * @method static Builder|Invoice whereTotalAmount($value)
 * @method static Builder|Invoice whereTravelAgencyId($value)
 * @method static Builder|Invoice whereTravelerId($value)
 * @method static Builder|Invoice whereUpdatedAt($value)
 * @method static Builder|Invoice withoutPermission($permissions)
 * @method static Builder|Invoice withoutRole($roles, $guard = null)
 * @method static forServiceType(array|string|null $serviceTypeId)
 * @mixin \Eloquent
 */
class Invoice extends BaseModel
{
    use BelongsToTraveler;
    use HasFactory;

    public const PREFIX = 'INV00';
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'client_id',
        'travel_agency_id',
        'total_amount',
        'invoice_date',
        'created_by',
        'traveler_id'
    ];

    /**
     * Function client
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    /**
     * Function travelAgency
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function travelAgency(): BelongsTo
    {
        return $this->belongsTo(TravelAgency::class);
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
     * Function payments
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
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
     * Function scopeForServiceType
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param                                       $serviceTypeIds
     *
     * @return mixed
     */
    public function scopeForServiceType(Builder $query,  $serviceTypeIds): Builder
    {
        if ($serviceTypeIds) {
            $query->whereHas('client', function (Builder $q) use ($serviceTypeIds) {
                if (is_array($serviceTypeIds) && count($serviceTypeIds) > 0) {
                    $q->whereIn('service_type_id', $serviceTypeIds);
                } else {
                    $q->where('service_type_id', $serviceTypeIds);
                }
            });
        }

        return $query;
    }
}
