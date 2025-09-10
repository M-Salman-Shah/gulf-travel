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
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Class DashboardSection
 *
 * @package   App\Models
 *
 * @author    Faisal Shah <faisalshah4004@gmail.com>
 *
 * @copyright 2025 CodeFlexTech.com
 * @version   1.0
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
     * Relationship with ServiceType.
     */
    public function serviceType(): BelongsTo
    {
        return $this->belongsTo(ServiceType::class);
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
