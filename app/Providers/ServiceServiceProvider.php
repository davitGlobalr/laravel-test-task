<?php

namespace App\Providers;

use App\Contract\Repositories\TicketRepositoryContract;
use App\Contract\Services\CustomerServiceContract;
use App\Contract\Services\TicketServiceContract;
use App\Services\CustomerService;
use App\Services\TicketService;
use Illuminate\Support\ServiceProvider;

class ServiceServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(TicketServiceContract::class, TicketService::class);
        $this->app->bind(CustomerServiceContract::class, CustomerService::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
