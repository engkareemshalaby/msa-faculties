<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesTenantScope;
use App\Http\Controllers\Controller;
use App\Models\News;
use App\Models\NewsCategory;
use App\Models\NewsTag;
use App\Models\User;
use App\Services\ActivityLogger;
use App\Services\HtmlSanitizerService;
use App\Services\RevisionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\View\View;

class NewsController extends Controller
{
    use HandlesTenantScope;

    public function __construct(
        private readonly ActivityLogger $logger,
        private readonly HtmlSanitizerService $sanitizer,
        private readonly RevisionService $revisions
    ) {}

    public function index(Request $request): View
    {
        $query = News::query()->forCurrentTenant()->with(['faculty', 'category', 'author', 'featuredImage']);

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

        $news = $query->paginate(15)->withQueryString();

        return view('admin.news.index', ['newsItems' => $news]);
    }

    public function create(): View
    {
        return view('admin.news.form', [
            'news' => new News(['status' => 'draft']),
            'categories' => NewsCategory::query()->forCurrentTenant()->orderBy('name_en')->get(),
            'tags' => NewsTag::query()->forCurrentTenant()->orderBy('name_en')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $facultyId = $this->resolveFacultyIdForWrite($request);
        $validated = $this->validateNews($request);
        $status = $this->enforceWorkflowPermission($validated['status']);

        $news = News::query()->create([
            'faculty_id' => $facultyId,
            'category_id' => $validated['category_id'] ?? null,
            'title_en' => $validated['title_en'],
            'title_ar' => $validated['title_ar'],
            'slug_en' => $this->uniqueSlug(News::class, $facultyId, 'slug_en', ($validated['slug_en'] ?? null) ?: $validated['title_en']),
            'slug_ar' => $this->uniqueSlug(News::class, $facultyId, 'slug_ar', ($validated['slug_ar'] ?? null) ?: (($validated['slug_en'] ?? null) ?: $validated['title_en']).'-ar'),
            'excerpt_en' => $validated['excerpt_en'] ?? null,
            'excerpt_ar' => $validated['excerpt_ar'] ?? null,
            'content_en' => $this->sanitizer->sanitize($validated['content_en'] ?? null),
            'content_ar' => $this->sanitizer->sanitize($validated['content_ar'] ?? null),
            'featured_image_id' => $validated['featured_image_id'] ?? null,
            'status' => $status,
            'is_featured' => $request->boolean('is_featured'),
            'author_id' => Auth::id(),
            'approved_by' => in_array($status, ['approved', 'published'], true) ? Auth::id() : null,
            'published_at' => $status === 'published' ? ($validated['published_at'] ?? now()) : null,
            'scheduled_at' => $validated['scheduled_at'] ?? null,
            'meta_title_en' => $validated['meta_title_en'] ?? null,
            'meta_title_ar' => $validated['meta_title_ar'] ?? null,
            'meta_description_en' => $validated['meta_description_en'] ?? null,
            'meta_description_ar' => $validated['meta_description_ar'] ?? null,
            'canonical_url' => $validated['canonical_url'] ?? null,
            'og_image_id' => $validated['og_image_id'] ?? null,
            'no_index' => $request->boolean('no_index'),
        ]);

        $this->syncTags($news, $request);
        $this->revisions->record($news, 'Article created');
        $this->logger->log('news_created', $news, 'Created news article '.$news->title_en, null, $news->only(['title_en', 'status']), $facultyId);

        return redirect()->route('admin.news.edit', $news)
            ->with('success', __('cms.messages.created', ['item' => __('cms.nav.news')]));
    }

    public function edit(News $news): View
    {
        $this->assertBelongsToAccessibleTenant($news);

        return view('admin.news.form', [
            'news' => $news->load(['tags', 'featuredImage', 'revisions.user']),
            'categories' => NewsCategory::query()->forFaculty($news->faculty_id)->orderBy('name_en')->get(),
            'tags' => NewsTag::query()->forFaculty($news->faculty_id)->orderBy('name_en')->get(),
        ]);
    }

    public function update(Request $request, News $news): RedirectResponse
    {
        $this->assertBelongsToAccessibleTenant($news);
        $validated = $this->validateNews($request);
        $status = $this->enforceWorkflowPermission($validated['status']);
        $old = $news->only(['title_en', 'status']);

        $news->update([
            'category_id' => $validated['category_id'] ?? null,
            'title_en' => $validated['title_en'],
            'title_ar' => $validated['title_ar'],
            'slug_en' => $this->uniqueSlug(News::class, $news->faculty_id, 'slug_en', ($validated['slug_en'] ?? null) ?: $validated['title_en'], $news->id),
            'slug_ar' => $this->uniqueSlug(News::class, $news->faculty_id, 'slug_ar', ($validated['slug_ar'] ?? null) ?: $news->slug_ar, $news->id),
            'excerpt_en' => $validated['excerpt_en'] ?? null,
            'excerpt_ar' => $validated['excerpt_ar'] ?? null,
            'content_en' => $this->sanitizer->sanitize($validated['content_en'] ?? null),
            'content_ar' => $this->sanitizer->sanitize($validated['content_ar'] ?? null),
            'featured_image_id' => $validated['featured_image_id'] ?? null,
            'status' => $status,
            'is_featured' => $request->boolean('is_featured'),
            'approved_by' => in_array($status, ['approved', 'published'], true) ? ($news->approved_by ?? Auth::id()) : $news->approved_by,
            'published_at' => $status === 'published' ? ($validated['published_at'] ?? $news->published_at ?? now()) : $news->published_at,
            'scheduled_at' => $validated['scheduled_at'] ?? null,
            'meta_title_en' => $validated['meta_title_en'] ?? null,
            'meta_title_ar' => $validated['meta_title_ar'] ?? null,
            'meta_description_en' => $validated['meta_description_en'] ?? null,
            'meta_description_ar' => $validated['meta_description_ar'] ?? null,
            'canonical_url' => $validated['canonical_url'] ?? null,
            'og_image_id' => $validated['og_image_id'] ?? null,
            'no_index' => $request->boolean('no_index'),
        ]);

        $this->syncTags($news, $request);
        $this->revisions->record($news, 'Article updated');
        $this->logger->log('news_updated', $news, 'Updated news article '.$news->title_en, $old, $news->only(['title_en', 'status']), $news->faculty_id);

        return back()->with('success', __('cms.messages.updated', ['item' => __('cms.nav.news')]));
    }

    public function preview(News $news): View
    {
        $this->assertBelongsToAccessibleTenant($news);

        return view('admin.news.preview', [
            'news' => $news->load(['faculty', 'category', 'tags', 'featuredImage', 'author']),
        ]);
    }

    public function bulk(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['integer'],
            'action' => ['required', 'in:publish,approve,archive,delete'],
        ]);

        /** @var User $user */
        $user = Auth::user();
        $items = News::query()->forCurrentTenant()->whereIn('id', $validated['ids'])->get();
        $count = 0;

        foreach ($items as $item) {
            if ($validated['action'] === 'publish' && $user->hasPermission('news.publish', $item->faculty_id)) {
                $item->update(['status' => 'published', 'published_at' => $item->published_at ?? now(), 'approved_by' => $user->id]);
                $count++;
            } elseif ($validated['action'] === 'approve' && $user->hasPermission('news.approve', $item->faculty_id)) {
                $item->update(['status' => 'approved', 'approved_by' => $user->id]);
                $count++;
            } elseif ($validated['action'] === 'archive' && $user->hasPermission('news.edit', $item->faculty_id)) {
                $item->update(['status' => 'archived']);
                $count++;
            } elseif ($validated['action'] === 'delete' && $user->hasPermission('news.delete', $item->faculty_id)) {
                $item->delete();
                $count++;
            }
        }

        $this->logger->log('news_bulk_'.$validated['action'], null, 'Bulk '.$validated['action'].' on '.$count.' news items');

        return back()->with('success', __('cms.messages.bulk_completed', ['count' => $count]));
    }

