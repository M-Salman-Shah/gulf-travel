<?php
declare(strict_types = 1);
namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

/**
 * Class BaseModel
 *
 * @package   App\Models
 *
 * @author    Faisal Shah <faisalshah4004@gmail.com>
 *
 * @copyright 2025 CodeFlexTech.com
 * @version   1.0
 * @method static Builder where(string|\Closure $column, string $operator = null, mixed $value = null, string $boolean = 'and')
 * @method static Builder orWhere(string|\Closure $column, string $operator = null, mixed $value = null)
 * @method static Builder whereIn(string $column, array $values, string $boolean = 'and', bool $not = false)
 * @method static Builder whereNotIn(string $column, array $values, string $boolean = 'and')
 * @method static Builder whereNull(string|array $columns, string $boolean = 'and')
 * @method static Builder whereNotNull(string|array $columns, string $boolean = 'and')
 * @method static Builder whereBetween(string $column, array $values, string $boolean = 'and', bool $not = false)
 * @method static Builder whereDate(string $column, string $operator, string|\DateTimeInterface $value)
 * @method static Builder whereMonth(string $column, string $operator, int $value)
 * @method static Builder whereYear(string $column, string $operator, int $value)
 *
 * @method static Builder select(mixed $columns = ['*'])
 * @method static Builder orderBy(string $column, string $direction = 'asc')
 * @method static Builder latest(string $column = 'created_at')
 * @method static Builder oldest(string $column = 'created_at')
 * @method static Builder limit(int $value)
 * @method static Builder offset(int $value)
 *
 * @method static Builder with($relations)
 * @method static Builder withCount($relations)
 *
 * @method static Collection pluck(string $column, string|null $key = null)
 * @method static Collection get(array|string $columns = ['*'])
 * @method static Model|static|null first(array|string $columns = ['*'])
 * @method static Model|static firstOrFail(array|string $columns = ['*'])
 * @method static Model|static|null find(mixed $id, array|string $columns = ['*'])
 * @method static Model|static findOrFail(mixed $id, array|string $columns = ['*'])
 *
 * @method static int count(string $columns = '*')
 * @method static mixed sum(string $column)
 * @method static mixed avg(string $column)
 * @method static mixed min(string $column)
 * @method static mixed max(string $column)
 *
 * @method static bool exists()
 * @method static bool doesntExist()
 *
 * @method static Builder create(array $attributes = [])
 * @method static Model update(array $values)
 * @method static int delete()
 *
 * @method static paginate(int $int)
 * @method static Builder|BaseModel newModelQuery()
 * @method static Builder|BaseModel newQuery()
 * @method static Builder|BaseModel query()
 * @mixin \Eloquent
 */
class BaseModel extends Model
{
    //custom and common functions will be added here
}
