<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesTenantScope;
use App\Http\Controllers\Controller;
use App\Models\AcademicProgram;
use App\Models\Department;
use App\Services\ActivityLogger;
use App\Services\HtmlSanitizerService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AcademicProgramController extends Controller
{
    use HandlesTenantScope;

    public function __construct(
        private readonly ActivityLogger $logger,
        private readonly HtmlSanitizerService $sanitizer
    ) {}

    public function index(Request $request): View
    {
        $query = AcademicProgram::query()->forCurrentTenant()->with(['faculty', 'department']);
        if ($request->filled('search')) {
            $like = '%'.trim((string) $request->query('search')).'%';
            $query->where(fn ($q) => $q->where('name_en', 'like', $like)->orWhere('name_ar', 'like', $like));
        }

        return view('admin.modules.index', [
            'moduleKey' => 'programs',
            'routePrefix' => 'admin.programs',
            'permissionPrefix' => 'programs',
            'items' => $query->orderBy('sort_order')->latest()->paginate(15)->withQueryString(),
            'titleField' => 'name',
            'extraColumnLabel' => __('cms.fields.degree_type'),
            'extraColumnCallback' => fn ($item) => ucfirst($item->degree_type).' ('.$item->duration_years.'y)',
        ]);
    }

    public function create(): View
    {
        return view('admin.modules.form', $this->formContext(new AcademicProgram(['degree_type' => 'bachelor', 'duration_years' => 4, 'status' => 'published'])));
    }

    public function store(Request $request): RedirectResponse
    {
        $facultyId = $this->resolveFacultyIdForWrite($request);
        $validated = $this->validateProgram($request);

        $program = AcademicProgram::query()->create(array_merge($validated, [
            'faculty_id' => $facultyId,
            'slug_en' => $this->uniqueSlug(AcademicProgram::class, $facultyId, 'slug_en', $validated['name_en']),
            'slug_ar' => $this->uniqueSlug(AcademicProgram::class, $facultyId, 'slug_ar', $validated['name_en'].'-ar'),
            'overview_en' => $this->sanitizer->sanitize($validated['overview_en'] ?? null),
            'overview_ar' => $this->sanitizer->sanitize($validated['overview_ar'] ?? null),
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
        ]));

        $this->logger->log('program_created', $program, 'Created academic program '.$program->name_en, null, null, $facultyId);

        return redirect()->route('admin.programs.index')->with('success', __('cms.messages.created', ['item' => __('cms.nav.programs')]));
    }

    public function edit(AcademicProgram $program): View
    {
        $this->assertBelongsToAccessibleTenant($program);

        return view('admin.modules.form', $this->formContext($program));
    }

    public function update(Request $request, AcademicProgram $program): RedirectResponse
    {
        $this->assertBelongsToAccessibleTenant($program);
        $validated = $this->validateProgram($request);

        $program->update(array_merge($validated, [
            'overview_en' => $this->sanitizer->sanitize($validated['overview_en'] ?? null),
            'overview_ar' => $this->sanitizer->sanitize($validated['overview_ar'] ?? null),
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
        ]));

        $this->logger->log('program_updated', $program, 'Updated academic program '.$program->name_en, null, null, $program->faculty_id);

        return redirect()->route('admin.programs.index')->with('success', __('cms.messages.updated', ['item' => __('cms.nav.programs')]));
    }

    public function destroy(AcademicProgram $program): RedirectResponse
    {
        $this->assertBelongsToAccessibleTenant($program);
        $program->delete();
        $this->logger->log('program_deleted', $program, 'Deleted academic program '.$program->name_en, null, null, $program->faculty_id);

        return redirect()->route('admin.programs.index')->with('success', __('cms.messages.deleted', ['item' => __('cms.nav.programs')]));
    }

    /**
     * @return array<string, mixed>
     */
    private function validateProgram(Request $request): array
    {
        return $request->validate([
            'faculty_id' => ['nullable', 'integer', 'exists:faculties,id'],
            'department_id' => ['nullable', 'integer', 'exists:departments,id'],
            'code' => ['nullable', 'string', 'max:30'],
            'degree_type' => ['required', 'in:bachelor,master,phd,diploma,certificate'],
            'name_en' => ['required', 'string', 'max:190'],
            'name_ar' => ['required', 'string', 'max:190'],
            'duration_years' => ['required', 'integer', 'min:1', 'max:8'],
            'credit_hours' => ['nullable', 'integer', 'min:1', 'max:400'],
            'summary_en' => ['nullable', 'string', 'max:1000'],
            'summary_ar' => ['nullable', 'string', 'max:1000'],
            'overview_en' => ['nullable', 'string'],
            'overview_ar' => ['nullable', 'string'],
            'status' => ['required', 'in:draft,published,archived'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function formContext(AcademicProgram $item): array
    {
        $departments = Department::query()->forCurrentTenant()->orderBy('name_en')->pluck('name_en', 'id')->all();

        return [
            'moduleKey' => 'programs',
            'routePrefix' => 'admin.programs',
            'item' => $item,
            'fields' => [
                ['name' => 'code', 'label' => __('cms.fields.code'), 'type' => 'text', 'col' => 3],
                ['name' => 'degree_type', 'label' => __('cms.fields.degree_type'), 'type' => 'select', 'options' => ['bachelor' => 'Bachelor', 'master' => 'Master', 'phd' => 'PhD', 'diploma' => 'Diploma', 'certificate' => 'Certificate'], 'col' => 3],
                ['name' => 'duration_years', 'label' => __('cms.fields.duration_years'), 'type' => 'number', 'col' => 3],
                ['name' => 'credit_hours', 'label' => __('cms.fields.credit_hours'), 'type' => 'number', 'col' => 3],
                ['name' => 'department_id', 'label' => __('cms.fields.department'), 'type' => 'select', 'options' => $departments, 'nullable' => true, 'col' => 12],
                ['name' => 'name_en', 'label' => __('cms.fields.name_en'), 'type' => 'text', 'required' => true, 'col' => 6],
                ['name' => 'name_ar', 'label' => __('cms.fields.name_ar'), 'type' => 'text', 'required' => true, 'rtl' => true, 'col' => 6],
                ['name' => 'summary_en', 'label' => __('cms.fields.excerpt_en'), 'type' => 'textarea', 'col' => 6],
                ['name' => 'summary_ar', 'label' => __('cms.fields.excerpt_ar'), 'type' => 'textarea', 'rtl' => true, 'col' => 6],
                ['name' => 'overview_en', 'label' => __('cms.fields.content_en'), 'type' => 'editor', 'col' => 12],
                ['name' => 'overview_ar', 'label' => __('cms.fields.content_ar'), 'type' => 'editor', 'rtl' => true, 'col' => 12],
            ],
        ];
    }
}
