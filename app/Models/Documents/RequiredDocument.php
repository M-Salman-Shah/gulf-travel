<?php
declare(strict_types = 1);
namespace App\Models\Documents;

use App\Models\BaseModel;
use App\Models\ServiceType;
use App\Models\Traveler;
use App\Traits\BelongsToTraveler;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Class RequiredDocument
 *
 * @property int                                                                                      $id
 * @property string                                                                                   $name
 * @property int|null                                                                                 $traveler_id
 * @property int|null                                                                                 $dashboard_section_id
 * @property int                                                                                      $sort_order
 * @property \Illuminate\Support\Carbon|null                                                          $created_at
 * @property \Illuminate\Support\Carbon|null                                                          $updated_at
 * @property-read \App\Models\Documents\DashboardSection|null                                         $dashboardSection
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Spatie\Permission\Models\Permission> $permissions
 * @property-read int|null                                                                            $permissions_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Spatie\Permission\Models\Role>       $roles
 * @property-read int|null                                                                            $roles_count
 * @property-read ServiceType|null                                                                    $serviceType
 * @property-read Traveler|null                                                                       $traveler
 * @method static Builder|RequiredDocument newModelQuery()
 * @method static Builder|RequiredDocument newQuery()
 * @method static Builder|RequiredDocument permission($permissions, $without = false)
 * @method static Builder|RequiredDocument query()
 * @method static Builder|RequiredDocument role($roles, $guard = null, $without = false)
 * @method static Builder|RequiredDocument whereCreatedAt($value)
 * @method static Builder|RequiredDocument whereDashboardSectionId($value)
 * @method static Builder|RequiredDocument whereId($value)
 * @method static Builder|RequiredDocument whereName($value)
 * @method static Builder|RequiredDocument whereSortOrder($value)
 * @method static Builder|RequiredDocument whereTravelerId($value)
 * @method static Builder|RequiredDocument whereUpdatedAt($value)
 * @method static Builder|RequiredDocument withoutPermission($permissions)
 * @method static Builder|RequiredDocument withoutRole($roles, $guard = null)
 * @mixin \Eloquent
 */
class RequiredDocument extends BaseModel
{
    use HasFactory;
    use BelongsToTraveler;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'service_type_id',
        'traveler_id',
        'dashboard_section_id',
        'sort_order',
    ];

    /**
     * Function serviceType
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function serviceType(): BelongsTo
    {
        return $this->belongsTo(ServiceType::class);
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
     * Function dashboardSection
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function dashboardSection(): BelongsTo
    {
        return $this->belongsTo(DashboardSection::class);
    }
}