    public function destroy(News $news): RedirectResponse
    {
        $this->assertBelongsToAccessibleTenant($news);
        $news->delete();
        $this->logger->log('news_deleted', $news, 'Soft-deleted news '.$news->title_en, null, null, $news->faculty_id);

        return redirect()->route('admin.news.index')->with('success', __('cms.messages.deleted', ['item' => __('cms.nav.news')]));
    }

    public function restore(int $id): RedirectResponse
    {
        $news = News::withTrashed()->findOrFail($id);
        $this->assertBelongsToAccessibleTenant($news);
        $news->restore();
        $this->logger->log('news_restored', $news, 'Restored news '.$news->title_en, null, null, $news->faculty_id);

        return back()->with('success', __('cms.messages.restored', ['item' => __('cms.nav.news')]));
    }

    /**
     * @return array<string, mixed>
     */
    private function validateNews(Request $request): array
    {
        return $request->validate([
            'faculty_id' => ['nullable', 'integer', 'exists:faculties,id'],
            'category_id' => ['nullable', 'integer', 'exists:news_categories,id'],
            'title_en' => ['required', 'string', 'max:190'],
            'title_ar' => ['required', 'string', 'max:190'],
            'slug_en' => ['nullable', 'string', 'max:180'],
            'slug_ar' => ['nullable', 'string', 'max:180'],
            'excerpt_en' => ['nullable', 'string', 'max:1000'],
            'excerpt_ar' => ['nullable', 'string', 'max:1000'],
            'content_en' => ['nullable', 'string'],
            'content_ar' => ['nullable', 'string'],
            'featured_image_id' => ['nullable', 'integer', 'exists:media,id'],
            'og_image_id' => ['nullable', 'integer', 'exists:media,id'],
            'status' => ['required', 'in:'.implode(',', config('cms.editorial_statuses', []))],
            'published_at' => ['nullable', 'date'],
            'scheduled_at' => ['nullable', 'date'],
            'meta_title_en' => ['nullable', 'string', 'max:190'],
            'meta_title_ar' => ['nullable', 'string', 'max:190'],
            'meta_description_en' => ['nullable', 'string', 'max:500'],
            'meta_description_ar' => ['nullable', 'string', 'max:500'],
            'canonical_url' => ['nullable', 'url', 'max:255'],
            'tags' => ['nullable', 'array'],
            'tags.*' => ['integer', 'exists:news_tags,id'],
            'new_tags' => ['nullable', 'string', 'max:255'],
        ]);
    }

    private function enforceWorkflowPermission(string $requestedStatus): string
    {
        /** @var User $user */
        $user = Auth::user();
        if ($requestedStatus === 'published' && ! $user->hasPermission('news.publish')) {
            return 'pending_review';
        }
        if ($requestedStatus === 'approved' && ! $user->hasPermission('news.approve')) {
            return 'pending_review';
        }

        return $requestedStatus;
    }

    private function syncTags(News $news, Request $request): void
    {
        $ids = array_map('intval', (array) $request->input('tags', []));
        $newTags = array_filter(array_map('trim', explode(',', (string) $request->input('new_tags', ''))));

        foreach ($newTags as $tagName) {
            $slug = Str::slug($tagName);
            if ($slug === '') {
                continue;
            }
            $tag = NewsTag::query()->firstOrCreate(
                ['faculty_id' => $news->faculty_id, 'slug' => $slug],
                ['name_en' => $tagName, 'name_ar' => $tagName]
            );
            $ids[] = $tag->id;
        }

        $news->tags()->sync(array_unique($ids));
    }
}
