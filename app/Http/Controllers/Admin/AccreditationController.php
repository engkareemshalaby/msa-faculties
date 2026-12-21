<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesTenantScope;
use App\Http\Controllers\Controller;
use App\Models\Accreditation;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AccreditationController extends Controller
{
    use HandlesTenantScope;

    public function __construct(private readonly ActivityLogger $logger) {}

    public function index(Request $request): View
    {
        $query = Accreditation::query()->forCurrentTenant()->with('faculty');
        if ($request->filled('search')) {
            $like = '%'.trim((string) $request->query('search')).'%';
            $query->where(fn ($q) => $q->where('title_en', 'like', $like)->orWhere('body_en', 'like', $like));
        }

        return view('admin.modules.index', [
            'moduleKey' => 'accreditations',
            'routePrefix' => 'admin.accreditations',
            'permissionPrefix' => 'accreditations',
            'items' => $query->orderBy('sort_order')->latest()->paginate(15)->withQueryString(),
            'titleField' => 'title',
            'extraColumnLabel' => __('cms.fields.body_en'),
            'extraColumnCallback' => fn ($item) => $item->translated('body') ?: '—',
        ]);
    }

    public function create(): View
    {
        return view('admin.modules.form', $this->formContext(new Accreditation(['status' => 'published'])));
    }

    public function store(Request $request): RedirectResponse
    {
        $facultyId = $this->resolveFacultyIdForWrite($request);
        $validated = $request->validate([
            'faculty_id' => ['nullable', 'integer', 'exists:faculties,id'],
            'title_en' => ['required', 'string', 'max:190'],
            'title_ar' => ['required', 'string', 'max:190'],
            'body_en' => ['required', 'string', 'max:190'],
            'body_ar' => ['required', 'string', 'max:190'],
            'certificate_number' => ['nullable', 'string', 'max:100'],
            'granted_at' => ['nullable', 'date'],
            'expires_at' => ['nullable', 'date'],
            'summary_en' => ['nullable', 'string'],
            'summary_ar' => ['nullable', 'string'],
            'status' => ['required', 'in:draft,published,archived'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $item = Accreditation::query()->create(array_merge($validated, [
            'faculty_id' => $facultyId,
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
        ]));

        $this->logger->log('accreditation_created', $item, 'Created accreditation '.$item->title_en, null, null, $facultyId);

        return redirect()->route('admin.accreditations.index')->with('success', __('cms.messages.created', ['item' => __('cms.nav.accreditations')]));
    }

    public function edit(Accreditation $accreditation): View
    {
        $this->assertBelongsToAccessibleTenant($accreditation);

        return view('admin.modules.form', $this->formContext($accreditation));
    }

    public function update(Request $request, Accreditation $accreditation): RedirectResponse
    {
        $this->assertBelongsToAccessibleTenant($accreditation);
        $validated = $request->validate([
            'title_en' => ['required', 'string', 'max:190'],
            'title_ar' => ['required', 'string', 'max:190'],
            'body_en' => ['required', 'string', 'max:190'],
            'body_ar' => ['required', 'string', 'max:190'],
            'certificate_number' => ['nullable', 'string', 'max:100'],
            'granted_at' => ['nullable', 'date'],
            'expires_at' => ['nullable', 'date'],
            'summary_en' => ['nullable', 'string'],
            'summary_ar' => ['nullable', 'string'],
            'status' => ['required', 'in:draft,published,archived'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $accreditation->update(array_merge($validated, ['sort_order' => (int) ($validated['sort_order'] ?? 0)]));
        $this->logger->log('accreditation_updated', $accreditation, 'Updated accreditation '.$accreditation->title_en, null, null, $accreditation->faculty_id);

        return redirect()->route('admin.accreditations.index')->with('success', __('cms.messages.updated', ['item' => __('cms.nav.accreditations')]));
    }

    public function destroy(Accreditation $accreditation): RedirectResponse
    {
        $this->assertBelongsToAccessibleTenant($accreditation);
        $accreditation->delete();
        $this->logger->log('accreditation_deleted', $accreditation, 'Deleted accreditation '.$accreditation->title_en, null, null, $accreditation->faculty_id);

        return redirect()->route('admin.accreditations.index')->with('success', __('cms.messages.deleted', ['item' => __('cms.nav.accreditations')]));
    }

    /**
     * @return array<string, mixed>
     */
    private function formContext(Accreditation $item): array
    {
        return [
            'moduleKey' => 'accreditations',
            'routePrefix' => 'admin.accreditations',
            'item' => $item,
            'fields' => [
                ['name' => 'title_en', 'label' => __('cms.fields.title_en'), 'type' => 'text', 'required' => true, 'col' => 6],
                ['name' => 'title_ar', 'label' => __('cms.fields.title_ar'), 'type' => 'text', 'required' => true, 'rtl' => true, 'col' => 6],
                ['name' => 'body_en', 'label' => __('cms.fields.body_en'), 'type' => 'text', 'required' => true, 'col' => 6],
                ['name' => 'body_ar', 'label' => __('cms.fields.body_ar'), 'type' => 'text', 'required' => true, 'rtl' => true, 'col' => 6],
                ['name' => 'certificate_number', 'label' => __('cms.fields.certificate_number'), 'type' => 'text', 'col' => 4],
                ['name' => 'granted_at', 'label' => __('cms.fields.granted_at'), 'type' => 'date', 'col' => 4],
                ['name' => 'expires_at', 'label' => __('cms.fields.expires_at'), 'type' => 'date', 'col' => 4],
                ['name' => 'summary_en', 'label' => __('cms.fields.excerpt_en'), 'type' => 'textarea', 'col' => 6],
                ['name' => 'summary_ar', 'label' => __('cms.fields.excerpt_ar'), 'type' => 'textarea', 'rtl' => true, 'col' => 6],
            ],
        ];
    }
}
