<?php
declare(strict_types = 1);
namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * @method static Builder|CompanyPartner newModelQuery()
 * @method static Builder|CompanyPartner newQuery()
 * @method static Builder|CompanyPartner query()
 * @mixin \Eloquent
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
