<?php
declare(strict_types = 1);
namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Class Traveler
 *
 * @package   App\Models
 * @property int                                                                     $id
 * @property string                                                                  $name
 * @property string                                                                  $email
 * @property string|null                                                             $logo
 * @property string|null                                                             $signature
 * @property string|null                                                             $stamp
 * @property string                                                                  $address
 * @property string                                                                  $contact_no
 * @property string|null                                                             $website
 * @property \Illuminate\Support\Carbon|null                                         $created_at
 * @property \Illuminate\Support\Carbon|null                                         $updated_at
 * @author    Faisal Shah <faisalshah4004@gmail.com>
 * @copyright Paper Maker
 * @version   1.0
 * @method static create(array $data)
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Client>  $clients
 * @property-read int|null                                                           $clients_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Company> $companies
 * @property-read int|null                                                           $companies_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Invoice> $invoices
 * @property-read int|null                                                           $invoices_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Payment> $payments
 * @property-read int|null                                                           $payments_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\User>    $users
 * @property-read int|null                                                           $users_count
 * @method static Builder|Traveler newModelQuery()
 * @method static Builder|Traveler newQuery()
 * @method static Builder|Traveler query()
 * @method static Builder|Traveler whereAddress($value)
 * @method static Builder|Traveler whereContactNo($value)
 * @method static Builder|Traveler whereCreatedAt($value)
 * @method static Builder|Traveler whereEmail($value)
 * @method static Builder|Traveler whereId($value)
 * @method static Builder|Traveler whereLogo($value)
 * @method static Builder|Traveler whereName($value)
 * @method static Builder|Traveler whereSignature($value)
 * @method static Builder|Traveler whereStamp($value)
 * @method static Builder|Traveler whereUpdatedAt($value)
 * @method static Builder|Traveler whereWebsite($value)
 */
class Traveler extends BaseModel
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'logo',
        'signature',
        'stamp',
        'address',
        'contact_no',
        'website'
    ];

    /**
     * Function users
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    /**
     * Function clients
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function clients(): HasMany
    {
        return $this->hasMany(Client::class);
    }

    /**
     * Function companies
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function companies(): HasMany
    {
        return $this->hasMany(Company::class);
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
     * Function payments
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    /**
     * Perform any actions required after the model boots.
     *
     * @return void
     * @noinspection PhpMissingParentCallCommonInspection
     */
    protected static function booted(): void
    {
        static::deleting(function ($traveler) {
            deleteFile($traveler->logo);
            deleteFile($traveler->signature);
            deleteFile($traveler->stamp);
        });
    }
}
