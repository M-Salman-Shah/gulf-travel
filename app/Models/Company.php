<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use app\Traits\BelongsToServiceProvider;

/**
 * @method static where(string $string, $id)
 */
class Company extends Model
{
    use HasFactory , BelongsToServiceProvider;
    protected $fillable =
        [
            "name",
            "contact",
            "email",
            "partner",
            "license",
            "establishment_card",
            "service_provider_id"
        ];

    public function partners()
    {
        return $this->belongsToMany(Partner::class, 'partner_company');
    }
    public function serviceProvider()
    {
        return $this->belongsTo(ServiceProvider::class);
    }
}
