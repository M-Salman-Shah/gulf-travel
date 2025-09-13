<?php
declare(strict_types = 1);
namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property-read \App\Models\ServiceType|null $serviceType
 * @method static Builder|DefaultDocuments newModelQuery()
 * @method static Builder|DefaultDocuments newQuery()
 * @method static Builder|DefaultDocuments query()
 * @mixin \Eloquent
 */
class DefaultDocuments extends BaseModel
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'defaultDocuments';
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'title',
        'service_type_id'
    ];

    // Relationship

    /**
     * @return BelongsTo
     */
    public function serviceType(): BelongsTo
    {
        return $this->belongsTo(related: ServiceType::class);
    }
}
