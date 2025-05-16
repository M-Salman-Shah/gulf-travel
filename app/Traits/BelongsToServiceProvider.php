<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;

trait BelongsToServiceProvider
{
    public static function bootBelongsToServiceProvider()
    {
        // Avoid applying scope in console (e.g. php artisan)
        if (app()->runningInConsole() || !auth()->check()) {
            return;
        }

        static::addGlobalScope('provider', function (Builder $builder) {
            $user = auth()->user();

            if ($user && $user->role !== 'super_admin') {
                $builder->where('service_provider_id', $user->service_provider_id);
            }
        });
    }
}
