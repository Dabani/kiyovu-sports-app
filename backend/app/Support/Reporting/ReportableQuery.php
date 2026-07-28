<?php

namespace App\Support\Reporting;

use Illuminate\Contracts\Database\Eloquent\Builder;
use Illuminate\Http\Request;

/**
 * Requirement #7: every module's list screen needs search, filtering,
 * sorting, and pagination. Implemented once here and reused by every
 * module controller instead of hand-rolled per module.
 *
 * Usage in a controller:
 *
 *   $query = User::query()->with(['baseRole', 'accountStatus']);
 *   $results = ReportableQuery::apply($query, $request, [
 *       'searchable' => ['first_name', 'last_name', 'phone', 'email'],
 *       'filterable' => ['base_role_id', 'account_status_id', 'district_id'],
 *       'sortable'   => ['first_name', 'last_name', 'created_at'],
 *       'default_sort' => ['created_at', 'desc'],
 *   ]);
 *
 * Request params understood:
 *   q                search term, matched (LIKE) against every "searchable" column
 *   filter[column]   exact-match filter, only applied if column is in "filterable"
 *   sort             column name, must be in "sortable"
 *   direction        asc|desc
 *   per_page         default 15, capped at 200
 */
class ReportableQuery
{
    public static function apply(Builder $query, Request $request, array $config): Builder
    {
        $searchable = $config['searchable'] ?? [];
        $filterable = $config['filterable'] ?? [];
        $sortable = $config['sortable'] ?? [];
        [$defaultSortColumn, $defaultSortDirection] = $config['default_sort'] ?? ['id', 'desc'];

        // --- Search -----------------------------------------------------
        if ($request->filled('q') && $searchable) {
            $term = '%'.$request->string('q')->trim().'%';
            $query->where(function (Builder $q) use ($searchable, $term) {
                foreach ($searchable as $column) {
                    $q->orWhere($column, 'like', $term);
                }
            });
        }

        // --- Filters ------------------------------------------------------
        $filters = (array) $request->input('filter', []);
        foreach ($filters as $column => $value) {
            if ($value === null || $value === '' || ! in_array($column, $filterable, true)) {
                continue;
            }
            if (is_array($value)) {
                $query->whereIn($column, $value);
            } else {
                $query->where($column, $value);
            }
        }

        // --- Date range (used by module report screens on top of the list) -
        if ($request->filled('date_from') && in_array('created_at', $sortable, true)) {
            $query->whereDate('created_at', '>=', $request->string('date_from'));
        }
        if ($request->filled('date_to') && in_array('created_at', $sortable, true)) {
            $query->whereDate('created_at', '<=', $request->string('date_to'));
        }

        // --- Sort -----------------------------------------------------------
        $sortColumn = $request->string('sort', $defaultSortColumn)->toString();
        $sortDirection = $request->string('direction', $defaultSortDirection)->toString();
        if (! in_array($sortColumn, $sortable, true)) {
            $sortColumn = $defaultSortColumn;
        }
        $sortDirection = in_array(strtolower($sortDirection), ['asc', 'desc'], true) ? $sortDirection : 'asc';
        $query->orderBy($sortColumn, $sortDirection);

        return $query;
    }

    public static function perPage(Request $request): int
    {
        $perPage = (int) $request->input('per_page', 15);
        return max(1, min($perPage, 200));
    }
}
