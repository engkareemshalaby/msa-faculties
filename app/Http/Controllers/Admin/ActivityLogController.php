<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\User;
use App\Services\TenantContext;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ActivityLogController extends Controller
{
    public function __construct(private readonly TenantContext $tenantContext) {}

    public function index(Request $request): View
    {
        $query = $this->scopedQuery($request);
        $logs = $query->paginate(25)->withQueryString();
        $actions = ActivityLog::query()->select('action')->distinct()->orderBy('action')->pluck('action');

        return view('admin.activity-logs.index', [
            'logs' => $logs,
            'actions' => $actions,
        ]);
    }

    public function export(Request $request): StreamedResponse
    {
        $logs = $this->scopedQuery($request)->limit(2000)->get();

        return response()->streamDownload(function () use ($logs): void {
            $handle = fopen('php://output', 'w');
            if ($handle === false) {
                return;
            }
            fputcsv($handle, ['Timestamp', 'Actor', 'Faculty', 'Action', 'Subject', 'Description', 'IP']);
            foreach ($logs as $log) {
                fputcsv($handle, [
                    $log->created_at?->toIso8601String(),
                    $log->user?->email ?? 'System',
                    $log->faculty?->code ?? 'Global',
                    $log->action,
                    $log->shortSubjectType().'#'.$log->subject_id,
                    $log->description,
                    $log->ip_address,
                ]);
            }
            fclose($handle);
        }, 'msa-activity-log-'.now()->format('Y-m-d').'.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    private function scopedQuery(Request $request): Builder
    {
        /** @var User $user */
        $user = Auth::user();
        $accessibleIds = $this->tenantContext->accessibleFacultyIds($user);

        $query = ActivityLog::query()->with(['user', 'faculty'])->latest('created_at');

        if ($this->tenantContext->isResolved()) {
            $query->where('faculty_id', $this->tenantContext->facultyId());
        } elseif (! $user->hasGlobalAccess()) {
            $query->whereIn('faculty_id', $accessibleIds);
        }

        if ($request->filled('search')) {
            $like = '%'.trim((string) $request->query('search')).'%';
            $query->where(fn (Builder $q) => $q->where('description', 'like', $like)
                ->orWhere('action', 'like', $like)
                ->orWhereHas('user', fn (Builder $u) => $u->where('name', 'like', $like)->orWhere('email', 'like', $like)));
        }

        if ($request->filled('action_type')) {
            $query->where('action', $request->query('action_type'));
        }

        if ($request->filled('from')) {
            $query->whereDate('created_at', '>=', (string) $request->query('from'));
        }

        if ($request->filled('to')) {
            $query->whereDate('created_at', '<=', (string) $request->query('to'));
        }

        return $query;
    }
}
