<?php
// phpcs:ignore
namespace App\Base;

/**
 * Constant
 *
 * Central constants registry. Access via Constant:: alias.
 *
 * @category Constant
 * @package  App\Base
 * @author   Dev <dev@learning.local>
 * @license  https://www.gnu.org/licenses/gpl-3.0.html GNU General Public License
 * @link     https://learning.local
 */
class Constant
{
    /**
     * HTTP status codes
     */
    const SUCCESS = 0;
    const OK = 200;
    const CREATED = 201;
    const NO_CONTENT = 204;
    const BAD_REQUEST = 400;
    const UNAUTHORIZED = 401;
    const FORBIDDEN = 403;
    const PAGE_NOT_FOUND = 404;
    const CONFLICT = 409;
    const INTERNAL_SERVER_ERROR = 500;

    /**
     * Record status
     */
    const STATUS_ALL = -1;
    const STATUS_PENDING = 0;
    const STATUS_ACTIVE = 1;
    const STATUS_INACTIVE = 2;
    const STATUS_DELETED = 4;

    /**
     * Order by
     */
    const ORDER_BY = 'asc';
    const ORDER_BY_DESC = 'desc';

    /**
     * Pagination
     */
    const DEFAULT_LIMIT = 20;
}
