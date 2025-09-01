<?php
declare(strict_types = 1);
namespace App\Models;

use App\Traits\BelongsToTraveler;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

/**
 * @method static where(string $string, $id)
 * @property int                                                                                      $id
 * @property int|null                                                                                 $traveler_id
 * @property string                                                                                   $name
 * @property string|null                                                                              $contact
 * @property string|null                                                                              $email
 * @property string|null                                                                              $license
 * @property string|null                                                                              $establishment_card
 * @property \Illuminate\Support\Carbon|null                                                          $created_at
 * @property \Illuminate\Support\Carbon|null                                                          $updated_at
 * @property string|null                                                                              $EJARI
 * @property string|null                                                                              $MEMORANDUM
 * @property string|null                                                                              $Local_Passport
 * @property string|null                                                                              $Local_ID
 * @property string|null                                                                              $Partner_Passport
 * @property string|null                                                                              $Partner_ID
 * @property string|null                                                                              $Partner_Passport_2
 * @property string|null                                                                              $Partner_ID_2
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Partner>                  $partners
 * @property-read int|null                                                                            $partners_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Spatie\Permission\Models\Permission> $permissions
 * @property-read int|null                                                                            $permissions_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Spatie\Permission\Models\Role>       $roles
 * @property-read int|null                                                                            $roles_count
 * @property-read \App\Models\Traveler|null                                                           $traveler
 * @method static Builder|Company newModelQuery()
 * @method static Builder|Company newQuery()
 * @method static Builder|Company permission($permissions, $without = false)
 * @method static Builder|Company query()
 * @method static Builder|Company role($roles, $guard = null, $without = false)
 * @method static Builder|Company whereContact($value)
 * @method static Builder|Company whereCreatedAt($value)
 * @method static Builder|Company whereEJARI($value)
 * @method static Builder|Company whereEmail($value)
 * @method static Builder|Company whereEstablishmentCard($value)
 * @method static Builder|Company whereId($value)
 * @method static Builder|Company whereLicense($value)
 * @method static Builder|Company whereLocalID($value)
 * @method static Builder|Company whereLocalPassport($value)
 * @method static Builder|Company whereMEMORANDUM($value)
 * @method static Builder|Company whereName($value)
 * @method static Builder|Company wherePartnerID($value)
 * @method static Builder|Company wherePartnerID2($value)
 * @method static Builder|Company wherePartnerPassport($value)
 * @method static Builder|Company wherePartnerPassport2($value)
 * @method static Builder|Company whereTravelerId($value)
 * @method static Builder|Company whereUpdatedAt($value)
 * @method static Builder|Company withoutPermission($permissions)
 * @method static Builder|Company withoutRole($roles, $guard = null)
 */
class Company extends BaseModel
{
    use BelongsToTraveler;
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'contact',
        'email',
        'partner',
        'license',
        'establishment_card',
        'traveler_id'
    ];

    /**
     * Function partners
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function partners(): BelongsToMany
    {
        return $this->belongsToMany(Partner::class);
    }

    /**
     * Function traveler
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function traveler(): BelongsTo
    {
        return $this->belongsTo(Traveler::class);
    }

    /**
     * Perform any actions required after the model boots.
     *
     * @return void
     * @noinspection PhpMissingParentCallCommonInspection
     */
    protected static function booted(): void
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
