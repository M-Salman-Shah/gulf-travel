<?php
declare(strict_types = 1);

namespace App\Models;

use App\Traits\BelongsToTraveler;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int|null $traveler_id
 * @property string $name
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Spatie\Permission\Models\Permission> $permissions
 * @property-read int|null $permissions_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Spatie\Permission\Models\Role> $roles
 * @property-read int|null $roles_count
 * @property-read \App\Models\Traveler|null $traveler
 * @method static Builder|TravelAgency newModelQuery()
 * @method static Builder|TravelAgency newQuery()
 * @method static Builder|TravelAgency permission($permissions, $without = false)
 * @method static Builder|TravelAgency query()
 * @method static Builder|TravelAgency role($roles, $guard = null, $without = false)
 * @method static Builder|TravelAgency whereCreatedAt($value)
 * @method static Builder|TravelAgency whereId($value)
 * @method static Builder|TravelAgency whereName($value)
 * @method static Builder|TravelAgency whereTravelerId($value)
 * @method static Builder|TravelAgency whereUpdatedAt($value)
 * @method static Builder|TravelAgency withoutPermission($permissions)
 * @method static Builder|TravelAgency withoutRole($roles, $guard = null)
 * @mixin \Eloquent
 */
class TravelAgency extends BaseModel
{
    use BelongsToTraveler;
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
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
