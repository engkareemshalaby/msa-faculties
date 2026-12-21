<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AcademicProgram;
use App\Models\Department;
use App\Models\Event;
use App\Models\News;
use App\Models\Page;
use App\Models\User;
use App\Services\DashboardAnalyticsService;
use App\Services\TenantContext;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(
        private readonly DashboardAnalyticsService $analytics,
        private readonly TenantContext $tenantContext
    ) {}

    public function index(Request $request): View
    {
        /** @var User $user */
        $user = Auth::user();
        $range = in_array($request->query('range'), ['30d', '90d', '12m', 'all'], true)
            ? (string) $request->query('range')
            : '90d';

        $overview = $this->analytics->buildOverview($user, $range);
        $facultyChartData = $overview['facultyComparison']->map(fn ($f): array => [
            'name' => $f->code,
            'pages' => $f->pages_count,
            'news' => $f->news_count,
            'events' => $f->events_count,
            'programs' => $f->academic_programs_count,
        ])->values();

        return view('admin.dashboard', [
            'overview' => $overview,
            'facultyChartData' => $facultyChartData,
            'isExecutiveView' => $this->tenantContext->isAllFaculties(),
        ]);
    }

    public function search(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $results = [
            'pages' => collect(),
            'news' => collect(),
            'events' => collect(),
            'programs' => collect(),
            'departments' => collect(),
        ];

        if (mb_strlen($q) >= 2) {
            $like = '%'.$q.'%';
            $results['pages'] = Page::query()->forCurrentTenant()
                ->where(fn ($w) => $w->where('title_en', 'like', $like)->orWhere('title_ar', 'like', $like))
                ->with('faculty')->limit(8)->get();

            $results['news'] = News::query()->forCurrentTenant()
                ->where(fn ($w) => $w->where('title_en', 'like', $like)->orWhere('title_ar', 'like', $like))
                ->with('faculty')->limit(8)->get();

            $results['events'] = Event::query()->forCurrentTenant()
                ->where(fn ($w) => $w->where('title_en', 'like', $like)->orWhere('title_ar', 'like', $like))
                ->with('faculty')->limit(8)->get();

            $results['programs'] = AcademicProgram::query()->forCurrentTenant()
                ->where(fn ($w) => $w->where('name_en', 'like', $like)->orWhere('name_ar', 'like', $like))
                ->with('faculty')->limit(8)->get();

            $results['departments'] = Department::query()->forCurrentTenant()
                ->where(fn ($w) => $w->where('name_en', 'like', $like)->orWhere('name_ar', 'like', $like))
                ->with('faculty')->limit(8)->get();
        }

        return view('admin.search', [
            'query' => $q,
            'results' => $results,
        ]);
    }
}
