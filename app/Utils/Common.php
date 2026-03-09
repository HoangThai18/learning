<?php
// phpcs:ignore
namespace App\Utils;

/**
 * Common
 *
 * Global utility class. All methods are static.
 *
 * @category Utility
 * @package  App\Utils
 * @author   Dev <dev@learning.local>
 * @license  https://www.gnu.org/licenses/gpl-3.0.html GNU General Public License
 * @link     https://learning.local
 */
class Common
{
    /**
     * Generate UUID v4
     *
     * @return string
     */
    public static function uuid(): string
    {
        return (string) \Illuminate\Support\Str::uuid();
    }

    /**
     * Create URL-safe slug
     *
     * @param string $text : Text to slugify
     *
     * @return string
     */
    public static function makeSlug(string $text): string
    {
        return \Illuminate\Support\Str::slug($text);
    }

    /**
     * Check if value is a non-empty string
     *
     * @param mixed $value : Value to check
     *
     * @return bool
     */
    public static function isNonEmptyString($value): bool
    {
        return is_string($value) && trim($value) !== '';
    }

    /**
     * Check if value is a non-empty array
     *
     * @param mixed $value : Value to check
     *
     * @return bool
     */
    public static function isNonEmptyArray($value): bool
    {
        return is_array($value) && count($value) > 0;
    }

    /**
     * Convert object to array via JSON
     *
     * @param mixed $obj : Object to convert
     *
     * @return array
     */
    public static function obj2Array($obj): array
    {
        return json_decode(json_encode($obj), true);
    }
}
