<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DefaultDocuments extends Model
{
    protected $table = 'defaultDocuments';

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
