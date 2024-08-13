<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Company extends Model
{
    use HasFactory;
    protected $fillable =
        [
            "name",
            "contact",
            "email",
            "partner",
            "license",
            "establishment_card"];

    public function partners()
    {
        return $this->belongsToMany(Partner::class, 'partner_company');
    }
}
