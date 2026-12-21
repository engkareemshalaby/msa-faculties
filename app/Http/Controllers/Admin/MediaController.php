<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Media;
use App\Models\MediaFolder;
use App\Models\User;
use App\Services\ActivityLogger;
use App\Services\MediaService;
use App\Services\TenantContext;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\View\View;

class MediaController extends Controller
{
    public function __construct(
        private readonly MediaService $mediaService,
        private readonly TenantContext $tenantContext,
        private readonly ActivityLogger $logger
    ) {}

    public function index(Request $request): View
    {
        $query = Media::query()->accessibleForCurrentTenant()->with(['faculty', 'folder', 'uploader']);

        if ($request->filled('search')) {
            $like = '%'.trim((string) $request->query('search')).'%';
            $query->where(fn ($q) => $q->where('original_name', 'like', $like)
                ->orWhere('title_en', 'like', $like)
                ->orWhere('title_ar', 'like', $like)
                ->orWhere('alt_en', 'like', $like));
        }

        if ($request->filled('type')) {
            $query->where('file_type', $request->query('type'));
        }

        if ($request->filled('folder_id')) {
            $query->where('folder_id', (int) $request->query('folder_id'));
        }

        if ($request->query('scope') === 'shared') {
            $query->where('is_shared', true);
        }

        $media = $query->latest()->paginate(24)->withQueryString();
        $folders = MediaFolder::query()
            ->when($this->tenantContext->isResolved(), fn ($q) => $q->where('faculty_id', $this->tenantContext->facultyId())->orWhereNull('faculty_id'))
            ->orderBy('name_en')
            ->get();

        return view('admin.media.index', [
            'mediaItems' => $media,
            'folders' => $folders,
            'maxUploadKb' => $this->mediaService->maxUploadKb(),
            'viewMode' => $request->query('view') === 'list' ? 'list' : 'grid',
        ]);
    }

