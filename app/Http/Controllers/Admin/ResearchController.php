<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesTenantScope;
use App\Http\Controllers\Controller;
use App\Models\Research;
use App\Services\ActivityLogger;
use App\Services\HtmlSanitizerService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ResearchController extends Controller
{
    use HandlesTenantScope;

    public function __construct(
        private readonly ActivityLogger $logger,
        private readonly HtmlSanitizerService $sanitizer
    ) {}

    public function index(Request $request): View
    {
        $query = Research::query()->forCurrentTenant()->with('faculty');
        if ($request->filled('search')) {
            $like = '%'.trim((string) $request->query('search')).'%';
            $query->where(fn ($q) => $q->where('title_en', 'like', $like)->orWhere('title_ar', 'like', $like)->orWhere('doi', 'like', $like));
        }

        return view('admin.modules.index', [
            'moduleKey' => 'research',
            'routePrefix' => 'admin.research',
            'permissionPrefix' => 'research',
            'items' => $query->orderByDesc('publication_year')->latest()->paginate(15)->withQueryString(),
            'titleField' => 'title',
            'extraColumnLabel' => __('cms.fields.publication_year'),
            'extraColumnCallback' => fn ($item) => $item->publication_year ?: '—',
        ]);
    }

    public function create(): View
    {
        return view('admin.modules.form', $this->formContext(new Research(['status' => 'published', 'publication_year' => (int) date('Y')])));
    }

    public function store(Request $request): RedirectResponse
    {
        $facultyId = $this->resolveFacultyIdForWrite($request);
        $validated = $this->validateResearch($request);

        $item = Research::query()->create(array_merge($validated, [
            'faculty_id' => $facultyId,
            'author_id' => Auth::id(),
            'slug_en' => $this->uniqueSlug(Research::class, $facultyId, 'slug_en', $validated['title_en']),
            'slug_ar' => $this->uniqueSlug(Research::class, $facultyId, 'slug_ar', $validated['title_en'].'-ar'),
            'content_en' => $this->sanitizer->sanitize($validated['content_en'] ?? null),
            'content_ar' => $this->sanitizer->sanitize($validated['content_ar'] ?? null),
        ]));

        $this->logger->log('research_created', $item, 'Created research '.$item->title_en, null, null, $facultyId);

        return redirect()->route('admin.research.index')->with('success', __('cms.messages.created', ['item' => __('cms.nav.research')]));
    }

    public function edit(Research $research): View
    {
        $this->assertBelongsToAccessibleTenant($research);

        return view('admin.modules.form', $this->formContext($research));
    }

    public function update(Request $request, Research $research): RedirectResponse
    {
        $this->assertBelongsToAccessibleTenant($research);
        $validated = $this->validateResearch($request);

        $research->update(array_merge($validated, [
            'content_en' => $this->sanitizer->sanitize($validated['content_en'] ?? null),
            'content_ar' => $this->sanitizer->sanitize($validated['content_ar'] ?? null),
        ]));

        $this->logger->log('research_updated', $research, 'Updated research '.$research->title_en, null, null, $research->faculty_id);

        return redirect()->route('admin.research.index')->with('success', __('cms.messages.updated', ['item' => __('cms.nav.research')]));
    }

    public function destroy(Research $research): RedirectResponse
    {
        $this->assertBelongsToAccessibleTenant($research);
        $research->delete();
        $this->logger->log('research_deleted', $research, 'Deleted research '.$research->title_en, null, null, $research->faculty_id);

        return redirect()->route('admin.research.index')->with('success', __('cms.messages.deleted', ['item' => __('cms.nav.research')]));
    }

    /**
     * @return array<string, mixed>
     */
    private function validateResearch(Request $request): array
    {
        return $request->validate([
            'faculty_id' => ['nullable', 'integer', 'exists:faculties,id'],
            'title_en' => ['required', 'string', 'max:190'],
            'title_ar' => ['required', 'string', 'max:190'],
            'authors_en' => ['nullable', 'string', 'max:255'],
            'authors_ar' => ['nullable', 'string', 'max:255'],
            'journal_en' => ['nullable', 'string', 'max:255'],
            'journal_ar' => ['nullable', 'string', 'max:255'],
            'doi' => ['nullable', 'string', 'max:120'],
            'publication_year' => ['nullable', 'integer', 'min:1990', 'max:2100'],
            'research_url' => ['nullable', 'url', 'max:255'],
            'abstract_en' => ['nullable', 'string'],
            'abstract_ar' => ['nullable', 'string'],
            'content_en' => ['nullable', 'string'],
            'content_ar' => ['nullable', 'string'],
            'status' => ['required', 'in:draft,published,archived'],
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function formContext(Research $item): array
    {
        return [
            'moduleKey' => 'research',
            'routePrefix' => 'admin.research',
            'item' => $item,
            'fields' => [
                ['name' => 'title_en', 'label' => __('cms.fields.title_en'), 'type' => 'text', 'required' => true, 'col' => 6],
                ['name' => 'title_ar', 'label' => __('cms.fields.title_ar'), 'type' => 'text', 'required' => true, 'rtl' => true, 'col' => 6],
                ['name' => 'authors_en', 'label' => __('cms.fields.authors_en'), 'type' => 'text', 'col' => 6],
                ['name' => 'authors_ar', 'label' => __('cms.fields.authors_ar'), 'type' => 'text', 'rtl' => true, 'col' => 6],
                ['name' => 'journal_en', 'label' => __('cms.fields.journal_en'), 'type' => 'text', 'col' => 6],
                ['name' => 'journal_ar', 'label' => __('cms.fields.journal_ar'), 'type' => 'text', 'rtl' => true, 'col' => 6],
                ['name' => 'doi', 'label' => __('cms.fields.doi'), 'type' => 'text', 'col' => 4],
                ['name' => 'publication_year', 'label' => __('cms.fields.publication_year'), 'type' => 'number', 'col' => 4],
                ['name' => 'research_url', 'label' => __('cms.fields.research_url'), 'type' => 'url', 'col' => 4],
                ['name' => 'abstract_en', 'label' => __('cms.fields.excerpt_en'), 'type' => 'textarea', 'col' => 6],
                ['name' => 'abstract_ar', 'label' => __('cms.fields.excerpt_ar'), 'type' => 'textarea', 'rtl' => true, 'col' => 6],
            ],
        ];
    }
}
