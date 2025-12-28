<?php

namespace App\Providers;

use Illuminate\Database\Eloquent\Model; // <--- Pastikan baris ini ada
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
        // Mengaktifkan "Strict Mode" saat di Local / Development
        // Ini akan memunculkan error jika ada pelanggaran keamanan Mass Assignment
        Model::shouldBeStrict(! $this->app->isProduction());
    }
}