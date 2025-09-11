<?php
declare(strict_types = 1);
namespace App\Queries;

use App\Models\Client;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;

/**
 * Class ClientQuery
 *
 * @package   App\Queries
 *
 * @author    Faisal Shah <faisalshah4004@gmail.com>
 *
 * @copyright 2025 CodeFlexTech.com
 * @version   1.0
 */
class ClientQuery
{
    /**
     * Mapping of filters to their handlers.
     */
    protected static array $filterMap = [
        'client_name'     => 'filterByName',
        'dateRange'       => 'filterByDateRange',
        'service_type_id' => 'filterByServiceType',
        // Add new filters here in the future...
        // 'status' => 'filterByStatus',
        // 'company_id' => 'filterByCompany',
    ];

    /**
     * Apply filters to the Client query.
     *
     * @param array $filters
     *
     * @return Builder
     */
    public static function apply(array $filters): Builder
    {
        $query = Client::query()->with('company');
        foreach (self::$filterMap as $key => $method) {
            if (! empty($filters[$key]) && method_exists(__CLASS__, $method)) {
                $query = self::$method($query, $filters[$key]);
            }
        }

        return $query;
    }

    /**
     * Filter by client name.
     */
    protected static function filterByName(Builder $query, string $value): Builder
    {
        return $query->where('name', 'like', "%$value%");
    }

    /**
     * Filter by date range.
     */
    protected static function filterByDateRange(Builder $query, string $value): Builder
    {
        $dates     = explode(' - ', $value);
        $startDate = Carbon::parse(trim($dates[0]));
        $endDate   = Carbon::parse(trim($dates[1]))->endOfDay();

        return $query->whereBetween('created_at', [$startDate, $endDate]);
    }

    /**
     * Filter by service type.
     */
    protected static function filterByServiceType(Builder $query, $value): Builder
    {
        return $query->where('service_type_id', $value);
    }

    // Example future filters 👇

    /**
     * Function filterByStatus
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param string                                $status
     *
     * @return \Illuminate\Database\Eloquent\Builder
     */
    protected static function filterByStatus(Builder $query, string $status): Builder
    {
        return $query->where('status', $status);
    }

    /**
     * Function filterByCompany
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param int                                   $companyId
     *
     * @return \Illuminate\Database\Eloquent\Builder
     */
    protected static function filterByCompany(Builder $query, int $companyId): Builder
    {
        return $query->where('company_id', $companyId);
    }
}
