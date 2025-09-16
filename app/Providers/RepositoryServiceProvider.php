<?php

namespace App\Providers;

use App\Contracts\TaskRepositoryInterface;
use App\Contracts\UserRepositoryInterface;
use App\Repositories\TaskRepository;
use App\Repositories\UserRepository;
use Illuminate\Support\ServiceProvider;

/**
 * Class RepositoryServiceProvider
 * 
 * Service provider for binding repository interfaces to their implementations.
 * Following Dependency Inversion Principle.
 */
class RepositoryServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        // Bind UserRepositoryInterface to UserRepository
        $this->app->bind(
            UserRepositoryInterface::class,
            UserRepository::class
        );

        // Bind TaskRepositoryInterface to TaskRepository
        $this->app->bind(
            TaskRepositoryInterface::class,
            TaskRepository::class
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
