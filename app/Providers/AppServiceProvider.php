<?php

namespace App\Providers;

use App\Models\User;
use App\Services\ActivityLogger;
use App\Services\HtmlSanitizerService;
use App\Services\TenantContext;
use App\Services\TotpService;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(TenantContext::class);
        $this->app->singleton(ActivityLogger::class);
        $this->app->singleton(HtmlSanitizerService::class);
        $this->app->singleton(TotpService::class);
    }

    public function boot(): void
    {
        Paginator::useBootstrapFive();

        Gate::before(function (User $user, string $ability): ?bool {
            if ($user->is_active && $user->isSuperAdmin()) {
                return true;
            }

            if (str_contains($ability, '.')) {
                $facultyId = $this->app->make(TenantContext::class)->facultyId();

                return $user->hasPermission($ability, $facultyId) ? true : null;
            }

            return null;
        });

        Gate::define('access-faculty', function (User $user, int $facultyId): bool {
            return $user->is_active && $user->canAccessFaculty($facultyId);
        });

        Gate::define('access-all-faculties', function (User $user): bool {
            return $user->is_active && $user->hasGlobalAccess();
        });
    }
}
