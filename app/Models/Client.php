<?php

namespace App\Models;

use App\Traits\BelongsToServiceProvider;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Client extends Model
{
    use HasFactory , BelongsToServiceProvider;
    protected $fillable = [
        "name",
        "gender",
        "dob",
        "email",
        "phone",
        "father_name",
        "company_id",
        "passport",
        "passport_file",
        "traveler_id"
    ];

    /**
     * @return BelongsTo
     */
    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    /**
     * @return BelongsTo
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'sales_person_id', 'id');
    }
    public function travelAgency()
    {
        return $this->belongsTo(TravelAgency::class);
    }
    public function traveler()
    {
        return $this->belongsTo(Traveler::class);
    }

    public function invoices()
    {
        return $this->hasMany(Invoice::class);
    }
}
