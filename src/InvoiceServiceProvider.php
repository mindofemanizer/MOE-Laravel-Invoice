<?php

declare(strict_types=1);

namespace MOE\Invoice;

use Illuminate\Support\ServiceProvider;
use MOE\Invoice\Contracts\InvoiceNumberGeneratorInterface;
use MOE\Invoice\Services\InvoiceNumberGenerator;
use MOE\Invoice\Services\InvoiceService;

class InvoiceServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/../config/moe-invoice.php', 'moe-invoice');

        $this->app->singleton(InvoiceNumberGeneratorInterface::class, InvoiceNumberGenerator::class);
        $this->app->singleton(InvoiceService::class, InvoiceService::class);
    }

    public function boot(): void
    {
        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__ . '/../config/moe-invoice.php' => config_path('moe-invoice.php'),
            ], 'moe-invoice-config');

            $this->loadMigrationsFrom(__DIR__ . '/../database/migrations');
        }
    }
}
