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
 * @property int                                                                                      $amount
 * @property string                                                                                   $date
 * @property \Illuminate\Support\Carbon|null                                                          $created_at
 * @property \Illuminate\Support\Carbon|null                                                          $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Spatie\Permission\Models\Permission> $permissions
 * @property-read int|null                                                                            $permissions_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Spatie\Permission\Models\Role>       $roles
 * @property-read int|null                                                                            $roles_count
 * @property-read \App\Models\Traveler|null                                                           $traveler
 * @method static Builder|ReceivedAmounts newModelQuery()
 * @method static Builder|ReceivedAmounts newQuery()
 * @method static Builder|ReceivedAmounts permission($permissions, $without = false)
 * @method static Builder|ReceivedAmounts query()
 * @method static Builder|ReceivedAmounts role($roles, $guard = null, $without = false)
 * @method static Builder|ReceivedAmounts whereAmount($value)
 * @method static Builder|ReceivedAmounts whereCreatedAt($value)
 * @method static Builder|ReceivedAmounts whereDate($value)
 * @method static Builder|ReceivedAmounts whereId($value)
 * @method static Builder|ReceivedAmounts whereTravelerId($value)
 * @method static Builder|ReceivedAmounts whereUpdatedAt($value)
 * @method static Builder|ReceivedAmounts withoutPermission($permissions)
 * @method static Builder|ReceivedAmounts withoutRole($roles, $guard = null)
 */
class ReceivedAmounts extends BaseModel
{
    use BelongsToTraveler;
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'traveler_id'
    ];

    /**
     * Function traveler
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function traveler(): BelongsTo
    {
        return $this->belongsTo(Traveler::class);
    }
}
