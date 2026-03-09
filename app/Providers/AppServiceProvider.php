<?php
// phpcs:ignore
namespace App\Providers;

use Illuminate\Support\ServiceProvider;

/**
 * AppServiceProvider
 *
 * Registers view and lang namespaces dynamically from config/https.php.
 *
 * @category Provider
 * @package  App\Providers
 * @author   Dev <dev@learning.local>
 * @license  https://www.gnu.org/licenses/gpl-3.0.html GNU General Public License
 * @link     https://learning.local
 */
class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * Registers view and lang namespaces for each HTTP module.
     *
     * @return void
     */
    public function boot(): void
    {
        // Register HTTP module namespaces from config/https.php
        $modules = config('https', []);
        foreach ($modules as $namespace => $folder) {
            $basePath = app_path("Http/{$folder}");
            $this->app['view']->addNamespace($namespace, "{$basePath}/View");

            if (is_dir("{$basePath}/Lang")) {
                $this->app['translator']->addNamespace($namespace, "{$basePath}/Lang");
            }
        }

        // Register resources namespace (rsc::)
        $this->app['view']->addNamespace('rsc', resource_path('views'));
    }
}
