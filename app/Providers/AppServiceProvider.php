<?php

namespace App\Providers;

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        if (!$this->app->runningInConsole() && !$this->app->runningUnitTests()) {
            try {
                $files = glob(database_path('migrations/*.php')) ?: [];
                $hash = md5(implode('|', $files));
                $lockFile = storage_path('framework/auto_migrate.hash');

                if (!file_exists($lockFile) || trim((string) @file_get_contents($lockFile)) !== $hash) {
                    Artisan::call('migrate', ['--force' => true]);
                    @file_put_contents($lockFile, $hash);
                }
            } catch (\Throwable $e) {
                // Ignore to prevent blocking web requests if DB is temporarily unavailable
            }
        }
    }
}
