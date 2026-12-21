<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesTenantScope;
use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Services\ActivityLogger;
use App\Services\HtmlSanitizerService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DepartmentController extends Controller
{
    use HandlesTenantScope;

    public function __construct(
        private readonly ActivityLogger $logger,
        private readonly HtmlSanitizerService $sanitizer
    ) {}

    public function index(Request $request): View
    {
        $query = Department::query()->forCurrentTenant()->with('faculty')->withCount('academicPrograms');
        if ($request->filled('search')) {
            $like = '%'.trim((string) $request->query('search')).'%';
            $query->where(fn ($q) => $q->where('name_en', 'like', $like)->orWhere('name_ar', 'like', $like)->orWhere('code', 'like', $like));
        }

        return view('admin.modules.index', [
            'moduleKey' => 'departments',
            'routePrefix' => 'admin.departments',
            'permissionPrefix' => 'departments',
            'items' => $query->orderBy('sort_order')->latest()->paginate(15)->withQueryString(),
            'titleField' => 'name',
            'extraColumnLabel' => __('cms.fields.head_name_en'),
            'extraColumnCallback' => fn ($item) => $item->translated('head_name') ?: '—',
        ]);
    }

    public function create(): View
    {
        return view('admin.modules.form', $this->formContext(new Department(['status' => 'published', 'sort_order' => 0])));
    }

    public function store(Request $request): RedirectResponse
    {
        $facultyId = $this->resolveFacultyIdForWrite($request);
        $validated = $request->validate([
            'faculty_id' => ['nullable', 'integer', 'exists:faculties,id'],
            'code' => ['nullable', 'string', 'max:30'],
            'name_en' => ['required', 'string', 'max:190'],
            'name_ar' => ['required', 'string', 'max:190'],
            'head_name_en' => ['nullable', 'string', 'max:150'],
            'head_name_ar' => ['nullable', 'string', 'max:150'],
            'email' => ['nullable', 'email', 'max:190'],
            'phone' => ['nullable', 'string', 'max:50'],
            'description_en' => ['nullable', 'string'],
            'description_ar' => ['nullable', 'string'],
            'status' => ['required', 'in:draft,published,archived'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $department = Department::query()->create(array_merge($validated, [
            'faculty_id' => $facultyId,
            'slug_en' => $this->uniqueSlug(Department::class, $facultyId, 'slug_en', $validated['name_en']),
            'slug_ar' => $this->uniqueSlug(Department::class, $facultyId, 'slug_ar', $validated['name_en'].'-ar'),
            'description_en' => $this->sanitizer->sanitize($validated['description_en'] ?? null),
            'description_ar' => $this->sanitizer->sanitize($validated['description_ar'] ?? null),
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
        ]));

        $this->logger->log('department_created', $department, 'Created department '.$department->name_en, null, null, $facultyId);

        return redirect()->route('admin.departments.index')->with('success', __('cms.messages.created', ['item' => __('cms.nav.departments')]));
    }

    public function edit(Department $department): View
    {
        $this->assertBelongsToAccessibleTenant($department);

        return view('admin.modules.form', $this->formContext($department));
    }

    public function update(Request $request, Department $department): RedirectResponse
    {
        $this->assertBelongsToAccessibleTenant($department);
        $validated = $request->validate([
            'code' => ['nullable', 'string', 'max:30'],
            'name_en' => ['required', 'string', 'max:190'],
            'name_ar' => ['required', 'string', 'max:190'],
            'head_name_en' => ['nullable', 'string', 'max:150'],
            'head_name_ar' => ['nullable', 'string', 'max:150'],
            'email' => ['nullable', 'email', 'max:190'],
            'phone' => ['nullable', 'string', 'max:50'],
            'description_en' => ['nullable', 'string'],
            'description_ar' => ['nullable', 'string'],
            'status' => ['required', 'in:draft,published,archived'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $department->update(array_merge($validated, [
            'description_en' => $this->sanitizer->sanitize($validated['description_en'] ?? null),
            'description_ar' => $this->sanitizer->sanitize($validated['description_ar'] ?? null),
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
        ]));

        $this->logger->log('department_updated', $department, 'Updated department '.$department->name_en, null, null, $department->faculty_id);

        return redirect()->route('admin.departments.index')->with('success', __('cms.messages.updated', ['item' => __('cms.nav.departments')]));
    }

    public function destroy(Department $department): RedirectResponse
    {
        $this->assertBelongsToAccessibleTenant($department);
        $department->delete();
        $this->logger->log('department_deleted', $department, 'Deleted department '.$department->name_en, null, null, $department->faculty_id);

        return redirect()->route('admin.departments.index')->with('success', __('cms.messages.deleted', ['item' => __('cms.nav.departments')]));
    }

    /**
     * @return array<string, mixed>
     */
    private function formContext(Department $item): array
    {
        return [
            'moduleKey' => 'departments',
            'routePrefix' => 'admin.departments',
            'item' => $item,
            'fields' => [
                ['name' => 'code', 'label' => __('cms.fields.code'), 'type' => 'text', 'col' => 4],
                ['name' => 'email', 'label' => __('cms.fields.email'), 'type' => 'email', 'col' => 4],
                ['name' => 'phone', 'label' => __('cms.fields.phone'), 'type' => 'text', 'col' => 4],
                ['name' => 'name_en', 'label' => __('cms.fields.name_en'), 'type' => 'text', 'required' => true, 'col' => 6],
                ['name' => 'name_ar', 'label' => __('cms.fields.name_ar'), 'type' => 'text', 'required' => true, 'rtl' => true, 'col' => 6],
                ['name' => 'head_name_en', 'label' => __('cms.fields.head_name_en'), 'type' => 'text', 'col' => 6],
                ['name' => 'head_name_ar', 'label' => __('cms.fields.head_name_ar'), 'type' => 'text', 'rtl' => true, 'col' => 6],
                ['name' => 'description_en', 'label' => __('cms.fields.description_en'), 'type' => 'editor', 'col' => 12],
                ['name' => 'description_ar', 'label' => __('cms.fields.description_ar'), 'type' => 'editor', 'rtl' => true, 'col' => 12],
            ],
        ];
    }
}
