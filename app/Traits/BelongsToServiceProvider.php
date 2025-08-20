<?php
declare(strict_types = 1);
namespace App\Traits;

use Illuminate\Database\Eloquent\Builder;
use Spatie\Permission\Traits\HasRoles;

/**
 * Trait BelongsToServiceProvider
 *
 * @package   App\Traits
 *
 * @author    Faisal Shah <faisalshah4004@gmail.com>
 *
 * @copyright 2025 CodeFlexTech.com
 * @version   1.0
 */
trait BelongsToServiceProvider
{
    use HasRoles;

    public static function bootBelongsToServiceProvider()
    {
        if (app()->runningInConsole() || !auth()->check()) {
            return;
        }

        static::addGlobalScope('provider', function (Builder $builder) {
            $user = auth()->user();

            if ($user && !$user->roles->contains('name', 'super_admin')) {
                $builder->where('traveler_id', $user->traveler_id);
            }
        });
    }
}
