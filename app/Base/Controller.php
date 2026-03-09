<?php
// phpcs:ignore
namespace App\Base;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\View;

/**
 * Controller
 *
 * Root base controller. All controllers ultimately extend this.
 *
 * @category Controller
 * @package  App\Base
 * @author   Dev <dev@learning.local>
 * @license  https://www.gnu.org/licenses/gpl-3.0.html GNU General Public License
 * @link     https://learning.local
 */
class Controller extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;

    /**
     * Repository instance
     *
     * @var mixed
     */
    protected static $cls;

    /**
     * Entity information
     *
     * @var object|null
     */
    protected static $information;

    /**
     * HTTP status constants
     */
    const SUCCESS = Constant::SUCCESS;
    const OK = Constant::OK;
    const CREATED = Constant::CREATED;
    const BAD_REQUEST = Constant::BAD_REQUEST;
    const NOT_FOUND_ERR = Constant::PAGE_NOT_FOUND;
    const INTERNAL_SERVER_ERROR = Constant::INTERNAL_SERVER_ERROR;

    /**
     * Share data to all views
     *
     * @param array $array : Key-value pairs to share
     *
     * @return void
     */
    public function setViewShare(array $array): void
    {
        View::share($array);
    }

    /**
     * Filter empty values from request args
     *
     * @param array $args             : Request arguments
     * @param bool  $isMultiDimension : Whether to handle nested arrays
     *
     * @return object
     */
    public function filterArgs(array $args, bool $isMultiDimension = false): object
    {
        $filtered = array_filter($args, function ($value) {
            return $value !== '' && $value !== null;
        });
        return (object) $filtered;
    }

    /**
     * Handle exception logging
     *
     * @param \Throwable $e : Exception
     *
     * @return void
     */
    public function handleException(\Throwable $e): void
    {
        logger()->error($e->getMessage(), [
            'file' => $e->getFile(),
            'line' => $e->getLine(),
        ]);
    }
}
