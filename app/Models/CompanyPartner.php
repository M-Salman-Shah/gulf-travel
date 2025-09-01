<?php
declare(strict_types = 1);
namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * @property int                             $id
 * @property int                             $partner_id
 * @property int                             $company_id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static Builder|CompanyPartner newModelQuery()
 * @method static Builder|CompanyPartner newQuery()
 * @method static Builder|CompanyPartner query()
 * @method static Builder|CompanyPartner whereCompanyId($value)
 * @method static Builder|CompanyPartner whereCreatedAt($value)
 * @method static Builder|CompanyPartner whereId($value)
 * @method static Builder|CompanyPartner wherePartnerId($value)
 * @method static Builder|CompanyPartner whereUpdatedAt($value)
 */
class CompanyPartner extends BaseModel
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = ['company_id', 'partner_id'];
}
