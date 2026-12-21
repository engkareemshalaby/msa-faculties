<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class RoleController extends Controller
{
    public function __construct(private readonly ActivityLogger $logger) {}

    public function index(): View
    {
        $roles = Role::query()
            ->withCount(['permissions', 'globalUsers', 'facultyAssignments'])
            ->orderByDesc('level')
            ->get();

        return view('admin.roles.index', ['roles' => $roles]);
    }

    public function create(): View
    {
        return view('admin.roles.form', [
            'role' => new Role(['scope' => Role::SCOPE_FACULTY, 'level' => 150]),
            'permissionsByModule' => Permission::query()->orderBy('module')->orderBy('action')->get()->groupBy('module'),
            'selectedPermissions' => [],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        /** @var User $actor */
        $actor = Auth::user();

        $validated = $request->validate([
            'display_name_en' => ['required', 'string', 'max:120'],
            'display_name_ar' => ['required', 'string', 'max:120'],
            'slug' => ['nullable', 'string', 'max:100', Rule::unique('roles', 'slug')],
            'description_en' => ['nullable', 'string', 'max:500'],
            'description_ar' => ['nullable', 'string', 'max:500'],
            'scope' => ['required', 'in:global,faculty'],
            'level' => ['required', 'integer', 'min:10', 'max:900'],
            'permissions' => ['nullable', 'array'],
            'permissions.*' => ['integer', 'exists:permissions,id'],
        ]);

        if (($validated['scope'] === Role::SCOPE_GLOBAL || (int) $validated['level'] >= $actor->highestRoleLevel()) && ! $actor->isSuperAdmin()) {
            abort(403, __('cms.errors.privilege_escalation'));
        }

        $role = Role::query()->create([
            'name' => $validated['display_name_en'],
            'slug' => Str::slug((string) (($validated['slug'] ?? null) ?: $validated['display_name_en']), '_'),
            'display_name_en' => $validated['display_name_en'],
            'display_name_ar' => $validated['display_name_ar'],
            'description_en' => $validated['description_en'] ?? null,
            'description_ar' => $validated['description_ar'] ?? null,
            'scope' => $validated['scope'],
            'level' => (int) $validated['level'],
            'is_system' => false,
        ]);

        $role->permissions()->sync($validated['permissions'] ?? []);

        $this->logger->log('role_created', $role, 'Created role '.$role->slug, null, [
            'slug' => $role->slug,
            'scope' => $role->scope,
            'permissions_count' => count($validated['permissions'] ?? []),
        ]);

        return redirect()->route('admin.roles.index')
            ->with('success', __('cms.messages.created', ['item' => __('cms.nav.roles')]));
    }

    public function edit(Role $role): View
    {
        return view('admin.roles.form', [
            'role' => $role,
            'permissionsByModule' => Permission::query()->orderBy('module')->orderBy('action')->get()->groupBy('module'),
            'selectedPermissions' => $role->permissions()->pluck('permissions.id')->all(),
        ]);
    }

    public function update(Request $request, Role $role): RedirectResponse
    {
        /** @var User $actor */
        $actor = Auth::user();

        if ($role->slug === Role::SUPER_ADMIN && ! $actor->isSuperAdmin()) {
            abort(403, __('cms.errors.protected_role'));
        }

        if (($role->scope === Role::SCOPE_GLOBAL || $role->level >= $actor->highestRoleLevel()) && ! $actor->isSuperAdmin()) {
            abort(403, __('cms.errors.privilege_escalation'));
        }

        $validated = $request->validate([
            'display_name_en' => ['required', 'string', 'max:120'],
            'display_name_ar' => ['required', 'string', 'max:120'],
            'description_en' => ['nullable', 'string', 'max:500'],
            'description_ar' => ['nullable', 'string', 'max:500'],
            'scope' => ['required', 'in:global,faculty'],
            'level' => ['required', 'integer', 'min:10', 'max:1000'],
            'permissions' => ['nullable', 'array'],
            'permissions.*' => ['integer', 'exists:permissions,id'],
        ]);

        $oldPerms = $role->permissions()->pluck('name')->all();

        $role->update([
            'name' => $validated['display_name_en'],
            'display_name_en' => $validated['display_name_en'],
            'display_name_ar' => $validated['display_name_ar'],
            'description_en' => $validated['description_en'] ?? null,
            'description_ar' => $validated['description_ar'] ?? null,
            'scope' => $role->is_system ? $role->scope : $validated['scope'],
            'level' => $role->is_system ? $role->level : (int) $validated['level'],
        ]);

        if ($role->slug !== Role::SUPER_ADMIN) {
            $role->permissions()->sync($validated['permissions'] ?? []);
        }

        $this->logger->log('role_permissions_updated', $role, 'Updated permissions for role '.$role->slug, ['permissions' => $oldPerms], ['permissions' => $role->permissions()->pluck('name')->all()]);

        return redirect()->route('admin.roles.index')
            ->with('success', __('cms.messages.updated', ['item' => __('cms.nav.roles')]));
    }

    public function destroy(Role $role): RedirectResponse
    {
        if ($role->isProtected()) {
            return back()->with('error', __('cms.errors.protected_role'));
        }

        if ($role->facultyAssignments()->exists() || $role->globalUsers()->exists()) {
            return back()->with('error', 'Cannot delete a role currently assigned to users.');
        }

        $slug = $role->slug;
        $role->delete();
        $this->logger->log('role_deleted', null, 'Deleted custom role '.$slug);

        return redirect()->route('admin.roles.index')
            ->with('success', __('cms.messages.deleted', ['item' => __('cms.nav.roles')]));
    }
}
