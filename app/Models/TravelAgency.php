<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\BelongsToServiceProvider;

class TravelAgency extends Model
{
    use HasFactory, BelongsToServiceProvider;

    protected $fillable = [
        'name',
        'service_provider_id'
    ];

    public function serviceProvider()
    {
        return $this->belongsTo(ServiceProvider::class);
    }
}
