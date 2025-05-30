<?php

namespace App\Models;


use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Spatie\Permission\Traits\HasRoles;
use App\Traits\BelongsToServiceProvider;

class User extends Authenticatable
{
    use HasRoles, HasFactory, Notifiable, BelongsToServiceProvider;

    protected $fillable = ["name", "email", "password", "service_provider_id"];
    public function serviceProvider()
    {
        return $this->belongsTo(ServiceProvider::class);
    }
}
