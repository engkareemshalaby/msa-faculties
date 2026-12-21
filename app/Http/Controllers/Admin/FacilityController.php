<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesTenantScope;
use App\Http\Controllers\Controller;
use App\Models\Facility;
use App\Services\ActivityLogger;
use App\Services\HtmlSanitizerService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FacilityController extends Controller
{
    use HandlesTenantScope;

    public function __construct(
        private readonly ActivityLogger $logger,
        private readonly HtmlSanitizerService $sanitizer
    ) {}

    public function index(Request $request): View
    {
        $query = Facility::query()->forCurrentTenant()->with('faculty');
        if ($request->filled('search')) {
            $like = '%'.trim((string) $request->query('search')).'%';
            $query->where(fn ($q) => $q->where('name_en', 'like', $like)->orWhere('name_ar', 'like', $like));
        }

        return view('admin.modules.index', [
            'moduleKey' => 'facilities',
            'routePrefix' => 'admin.facilities',
            'permissionPrefix' => 'facilities',
            'items' => $query->orderBy('sort_order')->latest()->paginate(15)->withQueryString(),
            'titleField' => 'name',
            'extraColumnLabel' => __('cms.fields.location_en'),
            'extraColumnCallback' => fn ($item) => $item->translated('location') ?: '—',
        ]);
    }

    public function create(): View
    {
        return view('admin.modules.form', $this->formContext(new Facility(['status' => 'published'])));
    }

    public function store(Request $request): RedirectResponse
    {
        $facultyId = $this->resolveFacultyIdForWrite($request);
        $validated = $request->validate([
            'faculty_id' => ['nullable', 'integer', 'exists:faculties,id'],
            'name_en' => ['required', 'string', 'max:190'],
            'name_ar' => ['required', 'string', 'max:190'],
            'location_en' => ['nullable', 'string', 'max:190'],
            'location_ar' => ['nullable', 'string', 'max:190'],
            'capacity' => ['nullable', 'integer', 'min:1'],
            'equipment_en' => ['nullable', 'string'],
            'equipment_ar' => ['nullable', 'string'],
            'description_en' => ['nullable', 'string'],
            'description_ar' => ['nullable', 'string'],
            'status' => ['required', 'in:draft,published,archived'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $item = Facility::query()->create(array_merge($validated, [
            'faculty_id' => $facultyId,
            'slug_en' => $this->uniqueSlug(Facility::class, $facultyId, 'slug_en', $validated['name_en']),
            'slug_ar' => $this->uniqueSlug(Facility::class, $facultyId, 'slug_ar', $validated['name_en'].'-ar'),
            'description_en' => $this->sanitizer->sanitize($validated['description_en'] ?? null),
            'description_ar' => $this->sanitizer->sanitize($validated['description_ar'] ?? null),
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
        ]));

        $this->logger->log('facility_created', $item, 'Created facility '.$item->name_en, null, null, $facultyId);

        return redirect()->route('admin.facilities.index')->with('success', __('cms.messages.created', ['item' => __('cms.nav.facilities')]));
    }

    public function edit(Facility $facility): View
    {
        $this->assertBelongsToAccessibleTenant($facility);

        return view('admin.modules.form', $this->formContext($facility));
    }

    public function update(Request $request, Facility $facility): RedirectResponse
    {
        $this->assertBelongsToAccessibleTenant($facility);
        $validated = $request->validate([
            'name_en' => ['required', 'string', 'max:190'],
            'name_ar' => ['required', 'string', 'max:190'],
            'location_en' => ['nullable', 'string', 'max:190'],
            'location_ar' => ['nullable', 'string', 'max:190'],
            'capacity' => ['nullable', 'integer', 'min:1'],
            'equipment_en' => ['nullable', 'string'],
            'equipment_ar' => ['nullable', 'string'],
            'description_en' => ['nullable', 'string'],
            'description_ar' => ['nullable', 'string'],
            'status' => ['required', 'in:draft,published,archived'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $facility->update(array_merge($validated, [
            'description_en' => $this->sanitizer->sanitize($validated['description_en'] ?? null),
            'description_ar' => $this->sanitizer->sanitize($validated['description_ar'] ?? null),
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
        ]));

        $this->logger->log('facility_updated', $facility, 'Updated facility '.$facility->name_en, null, null, $facility->faculty_id);

        return redirect()->route('admin.facilities.index')->with('success', __('cms.messages.updated', ['item' => __('cms.nav.facilities')]));
    }

    public function destroy(Facility $facility): RedirectResponse
    {
        $this->assertBelongsToAccessibleTenant($facility);
        $facility->delete();
        $this->logger->log('facility_deleted', $facility, 'Deleted facility '.$facility->name_en, null, null, $facility->faculty_id);

        return redirect()->route('admin.facilities.index')->with('success', __('cms.messages.deleted', ['item' => __('cms.nav.facilities')]));
    }

    /**
     * @return array<string, mixed>
     */
    private function formContext(Facility $item): array
    {
        return [
            'moduleKey' => 'facilities',
            'routePrefix' => 'admin.facilities',
            'item' => $item,
            'fields' => [
                ['name' => 'name_en', 'label' => __('cms.fields.name_en'), 'type' => 'text', 'required' => true, 'col' => 6],
                ['name' => 'name_ar', 'label' => __('cms.fields.name_ar'), 'type' => 'text', 'required' => true, 'rtl' => true, 'col' => 6],
                ['name' => 'location_en', 'label' => __('cms.fields.location_en'), 'type' => 'text', 'col' => 5],
                ['name' => 'location_ar', 'label' => __('cms.fields.location_ar'), 'type' => 'text', 'rtl' => true, 'col' => 5],
                ['name' => 'capacity', 'label' => __('cms.fields.capacity'), 'type' => 'number', 'col' => 2],
                ['name' => 'equipment_en', 'label' => __('cms.fields.equipment_en'), 'type' => 'textarea', 'col' => 6],
                ['name' => 'equipment_ar', 'label' => __('cms.fields.equipment_ar'), 'type' => 'textarea', 'rtl' => true, 'col' => 6],
                ['name' => 'description_en', 'label' => __('cms.fields.description_en'), 'type' => 'editor', 'col' => 12],
                ['name' => 'description_ar', 'label' => __('cms.fields.description_ar'), 'type' => 'editor', 'rtl' => true, 'col' => 12],
            ],
        ];
    }
}
