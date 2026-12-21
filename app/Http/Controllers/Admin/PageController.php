<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesTenantScope;
use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Models\PageSection;
use App\Models\User;
use App\Services\ActivityLogger;
use App\Services\HtmlSanitizerService;
use App\Services\RevisionService;
use App\Services\TenantContext;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PageController extends Controller
{
    use HandlesTenantScope;

    public function __construct(
        private readonly TenantContext $tenantContext,
        private readonly ActivityLogger $logger,
        private readonly HtmlSanitizerService $sanitizer,
        private readonly RevisionService $revisions
    ) {}

    public function index(Request $request): View
    {
        $query = Page::query()->forCurrentTenant()->with(['faculty', 'author'])->withCount('sections');

        if ($request->filled('search')) {
            $like = '%'.trim((string) $request->query('search')).'%';
            $query->where(fn ($q) => $q->where('title_en', 'like', $like)->orWhere('title_ar', 'like', $like));
        }
        if ($request->filled('faculty_id') && Auth::user()?->canAccessFaculty((int) $request->query('faculty_id'))) {
            $query->where('faculty_id', (int) $request->query('faculty_id'));
        }
        if ($request->filled('status')) {
            $query->where('status', $request->query('status'));
        }
        if ($request->query('trashed') === '1') {
            $query->onlyTrashed();
        }

        match ($request->query('sort')) {
            'oldest' => $query->oldest(),
            'title_asc' => $query->orderBy('title_en'),
            'title_desc' => $query->orderByDesc('title_en'),
            default => $query->latest(),
        };

        $pages = $query->paginate(15)->withQueryString();

        return view('admin.pages.index', ['pages' => $pages]);
    }

    public function create(): View
    {
        return view('admin.pages.form', [
            'page' => new Page(['status' => 'draft', 'template' => 'default']),
            'parentPages' => Page::query()->forCurrentTenant()->orderBy('title_en')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $facultyId = $this->resolveFacultyIdForWrite($request);
        $validated = $this->validatePage($request);
        $status = $this->enforceStatusPermission($validated['status']);

        $page = Page::query()->create([
            'faculty_id' => $facultyId,
            'parent_id' => $validated['parent_id'] ?? null,
            'title_en' => $validated['title_en'],
            'title_ar' => $validated['title_ar'],
            'slug_en' => $this->uniqueSlug(Page::class, $facultyId, 'slug_en', ($validated['slug_en'] ?? null) ?: $validated['title_en']),
            'slug_ar' => $this->uniqueSlug(Page::class, $facultyId, 'slug_ar', ($validated['slug_ar'] ?? null) ?: (($validated['slug_en'] ?? null) ?: $validated['title_en']).'-ar'),
            'excerpt_en' => $validated['excerpt_en'] ?? null,
            'excerpt_ar' => $validated['excerpt_ar'] ?? null,
            'template' => $validated['template'] ?? 'default',
            'status' => $status,
            'is_homepage' => $request->boolean('is_homepage'),
            'published_at' => $status === 'published' ? now() : null,
            'scheduled_at' => $validated['scheduled_at'] ?? null,
            'author_id' => Auth::id(),
            'approved_by' => in_array($status, ['approved', 'published'], true) ? Auth::id() : null,
            'meta_title_en' => $validated['meta_title_en'] ?? null,
            'meta_title_ar' => $validated['meta_title_ar'] ?? null,
            'meta_description_en' => $validated['meta_description_en'] ?? null,
            'meta_description_ar' => $validated['meta_description_ar'] ?? null,
            'canonical_url' => $validated['canonical_url'] ?? null,
            'og_image_id' => $validated['og_image_id'] ?? null,
            'no_index' => $request->boolean('no_index'),
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
        ]);

        $this->revisions->record($page, 'Initial page created');
        $this->logger->log('page_created', $page, 'Created page '.$page->title_en, null, $page->only(['title_en', 'status', 'slug_en']), $facultyId);

        return redirect()->route('admin.pages.builder', $page)
            ->with('success', __('cms.messages.created', ['item' => __('cms.nav.pages')]));
    }

    public function edit(Page $page): View
    {
        $this->assertBelongsToAccessibleTenant($page);

        return view('admin.pages.form', [
            'page' => $page->load(['ogImage', 'revisions.user']),
            'parentPages' => Page::query()->forFaculty($page->faculty_id)->where('id', '!=', $page->id)->orderBy('title_en')->get(),
        ]);
    }

    public function update(Request $request, Page $page): RedirectResponse
    {
        $this->assertBelongsToAccessibleTenant($page);
        $validated = $this->validatePage($request);
        $status = $this->enforceStatusPermission($validated['status']);
        $old = $page->only(['title_en', 'status', 'slug_en']);

        $page->update([
            'parent_id' => $validated['parent_id'] ?? null,
            'title_en' => $validated['title_en'],
            'title_ar' => $validated['title_ar'],
            'slug_en' => $this->uniqueSlug(Page::class, $page->faculty_id, 'slug_en', ($validated['slug_en'] ?? null) ?: $validated['title_en'], $page->id),
            'slug_ar' => $this->uniqueSlug(Page::class, $page->faculty_id, 'slug_ar', ($validated['slug_ar'] ?? null) ?: $page->slug_ar, $page->id),
            'excerpt_en' => $validated['excerpt_en'] ?? null,
            'excerpt_ar' => $validated['excerpt_ar'] ?? null,
            'template' => $validated['template'] ?? 'default',
            'status' => $status,
            'is_homepage' => $request->boolean('is_homepage'),
            'published_at' => $status === 'published' ? ($page->published_at ?? now()) : $page->published_at,
            'scheduled_at' => $validated['scheduled_at'] ?? null,
            'approved_by' => in_array($status, ['approved', 'published'], true) ? ($page->approved_by ?? Auth::id()) : $page->approved_by,
            'meta_title_en' => $validated['meta_title_en'] ?? null,
            'meta_title_ar' => $validated['meta_title_ar'] ?? null,
            'meta_description_en' => $validated['meta_description_en'] ?? null,
            'meta_description_ar' => $validated['meta_description_ar'] ?? null,
            'canonical_url' => $validated['canonical_url'] ?? null,
            'og_image_id' => $validated['og_image_id'] ?? null,
            'no_index' => $request->boolean('no_index'),
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
        ]);

        $this->revisions->record($page, 'Page metadata updated');
        $this->logger->log('page_updated', $page, 'Updated page '.$page->title_en, $old, $page->only(['title_en', 'status', 'slug_en']), $page->faculty_id);

        return back()->with('success', __('cms.messages.updated', ['item' => __('cms.nav.pages')]));
    }

    public function builder(Page $page): View
    {
        $this->assertBelongsToAccessibleTenant($page);

        return view('admin.pages.builder', [
            'page' => $page->load(['sections', 'faculty']),
            'sectionTypes' => config('cms.page_sections', []),
        ]);
    }

    public function storeSection(Request $request, Page $page): RedirectResponse
    {
        $this->assertBelongsToAccessibleTenant($page);

        $validated = $request->validate([
            'type' => ['required', 'in:'.implode(',', config('cms.page_sections', []))],
            'title_en' => ['nullable', 'string', 'max:190'],
            'title_ar' => ['nullable', 'string', 'max:190'],
            'body_en' => ['nullable', 'string'],
            'body_ar' => ['nullable', 'string'],
            'cta_label_en' => ['nullable', 'string', 'max:120'],
            'cta_label_ar' => ['nullable', 'string', 'max:120'],
            'cta_url' => ['nullable', 'string', 'max:255'],
            'media_url' => ['nullable', 'string', 'max:255'],
            'is_enabled' => ['nullable', 'boolean'],
        ]);

        $nextOrder = ((int) $page->sections()->max('sort_order')) + 1;

        $section = PageSection::query()->create([
            'page_id' => $page->id,
            'faculty_id' => $page->faculty_id,
            'type' => $validated['type'],
            'title_en' => $validated['title_en'] ?? null,
            'title_ar' => $validated['title_ar'] ?? null,
            'content_en' => [
                'body' => $this->sanitizer->sanitize($validated['body_en'] ?? null),
                'cta_label' => $validated['cta_label_en'] ?? null,
                'cta_url' => $validated['cta_url'] ?? null,
                'media_url' => $validated['media_url'] ?? null,
            ],
            'content_ar' => [
                'body' => $this->sanitizer->sanitize($validated['body_ar'] ?? null),
                'cta_label' => $validated['cta_label_ar'] ?? null,
                'cta_url' => $validated['cta_url'] ?? null,
                'media_url' => $validated['media_url'] ?? null,
            ],
            'settings' => ['alignment' => 'start'],
            'sort_order' => $nextOrder,
            'is_enabled' => $request->boolean('is_enabled', true),
        ]);

        $this->logger->log('page_section_added', $section, 'Added '.$section->type.' section to '.$page->title_en, null, null, $page->faculty_id);

        return back()->with('success', __('cms.messages.created', ['item' => __('cms.page_builder.types.'.$section->type)]));
    }

    public function updateSection(Request $request, Page $page, PageSection $section): RedirectResponse
    {
        $this->assertBelongsToAccessibleTenant($page);
        if ($section->page_id !== $page->id) {
            abort(403);
        }

        $validated = $request->validate([
            'title_en' => ['nullable', 'string', 'max:190'],
            'title_ar' => ['nullable', 'string', 'max:190'],
            'body_en' => ['nullable', 'string'],
            'body_ar' => ['nullable', 'string'],
            'cta_label_en' => ['nullable', 'string', 'max:120'],
            'cta_label_ar' => ['nullable', 'string', 'max:120'],
            'cta_url' => ['nullable', 'string', 'max:255'],
            'media_url' => ['nullable', 'string', 'max:255'],
            'is_enabled' => ['nullable', 'boolean'],
        ]);

        $section->update([
            'title_en' => $validated['title_en'] ?? null,
            'title_ar' => $validated['title_ar'] ?? null,
            'content_en' => [
                'body' => $this->sanitizer->sanitize($validated['body_en'] ?? null),
                'cta_label' => $validated['cta_label_en'] ?? null,
                'cta_url' => $validated['cta_url'] ?? null,
                'media_url' => $validated['media_url'] ?? null,
            ],
            'content_ar' => [
                'body' => $this->sanitizer->sanitize($validated['body_ar'] ?? null),
                'cta_label' => $validated['cta_label_ar'] ?? null,
                'cta_url' => $validated['cta_url'] ?? null,
                'media_url' => $validated['media_url'] ?? null,
            ],
            'is_enabled' => $request->boolean('is_enabled', true),
        ]);

        $this->logger->log('page_section_updated', $section, 'Updated section on '.$page->title_en, null, null, $page->faculty_id);

        return back()->with('success', __('cms.messages.updated', ['item' => __('cms.page_builder.title')]));
    }

    public function toggleSection(Page $page, PageSection $section): RedirectResponse
    {
        $this->assertBelongsToAccessibleTenant($page);
        if ($section->page_id !== $page->id) {
            abort(403);
        }

        $section->update(['is_enabled' => ! $section->is_enabled]);

        return back()->with('success', __('cms.messages.status_updated'));
    }

    public function reorderSections(Request $request, Page $page): JsonResponse
    {
        $this->assertBelongsToAccessibleTenant($page);

        $validated = $request->validate([
            'items' => ['required', 'array'],
            'items.*.id' => ['required', 'integer'],
            'items.*.sort_order' => ['required', 'integer', 'min:0'],
        ]);

        DB::transaction(function () use ($page, $validated): void {
            foreach ($validated['items'] as $item) {
                PageSection::query()
                    ->where('page_id', $page->id)
                    ->where('id', (int) $item['id'])
                    ->update(['sort_order' => (int) $item['sort_order']]);
            }
        });

        return response()->json(['status' => 'ok']);
    }

    public function destroySection(Page $page, PageSection $section): RedirectResponse
    {
        $this->assertBelongsToAccessibleTenant($page);
        if ($section->page_id !== $page->id) {
            abort(403);
        }

        $section->delete();

        return back()->with('success', __('cms.messages.deleted', ['item' => __('cms.page_builder.title')]));
    }

    public function preview(Page $page): View
    {
        $this->assertBelongsToAccessibleTenant($page);

        return view('admin.pages.preview', [
            'page' => $page->load(['faculty', 'sections' => fn ($q) => $q->where('is_enabled', true)]),
        ]);
    }

    public function destroy(Page $page): RedirectResponse
    {
        $this->assertBelongsToAccessibleTenant($page);
        $page->delete();
        $this->logger->log('page_deleted', $page, 'Soft-deleted page '.$page->title_en, null, null, $page->faculty_id);

        return redirect()->route('admin.pages.index')->with('success', __('cms.messages.deleted', ['item' => __('cms.nav.pages')]));
    }

    public function restore(int $id): RedirectResponse
    {
        $page = Page::withTrashed()->findOrFail($id);
        $this->assertBelongsToAccessibleTenant($page);
        $page->restore();
        $this->logger->log('page_restored', $page, 'Restored page '.$page->title_en, null, null, $page->faculty_id);

        return back()->with('success', __('cms.messages.restored', ['item' => __('cms.nav.pages')]));
    }

    /**
     * @return array<string, mixed>
     */
    private function validatePage(Request $request): array
    {
        return $request->validate([
            'faculty_id' => ['nullable', 'integer', 'exists:faculties,id'],
            'parent_id' => ['nullable', 'integer', 'exists:pages,id'],
            'title_en' => ['required', 'string', 'max:190'],
            'title_ar' => ['required', 'string', 'max:190'],
            'slug_en' => ['nullable', 'string', 'max:180'],
            'slug_ar' => ['nullable', 'string', 'max:180'],
            'excerpt_en' => ['nullable', 'string', 'max:1000'],
            'excerpt_ar' => ['nullable', 'string', 'max:1000'],
            'template' => ['nullable', 'string', 'max:60'],
            'status' => ['required', 'in:'.implode(',', config('cms.editorial_statuses', []))],
            'scheduled_at' => ['nullable', 'date'],
            'meta_title_en' => ['nullable', 'string', 'max:190'],
            'meta_title_ar' => ['nullable', 'string', 'max:190'],
            'meta_description_en' => ['nullable', 'string', 'max:500'],
            'meta_description_ar' => ['nullable', 'string', 'max:500'],
            'canonical_url' => ['nullable', 'url', 'max:255'],
            'og_image_id' => ['nullable', 'integer', 'exists:media,id'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);
    }

    private function enforceStatusPermission(string $requestedStatus): string
    {
        /** @var User $user */
        $user = Auth::user();
        if ($requestedStatus === 'published' && ! $user->hasPermission('pages.publish')) {
            return 'pending_review';
        }
        if ($requestedStatus === 'approved' && ! $user->hasPermission('pages.approve')) {
            return 'pending_review';
        }

        return $requestedStatus;
    }
}
