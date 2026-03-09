<?php

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Loads all HTTP module routes from config/https.php.
|
*/

// Load HTTP module routes
$modules = config('https', []);
foreach ($modules as $namespace => $folder) {
    $routeFile = app_path("Http/{$folder}/Route/Base.php");
    if (file_exists($routeFile)) {
        require $routeFile;
    }
}
