<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class RepositoryServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->bind(
            \App\Repositories\Interfaces\UserRepositoryInterface::class ,
            \App\Repositories\UserRepository::class
        );

        $this->app->bind(
            \App\Repositories\Interfaces\ContentRepositoryInterface::class ,
            \App\Repositories\ContentRepository::class
        );
        $this->app->bind(
            \App\Repositories\Interfaces\CampaignRepositoryInterface::class ,
            \App\Repositories\CampaignRepository::class
        );
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
    //
    }
}