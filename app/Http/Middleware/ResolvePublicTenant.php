<?php

namespace App\Http\Middleware;

use App\Models\Faculty;
use App\Services\TenantContext;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use Symfony\Component\HttpFoundation\Response;

class ResolvePublicTenant
{
    public function __construct(private readonly TenantContext $tenantContext) {}

    public function handle(Request $request, Closure $next): Response
    {
        $facultySlug = $request->route('faculty_slug');
        $faculty = null;

        if (is_string($facultySlug) && $facultySlug !== '') {
            $faculty = Faculty::query()->where('slug', $facultySlug)->first();
            $resolvedBy = 'path';
        } else {
            $host = $request->getHost();
            if ($this->tenantContext->isCentralHost($host)) {
                return $next($request);
            }

            $faculty = $this->tenantContext->resolveFromHost($host);
            $resolvedBy = 'host';
        }

        if (! $faculty || ! $faculty->is_active) {
            abort(404, __('cms.errors.unknown_tenant_domain'));
        }

        $this->tenantContext->setFaculty($faculty, $resolvedBy);
        View::share('currentFaculty', $faculty);
        View::share('tenantContext', $this->tenantContext);

        if ($faculty->maintenance_mode) {
            return response()->view('public.maintenance', [
                'faculty' => $faculty,
            ], 503);
        }

        return $next($request);
    }
}
