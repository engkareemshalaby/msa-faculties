<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Domain;
use App\Models\Faculty;
use App\Models\SeoSetting;
use App\Models\User;
use App\Services\ActivityLogger;
use App\Services\TenantContext;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class FacultyController extends Controller
{
    public function __construct(
        private readonly TenantContext $tenantContext,
        private readonly ActivityLogger $logger
    ) {}

    public function index(Request $request): View
    {
        /** @var User $user */
        $user = Auth::user();
        $accessibleIds = $this->tenantContext->accessibleFacultyIds($user);

        $query = Faculty::query()
            ->with(['primaryDomain', 'domains'])
            ->withCount(['pages', 'news', 'events', 'academicPrograms', 'users'])
            ->whereIn('id', $accessibleIds);

        if ($request->filled('search')) {
            $like = '%'.trim((string) $request->query('search')).'%';
            $query->where(fn ($q) => $q->where('name_en', 'like', $like)
                ->orWhere('name_ar', 'like', $like)
                ->orWhere('code', 'like', $like)
                ->orWhere('slug', 'like', $like));
        }

        if ($request->filled('status')) {
            $query->where('is_active', $request->query('status') === 'active');
        }

        $faculties = $query->orderBy('name_en')->paginate(15)->withQueryString();

        return view('admin.faculties.index', [
            'faculties' => $faculties,
        ]);
    }

    public function create(): View
    {
        return view('admin.faculties.form', [
            'faculty' => new Faculty([
                'primary_color' => '#0B1F3A',
                'secondary_color' => '#C8A45D',
                'is_active' => true,
            ]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateFaculty($request);

        $faculty = DB::transaction(function () use ($request, $validated): Faculty {
            $slug = Str::slug((string) (($validated['slug'] ?? null) ?: $validated['name_en']));
            $faculty = Faculty::query()->create([
                'code' => strtoupper($validated['code']),
                'slug' => $slug,
                'name_en' => $validated['name_en'],
                'name_ar' => $validated['name_ar'],
                'short_name_en' => $validated['short_name_en'] ?? null,
                'short_name_ar' => $validated['short_name_ar'] ?? null,
                'description_en' => $validated['description_en'] ?? null,
                'description_ar' => $validated['description_ar'] ?? null,
                'primary_color' => $validated['primary_color'],
                'secondary_color' => $validated['secondary_color'],
                'email' => $validated['email'] ?? null,
                'phone' => $validated['phone'] ?? null,
                'address_en' => $validated['address_en'] ?? null,
                'address_ar' => $validated['address_ar'] ?? null,
                'social_links' => array_filter((array) ($validated['social_links'] ?? [])),
                'homepage_layout' => $validated['homepage_layout'] ?? ['hero_style' => 'academic_split', 'show_news' => true, 'show_events' => true, 'show_programs' => true],
                'seo_defaults' => $validated['seo_defaults'] ?? [],
                'is_active' => $request->boolean('is_active', true),
                'maintenance_mode' => $request->boolean('maintenance_mode', false),
                'maintenance_message_en' => $validated['maintenance_message_en'] ?? null,
                'maintenance_message_ar' => $validated['maintenance_message_ar'] ?? null,
            ]);

            $this->storeBrandAssets($request, $faculty);

            if (! empty($validated['primary_domain'])) {
                Domain::query()->create([
                    'faculty_id' => $faculty->id,
                    'domain' => strtolower(trim($validated['primary_domain'])),
                    'is_primary' => true,
                    'is_active' => true,
                    'verified_at' => now(),
                ]);
            }

            SeoSetting::query()->firstOrCreate(
                ['faculty_id' => $faculty->id],
                [
                    'default_meta_title_en' => $faculty->name_en.' | MSA University',
                    'default_meta_title_ar' => $faculty->name_ar.' | جامعة MSA',
                    'default_meta_description_en' => $faculty->description_en,
                    'default_meta_description_ar' => $faculty->description_ar,
                    'sitemap_enabled' => true,
                    'hreflang_enabled' => true,
                ]
            );

            return $faculty;
        });

        $this->logger->log('faculty_created', $faculty, 'Created faculty '.$faculty->name_en, null, $faculty->only(['code', 'slug', 'name_en', 'is_active']), $faculty->id);

        return redirect()->route('admin.faculties.edit', $faculty)
            ->with('success', __('cms.messages.created', ['item' => __('cms.fields.faculty')]));
    }

    public function edit(Faculty $faculty): View
    {
        /** @var User $user */
        $user = Auth::user();
        if (! $user->canAccessFaculty($faculty->id)) {
            abort(403, __('cms.errors.unauthorized_faculty'));
        }

        return view('admin.faculties.form', [
            'faculty' => $faculty->load('domains'),
        ]);
    }

    public function update(Request $request, Faculty $faculty): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();
        if (! $user->canAccessFaculty($faculty->id)) {
            abort(403, __('cms.errors.unauthorized_faculty'));
        }

        $validated = $this->validateFaculty($request, $faculty);
        $old = $faculty->only(['code', 'slug', 'name_en', 'name_ar', 'is_active', 'maintenance_mode']);

        $faculty->update([
            'code' => strtoupper($validated['code']),
            'slug' => Str::slug((string) (($validated['slug'] ?? null) ?: $faculty->slug)),
            'name_en' => $validated['name_en'],
            'name_ar' => $validated['name_ar'],
            'short_name_en' => $validated['short_name_en'] ?? null,
            'short_name_ar' => $validated['short_name_ar'] ?? null,
            'description_en' => $validated['description_en'] ?? null,
            'description_ar' => $validated['description_ar'] ?? null,
            'primary_color' => $validated['primary_color'],
            'secondary_color' => $validated['secondary_color'],
            'email' => $validated['email'] ?? null,
            'phone' => $validated['phone'] ?? null,
            'address_en' => $validated['address_en'] ?? null,
            'address_ar' => $validated['address_ar'] ?? null,
            'social_links' => array_filter((array) ($validated['social_links'] ?? [])),
            'homepage_layout' => $validated['homepage_layout'] ?? $faculty->homepage_layout,
            'seo_defaults' => $validated['seo_defaults'] ?? $faculty->seo_defaults,
            'is_active' => $request->boolean('is_active', true),
            'maintenance_mode' => $request->boolean('maintenance_mode', false),
            'maintenance_message_en' => $validated['maintenance_message_en'] ?? null,
            'maintenance_message_ar' => $validated['maintenance_message_ar'] ?? null,
        ]);

        $this->storeBrandAssets($request, $faculty);

        $this->logger->log('faculty_updated', $faculty, 'Updated faculty '.$faculty->name_en, $old, $faculty->only(['code', 'slug', 'name_en', 'name_ar', 'is_active', 'maintenance_mode']), $faculty->id);

        return back()->with('success', __('cms.messages.updated', ['item' => __('cms.fields.faculty')]));
    }

    public function toggleStatus(Faculty $faculty): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();
        if (! $user->canAccessFaculty($faculty->id)) {
            abort(403, __('cms.errors.unauthorized_faculty'));
        }

        $old = ['is_active' => $faculty->is_active];
        $faculty->update(['is_active' => ! $faculty->is_active]);

        $this->logger->log('faculty_status_toggled', $faculty, 'Toggled faculty status', $old, ['is_active' => $faculty->is_active], $faculty->id);

        return back()->with('success', __('cms.messages.status_updated'));
    }

    public function storeDomain(Request $request, Faculty $faculty): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();
        if (! $user->canAccessFaculty($faculty->id)) {
            abort(403, __('cms.errors.unauthorized_faculty'));
        }

        $validated = $request->validate([
            'domain' => ['required', 'string', 'max:190', Rule::unique('domains', 'domain')],
            'is_primary' => ['nullable', 'boolean'],
        ]);

        $isPrimary = $request->boolean('is_primary');
        if ($isPrimary) {
            $faculty->domains()->update(['is_primary' => false]);
        }

        $domain = Domain::query()->create([
            'faculty_id' => $faculty->id,
            'domain' => strtolower(trim($validated['domain'])),
            'is_primary' => $isPrimary || $faculty->domains()->count() === 0,
            'is_active' => true,
            'verified_at' => now(),
        ]);

        $this->logger->log('domain_added', $domain, 'Added domain '.$domain->domain.' to '.$faculty->name_en, null, $domain->only(['domain', 'is_primary']), $faculty->id);

        return back()->with('success', __('cms.messages.created', ['item' => __('cms.fields.domain')]));
    }

    public function destroyDomain(Faculty $faculty, Domain $domain): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();
        if (! $user->canAccessFaculty($faculty->id) || $domain->faculty_id !== $faculty->id) {
            abort(403, __('cms.errors.unauthorized_faculty'));
        }

        $domainName = $domain->domain;
        $domain->delete();

        $this->logger->log('domain_deleted', $faculty, 'Removed domain '.$domainName, ['domain' => $domainName], null, $faculty->id);

        return back()->with('success', __('cms.messages.deleted', ['item' => __('cms.fields.domain')]));
    }

    public function destroy(Faculty $faculty): RedirectResponse
    {
        $faculty->delete();
        $this->logger->log('faculty_deleted', $faculty, 'Soft-deleted faculty '.$faculty->name_en, null, null, $faculty->id);

        return redirect()->route('admin.faculties.index')
            ->with('success', __('cms.messages.deleted', ['item' => __('cms.fields.faculty')]));
    }

    /**
     * @return array<string, mixed>
     */
    private function validateFaculty(Request $request, ?Faculty $faculty = null): array
    {
        return $request->validate([
            'code' => ['required', 'string', 'max:20', Rule::unique('faculties', 'code')->ignore($faculty?->id)],
            'slug' => ['nullable', 'string', 'max:100', Rule::unique('faculties', 'slug')->ignore($faculty?->id)],
            'name_en' => ['required', 'string', 'max:190'],
            'name_ar' => ['required', 'string', 'max:190'],
            'short_name_en' => ['nullable', 'string', 'max:100'],
            'short_name_ar' => ['nullable', 'string', 'max:100'],
            'description_en' => ['nullable', 'string', 'max:2000'],
            'description_ar' => ['nullable', 'string', 'max:2000'],
            'primary_color' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'secondary_color' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'email' => ['nullable', 'email', 'max:190'],
            'phone' => ['nullable', 'string', 'max:50'],
            'address_en' => ['nullable', 'string', 'max:255'],
            'address_ar' => ['nullable', 'string', 'max:255'],
            'primary_domain' => [$faculty ? 'nullable' : 'nullable', 'string', 'max:190', Rule::unique('domains', 'domain')],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'favicon' => ['nullable', 'image', 'mimes:png,webp,ico', 'max:512'],
            'social_links' => ['nullable', 'array'],
            'social_links.*' => ['nullable', 'url', 'max:255'],
            'homepage_layout' => ['nullable', 'array'],
            'seo_defaults' => ['nullable', 'array'],
            'maintenance_message_en' => ['nullable', 'string', 'max:255'],
            'maintenance_message_ar' => ['nullable', 'string', 'max:255'],
        ]);
    }

    private function storeBrandAssets(Request $request, Faculty $faculty): void
    {
        $updates = [];
        if ($request->hasFile('logo')) {
            $updates['logo_path'] = $request->file('logo')->store('branding/faculty-'.$faculty->id, 'public');
        }
        if ($request->hasFile('favicon')) {
            $updates['favicon_path'] = $request->file('favicon')->store('branding/faculty-'.$faculty->id, 'public');
        }
        if (! empty($updates)) {
            $faculty->update($updates);
        }
    }
}
