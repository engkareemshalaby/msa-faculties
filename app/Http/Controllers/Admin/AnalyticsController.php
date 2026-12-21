<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AnalyticsSetting;
use App\Models\User;
use App\Services\ActivityLogger;
use App\Services\DashboardAnalyticsService;
use App\Services\TenantContext;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AnalyticsController extends Controller
{
    public function __construct(
        private readonly DashboardAnalyticsService $analytics,
        private readonly TenantContext $tenantContext,
        private readonly ActivityLogger $logger
    ) {}

    public function index(Request $request): View
    {
        /** @var User $user */
        $user = Auth::user();
        $range = in_array($request->query('range'), ['30d', '90d', '12m', 'all'], true)
            ? (string) $request->query('range')
            : '90d';

        $filterFacultyId = $request->filled('faculty_id') ? (int) $request->query('faculty_id') : null;
        if ($filterFacultyId !== null && ! $user->canAccessFaculty($filterFacultyId)) {
            abort(403, __('cms.errors.unauthorized_faculty'));
        }

        $overview = $this->analytics->buildOverview($user, $range, $filterFacultyId);

        return view('admin.analytics.index', [
            'overview' => $overview,
            'filterFacultyId' => $filterFacultyId,
        ]);
    }

    public function updateIntegration(Request $request, string $provider): RedirectResponse
    {
        $providers = config('cms.analytics_providers', []);
        if (! array_key_exists($provider, $providers)) {
            abort(404);
        }

        /** @var User $user */
        $user = Auth::user();
        $scopeFacultyId = $this->tenantContext->facultyId();

        if ($scopeFacultyId === null && ! $user->hasGlobalAccess()) {
            abort(403, __('cms.errors.forbidden'));
        }

        $validated = $request->validate([
            'is_enabled' => ['nullable', 'boolean'],
            'consent_required' => ['nullable', 'boolean'],
            'public_config' => ['nullable', 'array'],
            'public_config.*' => ['nullable', 'string', 'max:255'],
            'credentials' => ['nullable', 'array'],
            'credentials.*' => ['nullable', 'string', 'max:10000'],
        ]);

        $setting = AnalyticsSetting::query()->firstOrNew([
            'faculty_id' => $scopeFacultyId,
            'provider' => $provider,
        ]);

        $setting->is_enabled = $request->boolean('is_enabled');
        $setting->consent_required = $request->boolean('consent_required', true);
        $setting->public_config = array_filter(
            (array) ($validated['public_config'] ?? []),
            static fn ($v): bool => $v !== null && trim((string) $v) !== ''
        );

        $incomingCredentials = array_filter(
            (array) ($validated['credentials'] ?? []),
            static fn ($v): bool => $v !== null && trim((string) $v) !== ''
        );

        if (! empty($incomingCredentials)) {
            $merged = array_merge($setting->decryptedCredentials(), $incomingCredentials);
            $setting->setCredentials($merged);
        }

        $setting->save();

        $this->logger->log(
            'analytics_integration_updated',
            $setting,
            'Updated analytics integration: '.$provider,
            null,
            [
                'provider' => $provider,
                'is_enabled' => $setting->is_enabled,
                'consent_required' => $setting->consent_required,
                'public_config' => $setting->public_config,
                'credentials_updated' => ! empty($incomingCredentials),
            ],
            $scopeFacultyId
        );

        return back()->with('success', __('cms.messages.settings_saved'));
    }

    public function exportCsv(Request $request): StreamedResponse
    {
        /** @var User $user */
        $user = Auth::user();
        $range = (string) $request->query('range', '90d');
        $overview = $this->analytics->buildOverview($user, $range);

        $this->logger->log('analytics_exported', null, 'Exported faculty analytics CSV');

        return response()->streamDownload(function () use ($overview): void {
            $handle = fopen('php://output', 'w');
            if ($handle === false) {
                return;
            }
            fputcsv($handle, ['Faculty Code', 'Faculty Name (EN)', 'Pages', 'News', 'Events', 'Academic Programs']);
            foreach ($overview['facultyComparison'] as $faculty) {
                fputcsv($handle, [
                    $faculty->code,
                    $faculty->name_en,
                    $faculty->pages_count,
                    $faculty->news_count,
                    $faculty->events_count,
                    $faculty->academic_programs_count,
                ]);
            }
            fclose($handle);
        }, 'msa-faculties-analytics-'.now()->format('Y-m-d').'.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
