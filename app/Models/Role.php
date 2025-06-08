<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\BelongsToServiceProvider;
use Spatie\Permission\Models\Role as SpatieRole;

class Role extends SpatieRole
{
    use HasFactory, BelongsToServiceProvider;

    protected $fillable = [
        'name',
        'guard_name',
        'service_provider_id'
    ];

    public $timestamps = false;

    public function serviceProvider()
    {
        return $this->belongsTo(ServiceProvider::class);
    }
}
