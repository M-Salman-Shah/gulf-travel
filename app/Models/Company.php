<?php
namespace App\Models;

use app\Traits\BelongsToTraveler;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @method static where(string $string, $id)
 */
class Company extends Model
{
    use HasFactory, BelongsToTraveler;

    protected $fillable = [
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

    protected static function booted()
    {
        static::deleting(function ($company) {
            $files = [
                $company->license,
                $company->establishment_card,
                $company->EJARI,
                $company->MEMORANDUM,
                $company->Local_Passport,
                $company->Local_ID,
                $company->Partner_Passport,
                $company->Partner_ID,
                $company->Partner_Passport_2,
                $company->Partner_ID_2,
            ];
            foreach ($files as $file) {
                deleteFile($file);
            }
        });
    }
}
