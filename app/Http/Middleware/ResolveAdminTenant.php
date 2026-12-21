<?php

namespace App\Http\Middleware;

use App\Models\Faculty;
use App\Models\User;
use App\Services\TenantContext;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;
use Symfony\Component\HttpFoundation\Response;

class ResolveAdminTenant
{
    public function __construct(private readonly TenantContext $tenantContext) {}

    public function handle(Request $request, Closure $next): Response
    {
        /** @var User|null $user */
        $user = Auth::user();

        if (! $user) {
            return redirect()->route('login');
        }

        if (! $user->is_active) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')->withErrors([
                'email' => __('cms.auth.account_inactive'),
            ]);
        }

        $sessionKey = (string) config('tenancy.session_key', 'cms_active_faculty_id');
        $allValue = (string) config('tenancy.all_faculties_value', 'all');
        $selected = $request->session()->get($sessionKey);

        $accessibleFaculties = $this->tenantContext->accessibleFaculties($user);

        if ($selected === $allValue) {
            if ($user->hasGlobalAccess()) {
                $this->tenantContext->setAllFacultiesMode(true);
            } else {
                abort(403, __('cms.errors.unauthorized_all_faculties'));
            }
        } elseif ($selected !== null && $selected !== '') {
            $facultyId = (int) $selected;
            if (! $user->canAccessFaculty($facultyId)) {
                $request->session()->forget($sessionKey);
                abort(403, __('cms.errors.unauthorized_faculty'));
            }

            $faculty = Faculty::query()->find($facultyId);
            if (! $faculty) {
                $request->session()->forget($sessionKey);
                $this->resolveDefaultContext($user, $accessibleFaculties, $request, $sessionKey, $allValue);
            } else {
                $this->tenantContext->setFaculty($faculty, 'session');
            }
        } else {
            $this->resolveDefaultContext($user, $accessibleFaculties, $request, $sessionKey, $allValue);
        }

        View::share('tenantContext', $this->tenantContext);
        View::share('currentFaculty', $this->tenantContext->faculty());
        View::share('accessibleFaculties', $accessibleFaculties);
        View::share('isAllFacultiesView', $this->tenantContext->isAllFaculties());

        /** @var Response $response */
        $response = $next($request);
        $response->headers->set('X-Robots-Tag', 'noindex, nofollow, noarchive');

        return $response;
    }

    /**
     * @param  Collection<int, Faculty>  $accessibleFaculties
     */
    private function resolveDefaultContext(
        User $user,
        $accessibleFaculties,
        Request $request,
        string $sessionKey,
        string $allValue
    ): void {
        if ($user->hasGlobalAccess()) {
            $this->tenantContext->setAllFacultiesMode(true);
            $request->session()->put($sessionKey, $allValue);

            return;
        }

        $primaryAssignment = $user->facultyAssignments()->where('is_primary', true)->first();
        $defaultFaculty = $primaryAssignment
            ? $accessibleFaculties->firstWhere('id', $primaryAssignment->faculty_id)
            : $accessibleFaculties->first();

        if (! $defaultFaculty) {
            abort(403, __('cms.errors.no_assigned_faculties'));
        }

        $this->tenantContext->setFaculty($defaultFaculty, 'default');
        $request->session()->put($sessionKey, $defaultFaculty->id);
    }
}
