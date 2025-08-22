<?php

namespace App\Models;

use App\Traits\BelongsToTraveler;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReceivedAmounts extends Model
{
    use HasFactory, BelongsToTraveler;

    protected $fillable = [
        'traveler_id'
    ];

    public function traveler()
    {
        return $this->belongsTo(Traveler::class);
    }
}
