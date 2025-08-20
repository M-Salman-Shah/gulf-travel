<?php

namespace App\Models;

use App\Traits\BelongsToServiceProvider;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Spatie\Permission\Models\Role as SpatieRole;

class Role extends SpatieRole
{
    use HasFactory, BelongsToServiceProvider;

    protected $fillable = [
        'name',
        'guard_name',
        'traveler_id'
    ];

    public $timestamps = false;

    public function traveler()
    {
        return $this->belongsTo(Traveler::class);
    }
}
