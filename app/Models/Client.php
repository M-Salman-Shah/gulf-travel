<?php

namespace App\Models;

use App\Traits\BelongsToTraveler;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Client extends Model
{
    use HasFactory , BelongsToTraveler;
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
    protected static function booted()
    {
        static::deleting(function ($client) {
            $files = [
                $client->id_card_file,
                $client->image,
                $client->tour_visa,
                $client->passport_file,
                $client->resident_visa,
                $client->md,
                $client->st,
                $client->labour_card,
                $client->medical_id,
                $client->emirates_id,
                $client->degree,
                $client->visa_stamping,
                $client->visa_change_status,
            ];

            foreach ($files as $file) {
                deleteFile($file);
            }
        });
    }
}
