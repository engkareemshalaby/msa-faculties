<?php

namespace App\Http\Middleware;

use App\Models\User;
use App\Services\TenantContext;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RequirePermission
{
    public function __construct(private readonly TenantContext $tenantContext) {}

    public function handle(Request $request, Closure $next, string $permission): Response
    {
        /** @var User|null $user */
        $user = Auth::user();

        if (! $user) {
            return redirect()->route('login');
        }

        $permissions = array_filter(array_map('trim', explode('|', $permission)));
        $facultyId = $this->tenantContext->facultyId();

        foreach ($permissions as $perm) {
            if ($user->hasPermission($perm, $facultyId)) {
                return $next($request);
            }
        }

        abort(403, __('cms.errors.forbidden'));
    }
}
