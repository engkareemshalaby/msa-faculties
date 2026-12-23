<?php

use App\Http\Controllers\Admin\AcademicProgramController;
use App\Http\Controllers\Admin\AccreditationController;
use App\Http\Controllers\Admin\ActivityLogController;
use App\Http\Controllers\Admin\AnalyticsController;
use App\Http\Controllers\Admin\ContextController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DepartmentController;
use App\Http\Controllers\Admin\EventController;
use App\Http\Controllers\Admin\FacilityController;
use App\Http\Controllers\Admin\FacultyController;
use App\Http\Controllers\Admin\FaqController;
use App\Http\Controllers\Admin\MediaController;
use App\Http\Controllers\Admin\MenuController;
use App\Http\Controllers\Admin\NewsController;
use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\ResearchController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\SeoController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\Auth\TwoFactorChallengeController;
use App\Http\Controllers\PublicTenantController;
use App\Services\TenantContext;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Locale switcher (available on guest & authenticated pages)
Route::get('/locale/{locale}', [ContextController::class, 'switchLocale'])->name('locale.switch');

// Root route: resolves faculty domain if non-central host, otherwise routes to centralized dashboard/login
Route::get('/', function (Request $request, TenantContext $tenantContext) {
    $host = $request->getHost();
    if (! $tenantContext->isCentralHost($host)) {
        $faculty = $tenantContext->resolveFromHost($host);
        if (! $faculty || ! $faculty->is_active) {
            abort(404, __('cms.errors.unknown_tenant_domain'));
        }
        $tenantContext->setFaculty($faculty, 'host');
        if ($faculty->maintenance_mode) {
            return response()->view('public.maintenance', ['faculty' => $faculty], 503);
        }

        return app(PublicTenantController::class)->renderFacultyHome($faculty);
    }

    return auth()->check()
        ? redirect()->route('admin.dashboard')
        : redirect()->route('login');
})->name('home');

// Convenient local development faculty tenant URLs & SEO endpoints
Route::prefix(trim((string) config('tenancy.local_dev_prefix', 'faculty'), '/').'/{faculty_slug}')
    ->middleware(['public.tenant'])
    ->group(function (): void {
        Route::get('/', [PublicTenantController::class, 'home'])->name('public.faculty.home');
        Route::get('/robots.txt', [PublicTenantController::class, 'robots'])->name('public.faculty.robots');
        Route::get('/sitemap.xml', [PublicTenantController::class, 'sitemap'])->name('public.faculty.sitemap');
        Route::get('/about', [PublicTenantController::class, 'about'])->name('public.faculty.about');
        Route::get('/programs', [PublicTenantController::class, 'programsIndex'])->name('public.faculty.programs.index');
        Route::get('/programs/{program_slug}', [PublicTenantController::class, 'program'])->name('public.faculty.program');
        Route::get('/facilities', [PublicTenantController::class, 'facilitiesIndex'])->name('public.faculty.facilities.index');
        Route::get('/research', [PublicTenantController::class, 'researchIndex'])->name('public.faculty.research.index');
        Route::get('/staff', [PublicTenantController::class, 'staffIndex'])->name('public.faculty.staff.index');
        Route::get('/news', [PublicTenantController::class, 'newsIndex'])->name('public.faculty.news.index');
        Route::get('/news/{news_slug}', [PublicTenantController::class, 'newsShow'])->name('public.faculty.news.show');
        Route::get('/events', [PublicTenantController::class, 'eventsIndex'])->name('public.faculty.events.index');
        Route::get('/events/{event_slug}', [PublicTenantController::class, 'eventShow'])->name('public.faculty.events.show');
        Route::get('/p/{page_slug}', [PublicTenantController::class, 'pageShow'])->name('public.faculty.page');
        Route::get('/{page_slug}', [PublicTenantController::class, 'pageShow'])->name('public.faculty.page.direct');
    });

// Authentication Routes
Route::middleware('guest')->group(function (): void {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.store');
    Route::get('/forgot-password', [PasswordResetController::class, 'showForgotForm'])->name('password.request');
    Route::post('/forgot-password', [PasswordResetController::class, 'sendResetLink'])->name('password.email');
    Route::get('/reset-password/{token}', [PasswordResetController::class, 'showResetForm'])->name('password.reset');
    Route::post('/reset-password', [PasswordResetController::class, 'reset'])->name('password.update');
});

