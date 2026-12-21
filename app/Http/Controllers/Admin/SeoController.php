<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Redirect;
use App\Models\SeoSetting;
use App\Models\User;
use App\Services\ActivityLogger;
use App\Services\TenantContext;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class SeoController extends Controller
{
    public function __construct(
        private readonly TenantContext $tenantContext,
        private readonly ActivityLogger $logger
    ) {}

    public function index(): View
    {
        $facultyId = $this->tenantContext->facultyId();

        $seoSetting = SeoSetting::query()->firstOrNew(
            ['faculty_id' => $facultyId],
            [
                'sitemap_enabled' => true,
                'hreflang_enabled' => true,
                'robots_txt' => "User-agent: *\nDisallow: /admin\nAllow: /\n",
            ]
        );

        $redirects = Redirect::query()
            ->when($facultyId !== null, fn ($q) => $q->where('faculty_id', $facultyId))
            ->when($facultyId === null, fn ($q) => $q->whereNull('faculty_id'))
            ->latest()
            ->get();

        return view('admin.seo.index', [
            'seoSetting' => $seoSetting,
            'redirects' => $redirects,
            'scopeFacultyId' => $facultyId,
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();
        $facultyId = $this->tenantContext->facultyId();

        if ($facultyId === null && ! $user->hasGlobalAccess()) {
            abort(403, __('cms.errors.forbidden'));
        }

        $validated = $request->validate([
            'default_meta_title_en' => ['nullable', 'string', 'max:190'],
            'default_meta_title_ar' => ['nullable', 'string', 'max:190'],
            'default_meta_description_en' => ['nullable', 'string', 'max:500'],
            'default_meta_description_ar' => ['nullable', 'string', 'max:500'],
            'default_og_image_id' => ['nullable', 'integer', 'exists:media,id'],
            'robots_txt' => ['nullable', 'string', 'max:3000'],
            'sitemap_enabled' => ['nullable', 'boolean'],
            'hreflang_enabled' => ['nullable', 'boolean'],
        ]);

        $seo = SeoSetting::query()->updateOrCreate(
            ['faculty_id' => $facultyId],
            [
                'default_meta_title_en' => $validated['default_meta_title_en'] ?? null,
                'default_meta_title_ar' => $validated['default_meta_title_ar'] ?? null,
                'default_meta_description_en' => $validated['default_meta_description_en'] ?? null,
                'default_meta_description_ar' => $validated['default_meta_description_ar'] ?? null,
                'default_og_image_id' => $validated['default_og_image_id'] ?? null,
                'robots_txt' => $validated['robots_txt'] ?? null,
                'sitemap_enabled' => $request->boolean('sitemap_enabled', true),
                'hreflang_enabled' => $request->boolean('hreflang_enabled', true),
            ]
        );

        $this->logger->log('seo_settings_updated', $seo, 'Updated SEO settings', null, ['sitemap_enabled' => $seo->sitemap_enabled], $facultyId);

        return back()->with('success', __('cms.messages.settings_saved'));
    }

    public function storeRedirect(Request $request): RedirectResponse
    {
        $facultyId = $this->tenantContext->facultyId();

        $validated = $request->validate([
            'source_path' => ['required', 'string', 'max:255'],
            'target_url' => ['required', 'string', 'max:500'],
            'status_code' => ['required', 'in:301,302'],
        ]);

        $redirect = Redirect::query()->create([
            'faculty_id' => $facultyId,
            'source_path' => '/'.ltrim($validated['source_path'], '/'),
            'target_url' => $validated['target_url'],
            'status_code' => (int) $validated['status_code'],
            'is_active' => true,
        ]);

        $this->logger->log('redirect_created', $redirect, 'Created URL redirect '.$redirect->source_path, null, null, $facultyId);

        return back()->with('success', __('cms.messages.created', ['item' => 'Redirect']));
    }

    public function destroyRedirect(Redirect $redirect): RedirectResponse
    {
        $facultyId = $this->tenantContext->facultyId();
        /** @var User $user */
        $user = Auth::user();

        if ($redirect->faculty_id !== null && ! $user->canAccessFaculty((int) $redirect->faculty_id)) {
            abort(403);
        }
        if ($facultyId !== null && $redirect->faculty_id !== $facultyId) {
            abort(403);
        }

        $redirect->delete();

        return back()->with('success', __('cms.messages.deleted', ['item' => 'Redirect']));
    }
}
