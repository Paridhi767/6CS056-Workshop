<?php

namespace App\Providers;

use App\Models\User;
use App\Models\Course;
use Illuminate\Support\Facades\Gate;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Paginator::useBootstrapFive();

        // Define manage-course Gate
        Gate::define('manage-course', function (
            User $user,
            Course $course
        ) {

            return $user->role === 'admin'
                || $user->id === $course->user_id;

        });
    }
}