<?php

namespace App\Models;

use App\Traits\BelongsToServiceProvider;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TravelAgency extends Model
{
    use HasFactory, BelongsToServiceProvider;

    protected $fillable = [
        'name',
        'traveler_id'
    ];

    public function traveler()
    {
        return $this->belongsTo(Traveler::class);
    }
}
