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
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Class DashboardSection
 *
 * @property int                                                                                        $id
 * @property string                                                                                     $name
 * @property int|null                                                                                   $traveler_id
 * @property int                                                                                        $sort_order
 * @property \Illuminate\Support\Carbon|null                                                            $created_at
 * @property \Illuminate\Support\Carbon|null                                                            $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Spatie\Permission\Models\Permission>   $permissions
 * @property-read int|null                                                                              $permissions_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Documents\RequiredDocument> $requiredDocuments
 * @property-read int|null                                                                              $required_documents_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Spatie\Permission\Models\Role>         $roles
 * @property-read int|null                                                                              $roles_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, ServiceType>                            $serviceTypes
 * @property-read int|null                                                                              $service_types_count
 * @property-read Traveler|null                                                                         $traveler
 * @method static Builder|DashboardSection forServiceType($serviceTypeIds)
 * @method static Builder|DashboardSection newModelQuery()
 * @method static Builder|DashboardSection newQuery()
 * @method static Builder|DashboardSection permission($permissions, $without = false)
 * @method static Builder|DashboardSection query()
 * @method static Builder|DashboardSection role($roles, $guard = null, $without = false)
 * @method static Builder|DashboardSection whereCreatedAt($value)
 * @method static Builder|DashboardSection whereId($value)
 * @method static Builder|DashboardSection whereName($value)
 * @method static Builder|DashboardSection whereSortOrder($value)
 * @method static Builder|DashboardSection whereTravelerId($value)
 * @method static Builder|DashboardSection whereUpdatedAt($value)
 * @method static Builder|DashboardSection withoutPermission($permissions)
 * @method static Builder|DashboardSection withoutRole($roles, $guard = null)
 * @mixin \Eloquent
 */
class DashboardSection extends BaseModel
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
        'sort_order',
    ];
    /** @var string[] $colors */
    public const  COLORS = [
        '#ffadad',
        '#ffdbad',
        '#ffd6a5',
        '#fdffb6',
        '#caffbf',
        '#a0c4ff',
        '#bdb2ff',
        '#ffc6ff',
        '#9bf6ff',
        '#fdfd96',
        '#dcedc1',
        '#ffb6b9',
        '#f8e1b4',
        '#ffe4b3',
        '#fff3e0',
        '#fce1a7'
    ];

    /**
     * Function serviceTypes
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function serviceTypes(): BelongsToMany
    {
        return $this->belongsToMany(ServiceType::class, 'dashboard_section_service_type')->withTimestamps();
    }

    /**
     * Relationship with Traveler.
     */
    public function traveler(): BelongsTo
    {
        return $this->belongsTo(Traveler::class);
    }

    /**
     * Function requiredDocuments
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function requiredDocuments(): HasMany
    {
        return $this->hasMany(RequiredDocument::class);
    }

    /**
     * Function scopeForServiceType
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param                                       $serviceTypeIds
     *
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeForServiceType(Builder $query, $serviceTypeIds): Builder
    {
        if (is_array($serviceTypeIds) && count($serviceTypeIds) > 0) {
            $query->whereIn('service_type_id', $serviceTypeIds);
        } elseif ($serviceTypeIds) {
            $query->where('service_type_id', $serviceTypeIds);
        }

        return $query;
    }
}
