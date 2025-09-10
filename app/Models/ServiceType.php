<?php
declare(strict_types = 1);
namespace App\Models;

use App\Models\Documents\DashboardSection;
use App\Traits\BelongsToTraveler;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

/**
 * @property int                                                                                      $id
 * @property string                                                                                   $name
 * @property int|null                                                                                 $traveler_id
 * @property \Illuminate\Support\Carbon|null                                                          $created_at
 * @property \Illuminate\Support\Carbon|null                                                          $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, DashboardSection>                     $dashboardSections
 * @property-read int|null                                                                            $dashboard_sections_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Spatie\Permission\Models\Permission> $permissions
 * @property-read int|null                                                                            $permissions_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Spatie\Permission\Models\Role>       $roles
 * @property-read int|null                                                                            $roles_count
 * @property-read \App\Models\Traveler|null                                                           $traveler
 * @method static Builder|ServiceType newModelQuery()
 * @method static Builder|ServiceType newQuery()
 * @method static Builder|ServiceType permission($permissions, $without = false)
 * @method static Builder|ServiceType query()
 * @method static Builder|ServiceType role($roles, $guard = null, $without = false)
 * @method static Builder|ServiceType whereCreatedAt($value)
 * @method static Builder|ServiceType whereId($value)
 * @method static Builder|ServiceType whereName($value)
 * @method static Builder|ServiceType whereTravelerId($value)
 * @method static Builder|ServiceType whereUpdatedAt($value)
 * @method static Builder|ServiceType withoutPermission($permissions)
 * @method static Builder|ServiceType withoutRole($roles, $guard = null)
 * @mixin \Eloquent
 */
class ServiceType extends BaseModel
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

    /**
     * Function dashboardSections
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function dashboardSections(): BelongsToMany
    {
        return $this->belongsToMany(DashboardSection::class, 'dashboard_section_service_type')->withTimestamps();
    }
}
