<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Xyz extends Model
{
    use HasFactory;

    protected $fillable = [
        'is_active',
        'description',
        'json_data',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'json_data' => 'array',
    ];
}
