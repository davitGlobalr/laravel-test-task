<?php

namespace App\Providers;

use App\Contract\Repositories\CustomerRepositoryContract;
use App\Contract\Repositories\TicketRepositoryContract;
use App\Repositories\CustomerRepository;
use App\Repositories\TicketRepository;
use Illuminate\Support\ServiceProvider;

class RepositoryServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(TicketRepositoryContract::class, TicketRepository::class);
        $this->app->bind(CustomerRepositoryContract::class, CustomerRepository::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
