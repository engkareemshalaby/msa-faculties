<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesTenantScope;
use App\Http\Controllers\Controller;
use App\Models\Faq;
use App\Services\ActivityLogger;
use App\Services\HtmlSanitizerService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FaqController extends Controller
{
    use HandlesTenantScope;

    public function __construct(
        private readonly ActivityLogger $logger,
        private readonly HtmlSanitizerService $sanitizer
    ) {}

    public function index(Request $request): View
    {
        $query = Faq::query()->forCurrentTenant()->with('faculty');
        if ($request->filled('search')) {
            $like = '%'.trim((string) $request->query('search')).'%';
            $query->where(fn ($q) => $q->where('question_en', 'like', $like)->orWhere('question_ar', 'like', $like));
        }

        return view('admin.modules.index', [
            'moduleKey' => 'faqs',
            'routePrefix' => 'admin.faqs',
            'permissionPrefix' => 'faqs',
            'items' => $query->orderBy('sort_order')->latest()->paginate(15)->withQueryString(),
            'titleField' => 'question',
            'extraColumnLabel' => __('cms.fields.category'),
            'extraColumnCallback' => fn ($item) => $item->translated('category') ?: 'General',
        ]);
    }

    public function create(): View
    {
        return view('admin.modules.form', $this->formContext(new Faq(['status' => 'published'])));
    }

    public function store(Request $request): RedirectResponse
    {
        $facultyId = $this->resolveFacultyIdForWrite($request);
        $validated = $request->validate([
            'faculty_id' => ['nullable', 'integer', 'exists:faculties,id'],
            'category_en' => ['nullable', 'string', 'max:100'],
            'category_ar' => ['nullable', 'string', 'max:100'],
            'question_en' => ['required', 'string', 'max:255'],
            'question_ar' => ['required', 'string', 'max:255'],
            'answer_en' => ['required', 'string'],
            'answer_ar' => ['required', 'string'],
            'status' => ['required', 'in:draft,published,archived'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $item = Faq::query()->create(array_merge($validated, [
            'faculty_id' => $facultyId,
            'answer_en' => $this->sanitizer->sanitize($validated['answer_en']),
            'answer_ar' => $this->sanitizer->sanitize($validated['answer_ar']),
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
        ]));

        $this->logger->log('faq_created', $item, 'Created FAQ', null, null, $facultyId);

        return redirect()->route('admin.faqs.index')->with('success', __('cms.messages.created', ['item' => __('cms.nav.faqs')]));
    }

    public function edit(Faq $faq): View
    {
        $this->assertBelongsToAccessibleTenant($faq);

        return view('admin.modules.form', $this->formContext($faq));
    }

    public function update(Request $request, Faq $faq): RedirectResponse
    {
        $this->assertBelongsToAccessibleTenant($faq);
        $validated = $request->validate([
            'category_en' => ['nullable', 'string', 'max:100'],
            'category_ar' => ['nullable', 'string', 'max:100'],
            'question_en' => ['required', 'string', 'max:255'],
            'question_ar' => ['required', 'string', 'max:255'],
            'answer_en' => ['required', 'string'],
            'answer_ar' => ['required', 'string'],
            'status' => ['required', 'in:draft,published,archived'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $faq->update(array_merge($validated, [
            'answer_en' => $this->sanitizer->sanitize($validated['answer_en']),
            'answer_ar' => $this->sanitizer->sanitize($validated['answer_ar']),
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
        ]));

        $this->logger->log('faq_updated', $faq, 'Updated FAQ', null, null, $faq->faculty_id);

        return redirect()->route('admin.faqs.index')->with('success', __('cms.messages.updated', ['item' => __('cms.nav.faqs')]));
    }

    public function destroy(Faq $faq): RedirectResponse
    {
        $this->assertBelongsToAccessibleTenant($faq);
        $faq->delete();
        $this->logger->log('faq_deleted', $faq, 'Deleted FAQ', null, null, $faq->faculty_id);

        return redirect()->route('admin.faqs.index')->with('success', __('cms.messages.deleted', ['item' => __('cms.nav.faqs')]));
    }

    /**
     * @return array<string, mixed>
     */
    private function formContext(Faq $item): array
    {
        return [
            'moduleKey' => 'faqs',
            'routePrefix' => 'admin.faqs',
            'item' => $item,
            'fields' => [
                ['name' => 'category_en', 'label' => __('cms.fields.category_en'), 'type' => 'text', 'col' => 6],
                ['name' => 'category_ar', 'label' => __('cms.fields.category_ar'), 'type' => 'text', 'rtl' => true, 'col' => 6],
                ['name' => 'question_en', 'label' => __('cms.fields.question_en'), 'type' => 'text', 'required' => true, 'col' => 6],
                ['name' => 'question_ar', 'label' => __('cms.fields.question_ar'), 'type' => 'text', 'required' => true, 'rtl' => true, 'col' => 6],
                ['name' => 'answer_en', 'label' => __('cms.fields.answer_en'), 'type' => 'editor', 'required' => true, 'col' => 12],
                ['name' => 'answer_ar', 'label' => __('cms.fields.answer_ar'), 'type' => 'editor', 'required' => true, 'rtl' => true, 'col' => 12],
            ],
        ];
    }
}
