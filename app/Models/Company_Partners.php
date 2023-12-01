<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use mysql_xdevapi\Table;

class Company_Partners extends Model
{
    use HasFactory;
    protected $table = "partner_company";
    protected $fillable = ['partner_id', 'company_id'];

}
