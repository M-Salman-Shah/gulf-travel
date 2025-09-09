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
 * Class RequiredDocument
 *
 * @package   App\Models
 *
 * @author    Faisal Shah <faisalshah4004@gmail.com>
 *
 * @copyright 2025 CodeFlexTech.com
 * @version   1.0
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
