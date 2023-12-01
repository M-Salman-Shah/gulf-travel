<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class clients_companies extends Model
{
    use HasFactory;
    protected $fillable = ['clients_id', 'companies_id'];
}
