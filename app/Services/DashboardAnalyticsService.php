<?php

namespace App\Services;

use App\Models\AcademicProgram;
use App\Models\ActivityLog;
use App\Models\AnalyticsSetting;
use App\Models\Department;
use App\Models\Event;
use App\Models\Faculty;
use App\Models\Media;
use App\Models\News;
use App\Models\Page;
use App\Models\Research;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class DashboardAnalyticsService
{
    public function __construct(private readonly TenantContext $tenantContext) {}

    /**
     * @return array<string, mixed>
     */
    public function buildOverview(User $user, string $range = '90d', ?int $filterFacultyId = null): array
    {
        $facultyIds = $this->resolveScopeFacultyIds($user, $filterFacultyId);
        $since = $this->resolveRangeDate($range);

        $pagesQuery = Page::query()->whereIn('faculty_id', $facultyIds);
        $newsQuery = News::query()->whereIn('faculty_id', $facultyIds);
        $eventsQuery = Event::query()->whereIn('faculty_id', $facultyIds);
        $programsQuery = AcademicProgram::query()->whereIn('faculty_id', $facultyIds);
        $departmentsQuery = Department::query()->whereIn('faculty_id', $facultyIds);
        $researchQuery = Research::query()->whereIn('faculty_id', $facultyIds);
        $mediaQuery = Media::query()->where(function (Builder $q) use ($facultyIds): void {
            $q->whereIn('faculty_id', $facultyIds)->orWhere('is_shared', true);
        });

        if ($since !== null) {
            $pagesPeriod = (clone $pagesQuery)->where('created_at', '>=', $since)->count();
            $newsPeriod = (clone $newsQuery)->where('created_at', '>=', $since)->count();
            $eventsPeriod = (clone $eventsQuery)->where('created_at', '>=', $since)->count();
        } else {
            $pagesPeriod = (clone $pagesQuery)->count();
            $newsPeriod = (clone $newsQuery)->count();
            $eventsPeriod = (clone $eventsQuery)->count();
        }

        $kpis = [
            'faculties' => count($facultyIds),
            'pages' => (clone $pagesQuery)->count(),
            'news' => (clone $newsQuery)->count(),
            'events' => (clone $eventsQuery)->count(),
            'programs' => (clone $programsQuery)->count(),
            'departments' => (clone $departmentsQuery)->count(),
            'research' => (clone $researchQuery)->count(),
            'media' => (clone $mediaQuery)->count(),
            'users' => $user->hasGlobalAccess() && $filterFacultyId === null && $this->tenantContext->isAllFaculties()
                ? User::query()->count()
                : User::query()->whereHas('facultyAssignments', fn (Builder $q) => $q->whereIn('faculty_id', $facultyIds))->count(),
            'pending_reviews' => (clone $pagesQuery)->where('status', 'pending_review')->count()
                + (clone $newsQuery)->where('status', 'pending_review')->count()
                + (clone $eventsQuery)->where('status', 'pending_review')->count(),
            'period_delta' => [
                'pages' => $pagesPeriod,
                'news' => $newsPeriod,
                'events' => $eventsPeriod,
            ],
        ];

        $months = collect(range(5, 0))->map(fn (int $i): Carbon => now()->startOfMonth()->subMonths($i));
        $trendLabels = $months->map(fn (Carbon $m): string => $m->translatedFormat('M Y'))->all();
        $newsTrend = [];
        $eventsTrend = [];
        $pagesTrend = [];

        foreach ($months as $monthStart) {
            $monthEnd = (clone $monthStart)->endOfMonth();
            $newsTrend[] = News::query()->whereIn('faculty_id', $facultyIds)
                ->whereBetween('created_at', [$monthStart, $monthEnd])->count();
            $eventsTrend[] = Event::query()->whereIn('faculty_id', $facultyIds)
                ->whereBetween('created_at', [$monthStart, $monthEnd])->count();
            $pagesTrend[] = Page::query()->whereIn('faculty_id', $facultyIds)
                ->whereBetween('created_at', [$monthStart, $monthEnd])->count();
        }

        $facultyComparison = Faculty::query()
            ->whereIn('id', $facultyIds)
            ->withCount(['pages', 'news', 'events', 'academicPrograms'])
            ->orderBy('name_en')
            ->get();

        $recentActivity = ActivityLog::query()
            ->with(['user', 'faculty'])
            ->where(function (Builder $q) use ($facultyIds, $user): void {
                $q->whereIn('faculty_id', $facultyIds);
                if ($user->hasGlobalAccess() && $this->tenantContext->isAllFaculties()) {
                    $q->orWhereNull('faculty_id');
                }
            })
            ->latest('created_at')
            ->limit(10)
            ->get();

        $upcomingEvents = Event::query()
            ->with('faculty')
            ->whereIn('faculty_id', $facultyIds)
            ->where('starts_at', '>=', now())
            ->orderBy('starts_at')
            ->limit(5)
            ->get();

        $activeFacultyId = $filterFacultyId ?? $this->tenantContext->facultyId();
        $integrations = $this->integrationStatuses($activeFacultyId);

        $pendingPages = Page::query()->with('faculty')->whereIn('faculty_id', $facultyIds)->where('status', 'pending_review')->latest('updated_at')->limit(4)->get()
            ->map(fn (Page $p): array => ['type' => __('cms.nav.pages'), 'title' => $p->translated('title'), 'faculty' => $p->faculty?->code, 'updated_at' => $p->updated_at, 'url' => route('admin.pages.edit', $p)]);
        $pendingNews = News::query()->with('faculty')->whereIn('faculty_id', $facultyIds)->where('status', 'pending_review')->latest('updated_at')->limit(4)->get()
            ->map(fn (News $n): array => ['type' => __('cms.nav.news'), 'title' => $n->translated('title'), 'faculty' => $n->faculty?->code, 'updated_at' => $n->updated_at, 'url' => route('admin.news.edit', $n)]);
        $pendingEvents = Event::query()->with('faculty')->whereIn('faculty_id', $facultyIds)->where('status', 'pending_review')->latest('updated_at')->limit(4)->get()
            ->map(fn (Event $e): array => ['type' => __('cms.nav.events'), 'title' => $e->translated('title'), 'faculty' => $e->faculty?->code, 'updated_at' => $e->updated_at, 'url' => route('admin.events.edit', $e)]);

        $pendingItems = $pendingPages->merge($pendingNews)->merge($pendingEvents)
            ->sortByDesc('updated_at')->take(6)->values();

        $recentPages = Page::query()->with('faculty')->whereIn('faculty_id', $facultyIds)->latest('updated_at')->limit(3)->get()
            ->map(fn (Page $p): array => ['type' => __('cms.nav.pages'), 'title' => $p->translated('title'), 'faculty' => $p->faculty?->code, 'status' => $p->status, 'updated_at' => $p->updated_at, 'url' => route('admin.pages.edit', $p)]);
        $recentNews = News::query()->with('faculty')->whereIn('faculty_id', $facultyIds)->latest('updated_at')->limit(3)->get()
            ->map(fn (News $n): array => ['type' => __('cms.nav.news'), 'title' => $n->translated('title'), 'faculty' => $n->faculty?->code, 'status' => $n->status, 'updated_at' => $n->updated_at, 'url' => route('admin.news.edit', $n)]);
        $recentEvents = Event::query()->with('faculty')->whereIn('faculty_id', $facultyIds)->latest('updated_at')->limit(3)->get()
            ->map(fn (Event $e): array => ['type' => __('cms.nav.events'), 'title' => $e->translated('title'), 'faculty' => $e->faculty?->code, 'status' => $e->status, 'updated_at' => $e->updated_at, 'url' => route('admin.events.edit', $e)]);

        $recentlyUpdated = $recentPages->merge($recentNews)->merge($recentEvents)
            ->sortByDesc('updated_at')->take(6)->values();

        return [
            'kpis' => $kpis,
            'trend' => [
                'labels' => $trendLabels,
                'news' => $newsTrend,
                'events' => $eventsTrend,
                'pages' => $pagesTrend,
            ],
            'distribution' => [
                'labels' => [
                    __('cms.nav.pages'),
                    __('cms.nav.news'),
                    __('cms.nav.events'),
                    __('cms.nav.programs'),
                    __('cms.nav.research'),
                ],
                'values' => [
                    $kpis['pages'],
                    $kpis['news'],
                    $kpis['events'],
                    $kpis['programs'],
                    $kpis['research'],
                ],
            ],
            'facultyComparison' => $facultyComparison,
            'recentActivity' => $recentActivity,
            'upcomingEvents' => $upcomingEvents,
            'pendingItems' => $pendingItems,
            'recentlyUpdated' => $recentlyUpdated,
            'integrations' => $integrations,
            'range' => $range,
        ];
    }

    /**
     * @return Collection<int, array<string, mixed>>
     */
    public function integrationStatuses(?int $facultyId): Collection
    {
        $providers = config('cms.analytics_providers', []);
        $records = AnalyticsSetting::query()
            ->where('faculty_id', $facultyId)
            ->get()
            ->keyBy('provider');

        $globalRecords = $facultyId !== null
            ? AnalyticsSetting::query()->whereNull('faculty_id')->get()->keyBy('provider')
            : collect();

        return collect($providers)->map(function (array $meta, string $key) use ($records, $globalRecords, $facultyId): array {
            /** @var AnalyticsSetting|null $setting */
            $setting = $records->get($key);
            /** @var AnalyticsSetting|null $globalSetting */
            $globalSetting = $globalRecords->get($key);

            $effective = ($setting && $setting->isConfigured()) ? $setting : $globalSetting;
            $configured = $effective !== null && $effective->isConfigured();

            return [
                'provider' => $key,
                'label' => $meta['label'],
                'fields' => $meta['fields'],
                'setting' => $setting,
                'is_configured' => $configured,
                'is_inherited' => $facultyId !== null && (! $setting || ! $setting->isConfigured()) && ($globalSetting?->isConfigured() ?? false),
                'consent_required' => $effective ? $effective->consent_required : true,
                'has_credentials' => $setting ? $setting->hasCredentials() : false,
                'public_config' => $setting?->public_config ?? [],
            ];
        })->values();
    }

    /**
     * @return list<int>
     */
    private function resolveScopeFacultyIds(User $user, ?int $filterFacultyId): array
    {
        $accessible = $this->tenantContext->accessibleFacultyIds($user);

        if ($filterFacultyId !== null) {
            return in_array($filterFacultyId, $accessible, true) ? [$filterFacultyId] : [];
        }

        if ($this->tenantContext->isResolved()) {
            $id = (int) $this->tenantContext->facultyId();

            return in_array($id, $accessible, true) ? [$id] : [];
        }

        return $accessible;
    }

    private function resolveRangeDate(string $range): ?Carbon
    {
        return match ($range) {
            '30d' => now()->subDays(30),
            '90d' => now()->subDays(90),
            '12m' => now()->subMonths(12),
            default => null,
        };
    }
}
