<?php
declare(strict_types = 1);
namespace App\Traits;

use Illuminate\Database\Eloquent\Builder;
use Spatie\Permission\Traits\HasRoles;

/**
 * Trait BelongsToTraveler
 *
 * @package   App\Traits
 *
 * @author    Faisal Shah <faisalshah4004@gmail.com>
 *
 * @copyright 2025 CodeFlexTech.com
 * @version   1.0
 * @method static addGlobalScope(string $string, \Closure $param)
 */
trait BelongsToTraveler
{
    use HasRoles;

    /**
     * Function bootBelongsToTraveler
     */
    public static function bootBelongsToTraveler(): void
    {
        if (app()->runningInConsole() || !auth()->check()) {
            return;
        }

        static::addGlobalScope('Traveler', function (Builder $builder) {
            $user = auth()->user();

            if ($user && !$user->roles->contains('name', 'super_admin')) {
                $builder->where('traveler_id', $user->traveler_id);
            }
        });
    }
}
