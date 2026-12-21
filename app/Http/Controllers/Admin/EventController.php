<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesTenantScope;
use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\User;
use App\Services\ActivityLogger;
use App\Services\HtmlSanitizerService;
use App\Services\RevisionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class EventController extends Controller
{
    use HandlesTenantScope;

    public function __construct(
        private readonly ActivityLogger $logger,
        private readonly HtmlSanitizerService $sanitizer,
        private readonly RevisionService $revisions
    ) {}

    public function index(Request $request): View
    {
        $viewMode = $request->query('view') === 'calendar' ? 'calendar' : 'list';
        $query = Event::query()->forCurrentTenant()->with(['faculty', 'author', 'featuredImage']);

        if ($request->filled('search')) {
            $like = '%'.trim((string) $request->query('search')).'%';
            $query->where(fn ($q) => $q->where('title_en', 'like', $like)->orWhere('title_ar', 'like', $like));
        }
        if ($request->filled('faculty_id') && Auth::user()?->canAccessFaculty((int) $request->query('faculty_id'))) {
            $query->where('faculty_id', (int) $request->query('faculty_id'));
        }
        if ($request->filled('status')) {
            $query->where('status', $request->query('status'));
        }

        $events = $viewMode === 'calendar'
            ? $query->orderBy('starts_at')->get()
            : match ($request->query('sort')) {
                'oldest' => $query->orderBy('starts_at')->paginate(15)->withQueryString(),
                'title_asc' => $query->orderBy('title_en')->paginate(15)->withQueryString(),
                default => $query->orderByDesc('starts_at')->paginate(15)->withQueryString(),
            };

        return view('admin.events.index', [
            'events' => $events,
            'viewMode' => $viewMode,
        ]);
    }

    public function create(): View
    {
        return view('admin.events.form', [
            'event' => new Event(['status' => 'draft', 'starts_at' => now()->addDays(7)]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $facultyId = $this->resolveFacultyIdForWrite($request);
        $validated = $this->validateEvent($request);
        $status = $this->enforceWorkflowPermission($validated['status']);

        $event = Event::query()->create([
            'faculty_id' => $facultyId,
            'title_en' => $validated['title_en'],
            'title_ar' => $validated['title_ar'],
            'slug_en' => $this->uniqueSlug(Event::class, $facultyId, 'slug_en', ($validated['slug_en'] ?? null) ?: $validated['title_en']),
            'slug_ar' => $this->uniqueSlug(Event::class, $facultyId, 'slug_ar', ($validated['slug_ar'] ?? null) ?: (($validated['slug_en'] ?? null) ?: $validated['title_en']).'-ar'),
            'summary_en' => $validated['summary_en'] ?? null,
            'summary_ar' => $validated['summary_ar'] ?? null,
            'description_en' => $this->sanitizer->sanitize($validated['description_en'] ?? null),
            'description_ar' => $this->sanitizer->sanitize($validated['description_ar'] ?? null),
            'starts_at' => $validated['starts_at'],
            'ends_at' => $validated['ends_at'] ?? null,
            'location_en' => $validated['location_en'] ?? null,
            'location_ar' => $validated['location_ar'] ?? null,
            'organizer_en' => $validated['organizer_en'] ?? null,
            'organizer_ar' => $validated['organizer_ar'] ?? null,
            'registration_url' => $validated['registration_url'] ?? null,
            'capacity' => $validated['capacity'] ?? null,
            'featured_image_id' => $validated['featured_image_id'] ?? null,
            'status' => $status,
            'is_featured' => $request->boolean('is_featured'),
            'author_id' => Auth::id(),
            'approved_by' => in_array($status, ['approved', 'published'], true) ? Auth::id() : null,
            'published_at' => $status === 'published' ? now() : null,
            'meta_title_en' => $validated['meta_title_en'] ?? null,
            'meta_title_ar' => $validated['meta_title_ar'] ?? null,
            'meta_description_en' => $validated['meta_description_en'] ?? null,
            'meta_description_ar' => $validated['meta_description_ar'] ?? null,
        ]);

        $this->revisions->record($event, 'Event created');
        $this->logger->log('event_created', $event, 'Created event '.$event->title_en, null, $event->only(['title_en', 'status']), $facultyId);

        return redirect()->route('admin.events.edit', $event)
            ->with('success', __('cms.messages.created', ['item' => __('cms.nav.events')]));
    }

    public function edit(Event $event): View
    {
        $this->assertBelongsToAccessibleTenant($event);

        return view('admin.events.form', [
            'event' => $event->load(['featuredImage', 'revisions.user']),
        ]);
    }

    public function update(Request $request, Event $event): RedirectResponse
    {
        $this->assertBelongsToAccessibleTenant($event);
        $validated = $this->validateEvent($request);
        $status = $this->enforceWorkflowPermission($validated['status']);
        $old = $event->only(['title_en', 'status', 'starts_at']);

        $event->update([
            'title_en' => $validated['title_en'],
            'title_ar' => $validated['title_ar'],
            'slug_en' => $this->uniqueSlug(Event::class, $event->faculty_id, 'slug_en', ($validated['slug_en'] ?? null) ?: $validated['title_en'], $event->id),
            'slug_ar' => $this->uniqueSlug(Event::class, $event->faculty_id, 'slug_ar', ($validated['slug_ar'] ?? null) ?: $event->slug_ar, $event->id),
            'summary_en' => $validated['summary_en'] ?? null,
            'summary_ar' => $validated['summary_ar'] ?? null,
            'description_en' => $this->sanitizer->sanitize($validated['description_en'] ?? null),
            'description_ar' => $this->sanitizer->sanitize($validated['description_ar'] ?? null),
            'starts_at' => $validated['starts_at'],
            'ends_at' => $validated['ends_at'] ?? null,
            'location_en' => $validated['location_en'] ?? null,
            'location_ar' => $validated['location_ar'] ?? null,
            'organizer_en' => $validated['organizer_en'] ?? null,
            'organizer_ar' => $validated['organizer_ar'] ?? null,
            'registration_url' => $validated['registration_url'] ?? null,
            'capacity' => $validated['capacity'] ?? null,
            'featured_image_id' => $validated['featured_image_id'] ?? null,
            'status' => $status,
            'is_featured' => $request->boolean('is_featured'),
            'approved_by' => in_array($status, ['approved', 'published'], true) ? ($event->approved_by ?? Auth::id()) : $event->approved_by,
            'published_at' => $status === 'published' ? ($event->published_at ?? now()) : $event->published_at,
            'meta_title_en' => $validated['meta_title_en'] ?? null,
            'meta_title_ar' => $validated['meta_title_ar'] ?? null,
            'meta_description_en' => $validated['meta_description_en'] ?? null,
            'meta_description_ar' => $validated['meta_description_ar'] ?? null,
        ]);

        $this->revisions->record($event, 'Event updated');
        $this->logger->log('event_updated', $event, 'Updated event '.$event->title_en, $old, $event->only(['title_en', 'status']), $event->faculty_id);

        return back()->with('success', __('cms.messages.updated', ['item' => __('cms.nav.events')]));
    }

    public function destroy(Event $event): RedirectResponse
    {
        $this->assertBelongsToAccessibleTenant($event);
        $event->delete();
        $this->logger->log('event_deleted', $event, 'Soft-deleted event '.$event->title_en, null, null, $event->faculty_id);

        return redirect()->route('admin.events.index')->with('success', __('cms.messages.deleted', ['item' => __('cms.nav.events')]));
    }

    /**
     * @return array<string, mixed>
     */
    private function validateEvent(Request $request): array
    {
        return $request->validate([
            'faculty_id' => ['nullable', 'integer', 'exists:faculties,id'],
            'title_en' => ['required', 'string', 'max:190'],
            'title_ar' => ['required', 'string', 'max:190'],
            'slug_en' => ['nullable', 'string', 'max:180'],
            'slug_ar' => ['nullable', 'string', 'max:180'],
            'summary_en' => ['nullable', 'string', 'max:1000'],
            'summary_ar' => ['nullable', 'string', 'max:1000'],
            'description_en' => ['nullable', 'string'],
            'description_ar' => ['nullable', 'string'],
            'starts_at' => ['required', 'date'],
            'ends_at' => ['nullable', 'date', 'after_or_equal:starts_at'],
            'location_en' => ['nullable', 'string', 'max:190'],
            'location_ar' => ['nullable', 'string', 'max:190'],
            'organizer_en' => ['nullable', 'string', 'max:190'],
            'organizer_ar' => ['nullable', 'string', 'max:190'],
            'registration_url' => ['nullable', 'url', 'max:255'],
            'capacity' => ['nullable', 'integer', 'min:1'],
            'featured_image_id' => ['nullable', 'integer', 'exists:media,id'],
            'status' => ['required', 'in:'.implode(',', config('cms.event_statuses', []))],
            'meta_title_en' => ['nullable', 'string', 'max:190'],
            'meta_title_ar' => ['nullable', 'string', 'max:190'],
            'meta_description_en' => ['nullable', 'string', 'max:500'],
            'meta_description_ar' => ['nullable', 'string', 'max:500'],
        ]);
    }

    private function enforceWorkflowPermission(string $requestedStatus): string
    {
        /** @var User $user */
        $user = Auth::user();
        if ($requestedStatus === 'published' && ! $user->hasPermission('events.publish')) {
            return 'pending_review';
        }
        if ($requestedStatus === 'approved' && ! $user->hasPermission('events.approve')) {
            return 'pending_review';
        }

        return $requestedStatus;
    }
}