    public function bulk(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['integer'],
            'action' => ['required', 'in:delete'],
        ]);

        $items = Media::query()->accessibleForCurrentTenant()->whereIn('id', $validated['ids'])->get();
        $deleted = 0;

        foreach ($items as $item) {
            try {
                $this->assertCanModifyMedia($item);
                if ($item->referenceCount() === 0) {
                    $item->delete();
                    $deleted++;
                }
            } catch (\Throwable) {
                continue;
            }
        }

        $this->logger->log('media_bulk_delete', null, 'Bulk deleted '.$deleted.' media asset(s)');

        return back()->with('success', __('cms.messages.bulk_completed', ['count' => $deleted]));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'files' => ['required', 'array', 'min:1'],
            'files.*' => ['required', 'file', 'max:'.$this->mediaService->maxUploadKb()],
            'folder_id' => ['nullable', 'integer', 'exists:media_folders,id'],
            'is_shared' => ['nullable', 'boolean'],
            'tags' => ['nullable', 'string', 'max:255'],
        ]);

        /** @var User $user */
        $user = Auth::user();
        $facultyId = $this->tenantContext->facultyId();
        $isShared = $request->boolean('is_shared') && $user->hasGlobalAccess();

        if ($facultyId === null && ! $isShared) {
            if ($request->filled('faculty_id') && $user->canAccessFaculty((int) $request->input('faculty_id'))) {
                $facultyId = (int) $request->input('faculty_id');
            } elseif ($user->hasGlobalAccess()) {
                $isShared = true;
            } else {
                abort(422, __('cms.errors.select_faculty_first'));
            }
        }

        $tags = array_values(array_filter(array_map('trim', explode(',', (string) $request->input('tags', '')))));
        $uploaded = 0;

        foreach ((array) $request->file('files', []) as $file) {
            $media = $this->mediaService->upload(
                $file,
                $user,
                $isShared ? null : $facultyId,
                $request->filled('folder_id') ? (int) $request->input('folder_id') : null,
                $isShared,
                ['tags' => $tags]
            );
            $this->logger->log('media_uploaded', $media, 'Uploaded media file '.$media->original_name, null, ['mime' => $media->mime_type, 'size' => $media->size], $media->faculty_id);
            $uploaded++;
        }

        return back()->with('success', __('cms.messages.media_uploaded', ['count' => $uploaded]));
    }

    public function update(Request $request, Media $medium): RedirectResponse
    {
        $this->assertCanModifyMedia($medium);

        $validated = $request->validate([
            'title_en' => ['nullable', 'string', 'max:190'],
            'title_ar' => ['nullable', 'string', 'max:190'],
            'alt_en' => ['nullable', 'string', 'max:255'],
            'alt_ar' => ['nullable', 'string', 'max:255'],
            'caption_en' => ['nullable', 'string', 'max:500'],
            'caption_ar' => ['nullable', 'string', 'max:500'],
            'folder_id' => ['nullable', 'integer', 'exists:media_folders,id'],
            'tags' => ['nullable', 'string', 'max:255'],
        ]);

        $validated['tags'] = array_values(array_filter(array_map('trim', explode(',', (string) ($validated['tags'] ?? '')))));
        $medium->update($validated);

        $this->logger->log('media_updated', $medium, 'Updated media metadata for '.$medium->original_name, null, $validated, $medium->faculty_id);

        return back()->with('success', __('cms.messages.updated', ['item' => __('cms.nav.media')]));
    }

    public function destroy(Request $request, Media $medium): RedirectResponse
    {
        $this->assertCanModifyMedia($medium);

        $refs = $medium->referenceCount();
        if ($refs > 0 && ! $request->boolean('force')) {
            return back()->with('warning', __('cms.messages.media_in_use_warning', ['count' => $refs]));
        }

        $medium->delete();
        $this->logger->log('media_deleted', $medium, 'Soft-deleted media '.$medium->original_name, null, ['references' => $refs], $medium->faculty_id);

        return back()->with('success', __('cms.messages.deleted', ['item' => __('cms.nav.media')]));
    }

    public function storeFolder(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name_en' => ['required', 'string', 'max:120'],
            'name_ar' => ['required', 'string', 'max:120'],
        ]);

        MediaFolder::query()->create([
            'faculty_id' => $this->tenantContext->facultyId(),
            'name_en' => $validated['name_en'],
            'name_ar' => $validated['name_ar'],
            'slug' => Str::slug($validated['name_en']),
        ]);

        return back()->with('success', __('cms.messages.created', ['item' => __('cms.fields.folder')]));
    }

    public function picker(Request $request): JsonResponse
    {
        $query = Media::query()->accessibleForCurrentTenant();

        if ($request->filled('type')) {
            $query->where('file_type', $request->query('type'));
        }
        if ($request->filled('search')) {
            $like = '%'.trim((string) $request->query('search')).'%';
            $query->where(fn ($q) => $q->where('original_name', 'like', $like)
                ->orWhere('title_en', 'like', $like)
                ->orWhere('title_ar', 'like', $like));
        }

        $items = $query->latest()->limit(40)->get()->map(fn (Media $m): array => [
            'id' => $m->id,
            'name' => $m->original_name,
            'title' => $m->translated('title') ?: $m->original_name,
            'alt' => $m->translated('alt') ?: $m->original_name,
            'url' => $m->url(),
            'thumb_url' => $m->thumbnailUrl(),
            'webp_url' => $m->webpUrl(),
            'is_image' => $m->isImage(),
            'file_type' => $m->file_type,
            'size_human' => $m->humanSize(),
        ]);

        return response()->json(['data' => $items]);
    }

    private function assertCanModifyMedia(Media $media): void
    {
        /** @var User $user */
        $user = Auth::user();
        if ($media->faculty_id === null) {
            if (! $user->hasGlobalAccess()) {
                abort(403, __('cms.errors.forbidden'));
            }

            return;
        }

        if (! $user->canAccessFaculty((int) $media->faculty_id)) {
            abort(403, __('cms.errors.unauthorized_faculty'));
        }

        if ($this->tenantContext->isResolved() && $this->tenantContext->facultyId() !== (int) $media->faculty_id) {
            abort(403, __('cms.errors.unauthorized_faculty'));
        }
    }
}
