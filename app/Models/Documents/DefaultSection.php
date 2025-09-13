<?php
declare(strict_types = 1);
namespace App\Models\Documents;

use App\Models\BaseModel;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * Class DefaultSection
 *
 * @property int $id
 * @property string $name
 * @property int $sort_order
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static Builder|DefaultSection newModelQuery()
 * @method static Builder|DefaultSection newQuery()
 * @method static Builder|DefaultSection query()
 * @method static Builder|DefaultSection whereCreatedAt($value)
 * @method static Builder|DefaultSection whereId($value)
 * @method static Builder|DefaultSection whereName($value)
 * @method static Builder|DefaultSection whereSortOrder($value)
 * @method static Builder|DefaultSection whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class DefaultSection extends BaseModel
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */

    protected $fillable = [
        'name',
        'sort_order',
        'documents',
    ];
    /**
     * The attributes that should be cast.
     *
     * @var array
     */
    protected $casts = [
        'documents' => 'array'
    ];
}
