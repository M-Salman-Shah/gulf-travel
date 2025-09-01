<?php
declare(strict_types = 1);
namespace App\Models;

use App\Traits\BelongsToTraveler;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

/**
 * Class Partner
 *
 * @package   App\Models
 * @property int                                                                                      $id
 * @property int|null                                                                                 $traveler_id
 * @property string                                                                                   $name
 * @property string|null                                                                              $email
 * @property string|null                                                                              $address
 * @property string|null                                                                              $contact
 * @property \Illuminate\Support\Carbon|null                                                          $created_at
 * @property \Illuminate\Support\Carbon|null                                                          $updated_at
 * @author    Faisal Shah <faisalshah4004@gmail.com>
 * @copyright Paper Maker
 * @version   1.0
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Company>                  $companies
 * @property-read int|null                                                                            $companies_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Spatie\Permission\Models\Permission> $permissions
 * @property-read int|null                                                                            $permissions_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Spatie\Permission\Models\Role>       $roles
 * @property-read int|null                                                                            $roles_count
 * @property-read \App\Models\Traveler|null                                                           $traveler
 * @method static Builder|Partner newModelQuery()
 * @method static Builder|Partner newQuery()
 * @method static Builder|Partner permission($permissions, $without = false)
 * @method static Builder|Partner query()
 * @method static Builder|Partner role($roles, $guard = null, $without = false)
 * @method static Builder|Partner whereAddress($value)
 * @method static Builder|Partner whereContact($value)
 * @method static Builder|Partner whereCreatedAt($value)
 * @method static Builder|Partner whereEmail($value)
 * @method static Builder|Partner whereId($value)
 * @method static Builder|Partner whereName($value)
 * @method static Builder|Partner whereTravelerId($value)
 * @method static Builder|Partner whereUpdatedAt($value)
 * @method static Builder|Partner withoutPermission($permissions)
 * @method static Builder|Partner withoutRole($roles, $guard = null)
 */
class Partner extends BaseModel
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
        'email',
        'address',
        'contact',
        'traveler_id'
    ];

    /**
     * Function companies
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function companies(): BelongsToMany
    {
        return $this->belongsToMany(Company::class);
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
}
