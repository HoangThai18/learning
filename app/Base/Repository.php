<?php
// phpcs:ignore
namespace App\Base;

use stdClass;

/**
 * Repository
 *
 * Extends Model. Adds Eloquent query builder helpers.
 *
 * @category Repository
 * @package  App\Base
 * @author   Dev <dev@learning.local>
 * @license  https://www.gnu.org/licenses/gpl-3.0.html GNU General Public License
 * @link     https://learning.local
 */
class Repository extends Model
{
    /**
     * Default sort field
     *
     * @var string
     */
    protected static $sortField = 'created_at';

    /**
     * Build date range filter on query
     *
     * @param mixed  $query : Eloquent query builder
     * @param string $field : Date field name
     * @param string $start : Start date
     * @param string $end   : End date
     *
     * @return void
     */
    public function buildDateRange(&$query, string $field, ?string $start, ?string $end): void
    {
        if ($start && $end) {
            $query->whereBetween($field, [$start, $end]);
        } elseif ($start) {
            $query->where($field, '>=', $start);
        } elseif ($end) {
            $query->where($field, '<=', $end);
        }
    }

    /**
     * Build order by clause
     *
     * @param mixed  $query : Eloquent query builder
     * @param string $field : Order field
     * @param string $type  : asc or desc
     *
     * @return void
     */
    public function buildOrderBy(&$query, string $field, string $type = Constant::ORDER_BY_DESC): void
    {
        $query->orderBy($field, $type);
    }

    /**
     * Calculate pagination offset
     *
     * @param int $page  : Current page
     * @param int $limit : Items per page
     *
     * @return int
     */
    public function getOffset(int $page, int $limit): int
    {
        return ($page - 1) * $limit;
    }
}
