<?php

namespace App\Models;

use app\Traits\BelongsToServiceProvider;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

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
            "traveler_id"
        ];

    public function partners()
    {
        return $this->belongsToMany(Partner::class, 'partner_company');
    }
    public function traveler()
    {
        return $this->belongsTo(Traveler::class);
    }
}
