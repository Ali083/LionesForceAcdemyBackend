<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class HelperServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        // Load the helper file
        $helperFile = app_path('Helpers/ImageUploadHelper.php');
        
        if (file_exists($helperFile)) {
            require_once $helperFile;
        }
    }
}
