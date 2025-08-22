<?php

namespace App\Models;

use App\Traits\BelongsToTraveler;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TravelAgency extends Model
{
    use HasFactory, BelongsToTraveler;

    protected $fillable = [
        'name',
        'traveler_id'
    ];

    public function traveler()
    {
        return $this->belongsTo(Traveler::class);
    }
}
