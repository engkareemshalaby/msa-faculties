<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Faculty;
use App\Models\FacultyUser;
use App\Models\Role;
use App\Models\User;
use App\Services\ActivityLogger;
use App\Services\TenantContext;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class UserController extends Controller
{
    public function __construct(
        private readonly TenantContext $tenantContext,
        private readonly ActivityLogger $logger
    ) {}

    public function index(Request $request): View
    {
        /** @var User $actor */
        $actor = Auth::user();
        $accessibleIds = $this->tenantContext->accessibleFacultyIds($actor);

        $query = User::query()->with(['globalRoles', 'facultyAssignments.faculty', 'facultyAssignments.role']);

        if ($this->tenantContext->isResolved()) {
            $facultyId = $this->tenantContext->facultyId();
            $query->whereHas('facultyAssignments', fn ($q) => $q->where('faculty_id', $facultyId));
        } elseif (! $actor->hasGlobalAccess()) {
            $query->whereHas('facultyAssignments', fn ($q) => $q->whereIn('faculty_id', $accessibleIds));
        }

        if ($request->filled('search')) {
            $like = '%'.trim((string) $request->query('search')).'%';
            $query->where(fn ($q) => $q->where('name', 'like', $like)->orWhere('email', 'like', $like));
        }

        if ($request->filled('status')) {
            $query->where('is_active', $request->query('status') === 'active');
        }

        $users = $query->orderBy('name')->paginate(15)->withQueryString();

        return view('admin.users.index', ['users' => $users]);
    }

    public function create(): View
    {
        /** @var User $actor */
        $actor = Auth::user();

        return view('admin.users.form', [
            'user' => new User(['locale' => 'en', 'theme' => 'light', 'is_active' => true]),
            'globalRoles' => $actor->isSuperAdmin()
                ? Role::query()->where('scope', Role::SCOPE_GLOBAL)->orderByDesc('level')->get()
                : collect(),
            'facultyRoles' => Role::query()
                ->where('scope', Role::SCOPE_FACULTY)
                ->where('level', '<', $actor->highestRoleLevel())
                ->orderByDesc('level')
                ->get(),
            'faculties' => $this->tenantContext->accessibleFaculties($actor),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        /** @var User $actor */
        $actor = Auth::user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:190', Rule::unique('users', 'email')],
            'password' => ['required', 'confirmed', Password::min(8)->mixedCase()->numbers()],
            'phone' => ['nullable', 'string', 'max:50'],
            'job_title_en' => ['nullable', 'string', 'max:120'],
            'job_title_ar' => ['nullable', 'string', 'max:120'],
            'locale' => ['required', 'in:en,ar'],
            'is_active' => ['nullable', 'boolean'],
            'global_roles' => ['nullable', 'array'],
            'global_roles.*' => ['integer', 'exists:roles,id'],
            'faculty_roles' => ['nullable', 'array'],
            'faculty_roles.*' => ['nullable', 'integer', 'exists:roles,id'],
        ]);

        $this->guardPrivilegeEscalation($actor, $validated['global_roles'] ?? [], $validated['faculty_roles'] ?? []);

        $user = DB::transaction(function () use ($request, $validated, $actor): User {
            $user = User::query()->create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'phone' => $validated['phone'] ?? null,
                'job_title_en' => $validated['job_title_en'] ?? null,
                'job_title_ar' => $validated['job_title_ar'] ?? null,
                'locale' => $validated['locale'],
                'is_active' => $request->boolean('is_active', true),
                'is_super_admin' => false,
                'email_verified_at' => now(),
            ]);

            $this->syncAssignments($actor, $user, $validated['global_roles'] ?? [], $validated['faculty_roles'] ?? []);

            return $user;
        });

        $this->logger->log('user_created', $user, 'Created user '.$user->email, null, ['email' => $user->email, 'is_active' => $user->is_active]);

        return redirect()->route('admin.users.index')
            ->with('success', __('cms.messages.created', ['item' => __('cms.nav.users')]));
    }

    public function edit(User $user): View
    {
        /** @var User $actor */
        $actor = Auth::user();
        if (! $actor->canManageUser($user)) {
            abort(403, __('cms.errors.privilege_escalation'));
        }

        return view('admin.users.form', [
            'user' => $user->load(['globalRoles', 'facultyAssignments']),
            'globalRoles' => $actor->isSuperAdmin()
                ? Role::query()->where('scope', Role::SCOPE_GLOBAL)->orderByDesc('level')->get()
                : collect(),
            'facultyRoles' => Role::query()
                ->where('scope', Role::SCOPE_FACULTY)
                ->where('level', '<', $actor->highestRoleLevel())
                ->orderByDesc('level')
                ->get(),
            'faculties' => $this->tenantContext->accessibleFaculties($actor),
        ]);
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        /** @var User $actor */
        $actor = Auth::user();
        if (! $actor->canManageUser($user)) {
            abort(403, __('cms.errors.privilege_escalation'));
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:190', Rule::unique('users', 'email')->ignore($user->id)],
            'password' => ['nullable', 'confirmed', Password::min(8)->mixedCase()->numbers()],
            'phone' => ['nullable', 'string', 'max:50'],
            'job_title_en' => ['nullable', 'string', 'max:120'],
            'job_title_ar' => ['nullable', 'string', 'max:120'],
            'locale' => ['required', 'in:en,ar'],
            'is_active' => ['nullable', 'boolean'],
            'global_roles' => ['nullable', 'array'],
            'global_roles.*' => ['integer', 'exists:roles,id'],
            'faculty_roles' => ['nullable', 'array'],
            'faculty_roles.*' => ['nullable', 'integer', 'exists:roles,id'],
        ]);

        $this->guardPrivilegeEscalation($actor, $validated['global_roles'] ?? [], $validated['faculty_roles'] ?? []);

        $old = $user->only(['name', 'email', 'is_active', 'locale']);

        DB::transaction(function () use ($request, $validated, $actor, $user): void {
            $data = [
                'name' => $validated['name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'] ?? null,
                'job_title_en' => $validated['job_title_en'] ?? null,
                'job_title_ar' => $validated['job_title_ar'] ?? null,
                'locale' => $validated['locale'],
                'is_active' => $user->id === $actor->id ? true : $request->boolean('is_active', true),
            ];

            if (! empty($validated['password'])) {
                $data['password'] = Hash::make($validated['password']);
            }

            $user->update($data);
            $this->syncAssignments($actor, $user, $validated['global_roles'] ?? [], $validated['faculty_roles'] ?? []);
        });

        $this->logger->log('user_updated', $user, 'Updated user '.$user->email, $old, $user->only(['name', 'email', 'is_active', 'locale']));

        return redirect()->route('admin.users.index')
            ->with('success', __('cms.messages.updated', ['item' => __('cms.nav.users')]));
    }

    public function destroy(User $user): RedirectResponse
    {
        /** @var User $actor */
        $actor = Auth::user();
        if ($actor->id === $user->id || ! $actor->canManageUser($user) || $user->isSuperAdmin()) {
            abort(403, __('cms.errors.privilege_escalation'));
        }

        $user->delete();
        $this->logger->log('user_deleted', $user, 'Soft-deleted user '.$user->email);

        return redirect()->route('admin.users.index')
            ->with('success', __('cms.messages.deleted', ['item' => __('cms.nav.users')]));
    }

    /**
     * @param  array<int|string>  $globalRoleIds
     * @param  array<int|string, mixed>  $facultyRoles
     */
    private function guardPrivilegeEscalation(User $actor, array $globalRoleIds, array $facultyRoles): void
    {
        if (! empty($globalRoleIds) && ! $actor->isSuperAdmin()) {
            abort(403, __('cms.errors.privilege_escalation'));
        }

        $accessibleFacultyIds = $this->tenantContext->accessibleFacultyIds($actor);

        foreach ($facultyRoles as $facultyId => $roleId) {
            if (empty($roleId)) {
                continue;
            }
            if (! in_array((int) $facultyId, $accessibleFacultyIds, true)) {
                abort(403, __('cms.errors.unauthorized_faculty'));
            }
            $role = Role::query()->find((int) $roleId);
            if (! $role || ! $actor->canAssignRole($role)) {
                abort(403, __('cms.errors.privilege_escalation'));
            }
        }
    }

    /**
     * @param  array<int|string>  $globalRoleIds
     * @param  array<int|string, mixed>  $facultyRoles
     */
    private function syncAssignments(User $actor, User $target, array $globalRoleIds, array $facultyRoles): void
    {
        if ($actor->isSuperAdmin()) {
            $cleanGlobal = array_map('intval', $globalRoleIds);
            $target->globalRoles()->sync($cleanGlobal);

            $superRoleId = Role::query()->where('slug', Role::SUPER_ADMIN)->value('id');
            $target->forceFill(['is_super_admin' => $superRoleId && in_array((int) $superRoleId, $cleanGlobal, true)])->save();
        }

        $accessibleFacultyIds = $this->tenantContext->accessibleFacultyIds($actor);
        $first = true;

        foreach ($accessibleFacultyIds as $facultyId) {
            $roleId = $facultyRoles[$facultyId] ?? null;
            if (! empty($roleId)) {
                FacultyUser::query()->updateOrCreate(
                    ['faculty_id' => $facultyId, 'user_id' => $target->id],
                    ['role_id' => (int) $roleId, 'is_primary' => $first]
                );
                $first = false;
            } else {
                FacultyUser::query()
                    ->where('faculty_id', $facultyId)
                    ->where('user_id', $target->id)
                    ->delete();
            }
        }
    }
}
