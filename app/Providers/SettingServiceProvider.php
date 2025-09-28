<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Blade;
use App\Helpers\SettingHelper;

class SettingServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        // Registrar el helper como singleton
        $this->app->singleton('setting', function () {
            return new SettingHelper();
        });
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        // Agregar directiva de Blade para acceder a las configuraciones
        Blade::directive('setting', function ($expression) {
            return "<?php echo \\App\\Helpers\\SettingHelper::get({$expression}); ?>";
        });
    }
} 