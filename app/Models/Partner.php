<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\BelongsToServiceProvider;

class Partner extends Model
{
    use HasFactory, BelongsToServiceProvider;

    protected $fillable = [
        'name',
        'email',
        'address',
        'contact',
        'service_provider_id'
    ];

    public function companies()
    {
        return $this->belongsToMany(Company::class, 'partner_company');
    }

    public function serviceProvider()
    {
        return $this->belongsTo(ServiceProvider::class);
    }
}
