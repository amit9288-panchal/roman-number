<?php

namespace App\Providers;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\ServiceProvider;
use App\Exceptions\RomanConversionException;
use App\Interfaces\RomanConverterInterface;
use App\Services\RomanConverterService;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Bind interface to service for dependency injection
        $this->app->bind(RomanConverterInterface::class, RomanConverterService::class);

        $this->app->bindMethod(RomanConversionException::class . '@report', function ($exception) {
            Log::warning('RomanConversionException: ' . $exception->getMessage());
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {

    }
}
