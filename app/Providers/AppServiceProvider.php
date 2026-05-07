<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;

// Models
use App\Models\User;
use App\Models\Task;

// Repositories
use App\Repositories\Interfaces\TaskRepositoryInterface;
use App\Repositories\Interfaces\UserRepositoryInterface;
use App\Repositories\Interfaces\ActivityLogRepositoryInterface;
use App\Repositories\TaskRepository;
use App\Repositories\UserRepository;
use App\Repositories\ActivityLogRepository;

// Policies & Observers
use App\Policies\TaskPolicy;
use App\Observers\TaskObserver;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(
            TaskRepositoryInterface::class,
            TaskRepository::class
        );

        $this->app->bind(
            UserRepositoryInterface::class,
            UserRepository::class
        );

        $this->app->bind(
            ActivityLogRepositoryInterface::class,
            ActivityLogRepository::class
        );
    }

    public function boot(): void
    {
        // Observer Register
        Task::observe(TaskObserver::class);

        // Policy Register
        Gate::policy(Task::class, TaskPolicy::class);

        // Gates
        Gate::define('manage-users', function (User $user) {
            return $user->isAdmin();
        });

        Gate::define('create-task', function (User $user) {
            return $user->isAdmin() || $user->isManager();
        });

        Gate::define('delete-task', function (User $user) {
            return $user->isAdmin();
        });

        Gate::define('view-all-tasks', function (User $user) {
            return $user->isAdmin() || $user->isManager();
        });
    }
}