<?php
declare(strict_types = 1);
namespace App\Models\Documents;

use App\Models\BaseModel;
use App\Models\ServiceType;
use App\Models\Traveler;
use App\Traits\BelongsToTraveler;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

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
}
