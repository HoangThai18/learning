<?php
// phpcs:ignore
namespace App\Base;

use Illuminate\Database\Eloquent\Model as EloquentModel;
use Throwable;

/**
 * Model
 *
 * Root base model. Extends Eloquent, adds singleton pattern and format hook.
 *
 * @category Model
 * @package  App\Base
 * @author   Dev <dev@learning.local>
 * @license  https://www.gnu.org/licenses/gpl-3.0.html GNU General Public License
 * @link     https://learning.local
 */
class Model extends EloquentModel
{
    /**
     * Singleton instances
     *
     * @var array
     */
    protected static $instances = [];

    /**
     * Get singleton instance
     *
     * @return static
     */
    public static function getInstance(): static
    {
        $class = static::class;
        if (!isset(static::$instances[$class])) {
            static::$instances[$class] = new static();
        }
        return static::$instances[$class];
    }

    /**
     * Default format for single item
     *
     * @param mixed $item : Raw DB item
     *
     * @return object
     */
    protected static function format($item): object
    {
        return (object) $item;
    }

    /**
     * Transform array of items using format()
     *
     * @param array    $items : Array of raw items
     * @param callable $func  : Optional custom format function
     *
     * @return array
     */
    public static function transform(array $items, callable $func = null): array
    {
        $formatter = $func ?? [static::class, 'format'];
        return array_map($formatter, $items);
    }

    /**
     * Handle exception logging
     *
     * @param Throwable $e : Exception
     *
     * @return void
     */
    public function handleException(Throwable $e): void
    {
        logger()->error($e->getMessage(), [
            'file' => $e->getFile(),
            'line' => $e->getLine(),
        ]);
    }
}