Route::middleware('auth')->group(function (): void {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
    Route::get('/two-factor-challenge', [TwoFactorChallengeController::class, 'show'])->name('two-factor.challenge');
    Route::post('/two-factor-challenge', [TwoFactorChallengeController::class, 'verify'])->name('two-factor.verify');
});

// Centralized Administration Dashboard
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', '2fa', 'admin.tenant'])
    ->group(function (): void {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/search', [DashboardController::class, 'search'])->name('search');
        Route::post('/context/faculty', [ContextController::class, 'switchFaculty'])->name('context.faculty');

        // Account & 2FA
        Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
        Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
        Route::post('/profile/2fa/initiate', [ProfileController::class, 'initiateTwoFactor'])->name('profile.2fa.initiate');
        Route::post('/profile/2fa/confirm', [ProfileController::class, 'confirmTwoFactor'])->name('profile.2fa.confirm');
        Route::delete('/profile/2fa', [ProfileController::class, 'disableTwoFactor'])->name('profile.2fa.disable');

        // Analytics & Tracking
        Route::get('/analytics', [AnalyticsController::class, 'index'])->middleware('permission:analytics.view')->name('analytics.index');
        Route::get('/analytics/export', [AnalyticsController::class, 'exportCsv'])->middleware('permission:analytics.export')->name('analytics.export');
        Route::put('/analytics/integrations/{provider}', [AnalyticsController::class, 'updateIntegration'])->middleware('permission:analytics.manage_settings')->name('analytics.integrations.update');

        // Faculties & Domains
        Route::get('/faculties', [FacultyController::class, 'index'])->middleware('permission:faculties.view')->name('faculties.index');
        Route::get('/faculties/create', [FacultyController::class, 'create'])->middleware('permission:faculties.create')->name('faculties.create');
        Route::post('/faculties', [FacultyController::class, 'store'])->middleware('permission:faculties.create')->name('faculties.store');
        Route::get('/faculties/{faculty}/edit', [FacultyController::class, 'edit'])->middleware('permission:faculties.edit')->name('faculties.edit');
        Route::put('/faculties/{faculty}', [FacultyController::class, 'update'])->middleware('permission:faculties.edit')->name('faculties.update');
        Route::patch('/faculties/{faculty}/toggle', [FacultyController::class, 'toggleStatus'])->middleware('permission:faculties.edit')->name('faculties.toggle');
        Route::delete('/faculties/{faculty}', [FacultyController::class, 'destroy'])->middleware('permission:faculties.delete')->name('faculties.destroy');
        Route::post('/faculties/{faculty}/domains', [FacultyController::class, 'storeDomain'])->middleware('permission:faculties.edit')->name('faculties.domains.store');
        Route::delete('/faculties/{faculty}/domains/{domain}', [FacultyController::class, 'destroyDomain'])->middleware('permission:faculties.edit')->name('faculties.domains.destroy');

        // Users
        Route::get('/users', [UserController::class, 'index'])->middleware('permission:users.view')->name('users.index');
        Route::get('/users/create', [UserController::class, 'create'])->middleware('permission:users.create')->name('users.create');
        Route::post('/users', [UserController::class, 'store'])->middleware('permission:users.create')->name('users.store');
        Route::get('/users/{user}/edit', [UserController::class, 'edit'])->middleware('permission:users.edit')->name('users.edit');
        Route::put('/users/{user}', [UserController::class, 'update'])->middleware('permission:users.edit')->name('users.update');
        Route::delete('/users/{user}', [UserController::class, 'destroy'])->middleware('permission:users.delete')->name('users.destroy');

        // Roles & Permissions
        Route::get('/roles', [RoleController::class, 'index'])->middleware('permission:roles.view')->name('roles.index');
        Route::get('/roles/create', [RoleController::class, 'create'])->middleware('permission:roles.create')->name('roles.create');
        Route::post('/roles', [RoleController::class, 'store'])->middleware('permission:roles.create')->name('roles.store');
        Route::get('/roles/{role}/edit', [RoleController::class, 'edit'])->middleware('permission:roles.edit')->name('roles.edit');
        Route::put('/roles/{role}', [RoleController::class, 'update'])->middleware('permission:roles.edit')->name('roles.update');
        Route::delete('/roles/{role}', [RoleController::class, 'destroy'])->middleware('permission:roles.delete')->name('roles.destroy');

        // Media Library
        Route::get('/media', [MediaController::class, 'index'])->middleware('permission:media.view')->name('media.index');
        Route::get('/media/picker', [MediaController::class, 'picker'])->middleware('permission:media.view')->name('media.picker');
        Route::post('/media', [MediaController::class, 'store'])->middleware('permission:media.create')->name('media.store');
        Route::post('/media/bulk', [MediaController::class, 'bulk'])->middleware('permission:media.delete')->name('media.bulk');
        Route::put('/media/{medium}', [MediaController::class, 'update'])->middleware('permission:media.edit')->name('media.update');
        Route::delete('/media/{medium}', [MediaController::class, 'destroy'])->middleware('permission:media.delete')->name('media.destroy');
        Route::post('/media/folders', [MediaController::class, 'storeFolder'])->middleware('permission:media.create')->name('media.folders.store');

        // Pages & Block Page Builder
        Route::get('/pages', [PageController::class, 'index'])->middleware('permission:pages.view')->name('pages.index');
        Route::get('/pages/create', [PageController::class, 'create'])->middleware('permission:pages.create')->name('pages.create');
        Route::post('/pages', [PageController::class, 'store'])->middleware('permission:pages.create')->name('pages.store');
        Route::get('/pages/{page}/edit', [PageController::class, 'edit'])->middleware('permission:pages.edit')->name('pages.edit');
        Route::put('/pages/{page}', [PageController::class, 'update'])->middleware('permission:pages.edit')->name('pages.update');
        Route::get('/pages/{page}/preview', [PageController::class, 'preview'])->middleware('permission:pages.view')->name('pages.preview');
        Route::delete('/pages/{page}', [PageController::class, 'destroy'])->middleware('permission:pages.delete')->name('pages.destroy');
        Route::post('/pages/{id}/restore', [PageController::class, 'restore'])->middleware('permission:pages.restore')->name('pages.restore');
        Route::get('/pages/{page}/builder', [PageController::class, 'builder'])->middleware('permission:pages.edit')->name('pages.builder');
        Route::post('/pages/{page}/sections', [PageController::class, 'storeSection'])->middleware('permission:pages.edit')->name('pages.sections.store');
        Route::put('/pages/{page}/sections/{section}', [PageController::class, 'updateSection'])->middleware('permission:pages.edit')->name('pages.sections.update');
        Route::patch('/pages/{page}/sections/{section}/toggle', [PageController::class, 'toggleSection'])->middleware('permission:pages.edit')->name('pages.sections.toggle');
        Route::post('/pages/{page}/sections/reorder', [PageController::class, 'reorderSections'])->middleware('permission:pages.edit')->name('pages.sections.reorder');
        Route::delete('/pages/{page}/sections/{section}', [PageController::class, 'destroySection'])->middleware('permission:pages.edit')->name('pages.sections.destroy');

        // Navigation Menus
        Route::get('/menus', [MenuController::class, 'index'])->middleware('permission:menus.view')->name('menus.index');
        Route::post('/menus', [MenuController::class, 'store'])->middleware('permission:menus.create')->name('menus.store');
        Route::get('/menus/{menu}/edit', [MenuController::class, 'edit'])->middleware('permission:menus.edit')->name('menus.edit');
        Route::put('/menus/{menu}', [MenuController::class, 'update'])->middleware('permission:menus.edit')->name('menus.update');
        Route::delete('/menus/{menu}', [MenuController::class, 'destroy'])->middleware('permission:menus.delete')->name('menus.destroy');
        Route::post('/menus/{menu}/items', [MenuController::class, 'storeItem'])->middleware('permission:menus.edit')->name('menus.items.store');
        Route::put('/menus/{menu}/items/{item}', [MenuController::class, 'updateItem'])->middleware('permission:menus.edit')->name('menus.items.update');
        Route::post('/menus/{menu}/items/reorder', [MenuController::class, 'reorderItems'])->middleware('permission:menus.edit')->name('menus.items.reorder');
        Route::delete('/menus/{menu}/items/{item}', [MenuController::class, 'destroyItem'])->middleware('permission:menus.edit')->name('menus.items.destroy');

        // News
        Route::get('/news', [NewsController::class, 'index'])->middleware('permission:news.view')->name('news.index');
        Route::get('/news/create', [NewsController::class, 'create'])->middleware('permission:news.create')->name('news.create');
        Route::post('/news', [NewsController::class, 'store'])->middleware('permission:news.create')->name('news.store');
        Route::post('/news/bulk', [NewsController::class, 'bulk'])->middleware('permission:news.edit|news.publish|news.approve|news.delete')->name('news.bulk');
        Route::get('/news/{news}/edit', [NewsController::class, 'edit'])->middleware('permission:news.edit')->name('news.edit');
        Route::put('/news/{news}', [NewsController::class, 'update'])->middleware('permission:news.edit')->name('news.update');
        Route::get('/news/{news}/preview', [NewsController::class, 'preview'])->middleware('permission:news.view')->name('news.preview');
        Route::delete('/news/{news}', [NewsController::class, 'destroy'])->middleware('permission:news.delete')->name('news.destroy');
        Route::post('/news/{id}/restore', [NewsController::class, 'restore'])->middleware('permission:news.restore')->name('news.restore');

        // Events
        Route::get('/events', [EventController::class, 'index'])->middleware('permission:events.view')->name('events.index');
        Route::get('/events/create', [EventController::class, 'create'])->middleware('permission:events.create')->name('events.create');
        Route::post('/events', [EventController::class, 'store'])->middleware('permission:events.create')->name('events.store');
        Route::get('/events/{event}/edit', [EventController::class, 'edit'])->middleware('permission:events.edit')->name('events.edit');
        Route::put('/events/{event}', [EventController::class, 'update'])->middleware('permission:events.edit')->name('events.update');
        Route::delete('/events/{event}', [EventController::class, 'destroy'])->middleware('permission:events.delete')->name('events.destroy');

        // Academic & Institutional Modules
        Route::get('/departments', [DepartmentController::class, 'index'])->middleware('permission:departments.view')->name('departments.index');
        Route::get('/departments/create', [DepartmentController::class, 'create'])->middleware('permission:departments.create')->name('departments.create');
        Route::post('/departments', [DepartmentController::class, 'store'])->middleware('permission:departments.create')->name('departments.store');
        Route::get('/departments/{department}/edit', [DepartmentController::class, 'edit'])->middleware('permission:departments.edit')->name('departments.edit');
        Route::put('/departments/{department}', [DepartmentController::class, 'update'])->middleware('permission:departments.edit')->name('departments.update');
        Route::delete('/departments/{department}', [DepartmentController::class, 'destroy'])->middleware('permission:departments.delete')->name('departments.destroy');

        Route::get('/programs', [AcademicProgramController::class, 'index'])->middleware('permission:programs.view')->name('programs.index');
        Route::get('/programs/create', [AcademicProgramController::class, 'create'])->middleware('permission:programs.create')->name('programs.create');
        Route::post('/programs', [AcademicProgramController::class, 'store'])->middleware('permission:programs.create')->name('programs.store');
        Route::get('/programs/{program}/edit', [AcademicProgramController::class, 'edit'])->middleware('permission:programs.edit')->name('programs.edit');
        Route::put('/programs/{program}', [AcademicProgramController::class, 'update'])->middleware('permission:programs.edit')->name('programs.update');
        Route::delete('/programs/{program}', [AcademicProgramController::class, 'destroy'])->middleware('permission:programs.delete')->name('programs.destroy');

        Route::get('/research', [ResearchController::class, 'index'])->middleware('permission:research.view')->name('research.index');
        Route::get('/research/create', [ResearchController::class, 'create'])->middleware('permission:research.create')->name('research.create');
        Route::post('/research', [ResearchController::class, 'store'])->middleware('permission:research.create')->name('research.store');
        Route::get('/research/{research}/edit', [ResearchController::class, 'edit'])->middleware('permission:research.edit')->name('research.edit');
        Route::put('/research/{research}', [ResearchController::class, 'update'])->middleware('permission:research.edit')->name('research.update');
        Route::delete('/research/{research}', [ResearchController::class, 'destroy'])->middleware('permission:research.delete')->name('research.destroy');

        Route::get('/facilities', [FacilityController::class, 'index'])->middleware('permission:facilities.view')->name('facilities.index');
        Route::get('/facilities/create', [FacilityController::class, 'create'])->middleware('permission:facilities.create')->name('facilities.create');
        Route::post('/facilities', [FacilityController::class, 'store'])->middleware('permission:facilities.create')->name('facilities.store');
        Route::get('/facilities/{facility}/edit', [FacilityController::class, 'edit'])->middleware('permission:facilities.edit')->name('facilities.edit');
        Route::put('/facilities/{facility}', [FacilityController::class, 'update'])->middleware('permission:facilities.edit')->name('facilities.update');
        Route::delete('/facilities/{facility}', [FacilityController::class, 'destroy'])->middleware('permission:facilities.delete')->name('facilities.destroy');

        Route::get('/accreditations', [AccreditationController::class, 'index'])->middleware('permission:accreditations.view')->name('accreditations.index');
        Route::get('/accreditations/create', [AccreditationController::class, 'create'])->middleware('permission:accreditations.create')->name('accreditations.create');
        Route::post('/accreditations', [AccreditationController::class, 'store'])->middleware('permission:accreditations.create')->name('accreditations.store');
        Route::get('/accreditations/{accreditation}/edit', [AccreditationController::class, 'edit'])->middleware('permission:accreditations.edit')->name('accreditations.edit');
        Route::put('/accreditations/{accreditation}', [AccreditationController::class, 'update'])->middleware('permission:accreditations.edit')->name('accreditations.update');
        Route::delete('/accreditations/{accreditation}', [AccreditationController::class, 'destroy'])->middleware('permission:accreditations.delete')->name('accreditations.destroy');

        Route::get('/faqs', [FaqController::class, 'index'])->middleware('permission:faqs.view')->name('faqs.index');
        Route::get('/faqs/create', [FaqController::class, 'create'])->middleware('permission:faqs.create')->name('faqs.create');
        Route::post('/faqs', [FaqController::class, 'store'])->middleware('permission:faqs.create')->name('faqs.store');
        Route::get('/faqs/{faq}/edit', [FaqController::class, 'edit'])->middleware('permission:faqs.edit')->name('faqs.edit');
        Route::put('/faqs/{faq}', [FaqController::class, 'update'])->middleware('permission:faqs.edit')->name('faqs.update');
        Route::delete('/faqs/{faq}', [FaqController::class, 'destroy'])->middleware('permission:faqs.delete')->name('faqs.destroy');

        // SEO & Redirects
        Route::get('/seo', [SeoController::class, 'index'])->middleware('permission:seo.view')->name('seo.index');
        Route::put('/seo', [SeoController::class, 'update'])->middleware('permission:seo.edit|seo.manage_settings')->name('seo.update');
        Route::post('/seo/redirects', [SeoController::class, 'storeRedirect'])->middleware('permission:seo.edit|seo.manage_settings')->name('seo.redirects.store');
        Route::delete('/seo/redirects/{redirect}', [SeoController::class, 'destroyRedirect'])->middleware('permission:seo.edit|seo.manage_settings')->name('seo.redirects.destroy');

        // Activity Log (Read-only & Immutable)
        Route::get('/activity-logs', [ActivityLogController::class, 'index'])->middleware('permission:activity_logs.view')->name('activity-logs.index');
        Route::get('/activity-logs/export', [ActivityLogController::class, 'export'])->middleware('permission:activity_logs.export')->name('activity-logs.export');

        // System Settings Center (11 Tabs)
        Route::get('/settings', [SettingsController::class, 'index'])->middleware('permission:settings.view')->name('settings.index');
        Route::put('/settings/{tab}', [SettingsController::class, 'update'])->middleware('permission:settings.manage_settings|faculties.manage_settings')->name('settings.update');
        Route::post('/settings/email/test', [SettingsController::class, 'testEmail'])->middleware('permission:settings.manage_settings')->name('settings.email.test');
    });
