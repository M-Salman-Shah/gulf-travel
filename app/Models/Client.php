<?php
declare(strict_types = 1);
namespace App\Models;

use App\Models\Documents\Document;
use App\Traits\BelongsToTraveler;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;

/**
 * @property int                                                                                      $id
 * @property int|null                                                                                 $traveler_id
 * @property int|null                                                                                 $service_type_id
 * @property int|null                                                                                 $travel_id
 * @property string                                                                                   $name
 * @property string|null                                                                              $gender
 * @property string|null                                                                              $dob
 * @property string|null                                                                              $father_name
 * @property string|null                                                                              $email
 * @property string|null                                                                              $phone
 * @property string|null                                                                              $passport
 * @property string|null                                                                              $passport_file
 * @property string|null                                                                              $passport_type
 * @property int|null                                                                                 $company_id
 * @property string|null                                                                              $nationality
 * @property string|null                                                                              $id_card
 * @property string|null                                                                              $id_card_file
 * @property string|null                                                                              $image
 * @property string|null                                                                              $tour_visa
 * @property string|null                                                                              $resident_visa
 * @property float|null                                                                               $total_payment
 * @property int|null                                                                                 $paid
 * @property string|null                                                                              $md
 * @property string|null                                                                              $st
 * @property string|null                                                                              $labour_card
 * @property string|null                                                                              $medical_id
 * @property string|null                                                                              $emirates_id
 * @property string|null                                                                              $degree
 * @property string|null                                                                              $visa_stamping
 * @property string|null                                                                              $md_date
 * @property string|null                                                                              $passport_date
 * @property string|null                                                                              $st_date
 * @property string|null                                                                              $labour_card_date
 * @property string|null                                                                              $tour_visa_date
 * @property string|null                                                                              $resident_visa_date
 * @property string|null                                                                              $medical_id_date
 * @property string|null                                                                              $emirates_id_date
 * @property string|null                                                                              $degree_date
 * @property string|null                                                                              $visa_stamping_date
 * @property \Illuminate\Support\Carbon|null                                                          $created_at
 * @property \Illuminate\Support\Carbon|null                                                          $updated_at
 * @property string|null                                                                              $visa_change_status
 * @property string|null                                                                              $visa_expiry_date
 * @property int                                                                                      $sales_person_id
 * @property int                                                                                      $travel_agency_id
 * @property-read \App\Models\Company|null                                                            $company
 * @property-read \Illuminate\Database\Eloquent\Collection<int, Document>                             $documents
 * @property-read int|null                                                                            $documents_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Invoice>                  $invoices
 * @property-read int|null                                                                            $invoices_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Spatie\Permission\Models\Permission> $permissions
 * @property-read int|null                                                                            $permissions_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Spatie\Permission\Models\Role>       $roles
 * @property-read int|null                                                                            $roles_count
 * @property-read \App\Models\ServiceType|null                                                        $serviceType
 * @property-read \App\Models\TravelAgency                                                            $travelAgency
 * @property-read \App\Models\Traveler|null                                                           $traveler
 * @property-read \App\Models\User                                                                    $user
 * @method static Builder|Client forServiceType($serviceTypeIds)
 * @method static Builder|Client newModelQuery()
 * @method static Builder|Client newQuery()
 * @method static Builder|Client permission($permissions, $without = false)
 * @method static Builder|Client query()
 * @method static Builder|Client role($roles, $guard = null, $without = false)
 * @method static Builder|Client whereCompanyId($value)
 * @method static Builder|Client whereCreatedAt($value)
 * @method static Builder|Client whereDegree($value)
 * @method static Builder|Client whereDegreeDate($value)
 * @method static Builder|Client whereDob($value)
 * @method static Builder|Client whereEmail($value)
 * @method static Builder|Client whereEmiratesId($value)
 * @method static Builder|Client whereEmiratesIdDate($value)
 * @method static Builder|Client whereFatherName($value)
 * @method static Builder|Client whereGender($value)
 * @method static Builder|Client whereId($value)
 * @method static Builder|Client whereIdCard($value)
 * @method static Builder|Client whereIdCardFile($value)
 * @method static Builder|Client whereImage($value)
 * @method static Builder|Client whereLabourCard($value)
 * @method static Builder|Client whereLabourCardDate($value)
 * @method static Builder|Client whereMd($value)
 * @method static Builder|Client whereMdDate($value)
 * @method static Builder|Client whereMedicalId($value)
 * @method static Builder|Client whereMedicalIdDate($value)
 * @method static Builder|Client whereName($value)
 * @method static Builder|Client whereNationality($value)
 * @method static Builder|Client wherePaid($value)
 * @method static Builder|Client wherePassport($value)
 * @method static Builder|Client wherePassportDate($value)
 * @method static Builder|Client wherePassportFile($value)
 * @method static Builder|Client wherePassportType($value)
 * @method static Builder|Client wherePhone($value)
 * @method static Builder|Client whereResidentVisa($value)
 * @method static Builder|Client whereResidentVisaDate($value)
 * @method static Builder|Client whereSalesPersonId($value)
 * @method static Builder|Client whereServiceTypeId($value)
 * @method static Builder|Client whereSt($value)
 * @method static Builder|Client whereStDate($value)
 * @method static Builder|Client whereTotalPayment($value)
 * @method static Builder|Client whereTourVisa($value)
 * @method static Builder|Client whereTourVisaDate($value)
 * @method static Builder|Client whereTravelAgencyId($value)
 * @method static Builder|Client whereTravelId($value)
 * @method static Builder|Client whereTravelerId($value)
 * @method static Builder|Client whereUpdatedAt($value)
 * @method static Builder|Client whereVisaChangeStatus($value)
 * @method static Builder|Client whereVisaExpiryDate($value)
 * @method static Builder|Client whereVisaStamping($value)
 * @method static Builder|Client whereVisaStampingDate($value)
 * @method static Builder|Client withoutPermission($permissions)
 * @method static Builder|Client withoutRole($roles, $guard = null)
 * @mixin \Eloquent
 */
class Client extends BaseModel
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
        'gender',
        'dob',
        'email',
        'phone',
        'father_name',
        'company_id',
        'passport',
        'passport_file',
        'traveler_id',
        'service_type_id',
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

    /**
     * Function travelAgency
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function travelAgency(): BelongsTo
    {
        return $this->belongsTo(TravelAgency::class);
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
     * Function invoices
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function invoices(): HasMany
    {
        return $this->hasMany(Invoice::class);
    }

    /**
     * Function serviceType
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function serviceType(): BelongsTo
    {
        return $this->belongsTo(ServiceType::class);
    }

    /**
     * Function scopeForServiceType
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param                                       $serviceTypeIds
     *
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeForServiceType(Builder $query, $serviceTypeIds): Builder
    {
        if (is_array($serviceTypeIds) && count($serviceTypeIds) > 0) {
            $query->whereIn('service_type_id', $serviceTypeIds);
        } elseif ($serviceTypeIds) {
            $query->where('service_type_id', $serviceTypeIds);
        }

        return $query;
    }

    /**
     * Function documents
     *
     * @return \Illuminate\Database\Eloquent\Relations\MorphMany
     */
    public function documents(): MorphMany
    {
        return $this->morphMany(Document::class, 'documentable');
    }

    /**
     * Perform any actions required after the model boots.
     *
     * @return void
     * @noinspection PhpMissingParentCallCommonInspection
     */
    protected static function booted(): void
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
