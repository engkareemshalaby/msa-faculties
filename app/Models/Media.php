<?php

namespace App\Models;

use App\Models\Concerns\HasBilingualAttributes;
use App\Services\TenantContext;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class Media extends Model
{
    use HasBilingualAttributes, HasFactory, SoftDeletes;

    protected $table = 'media';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'faculty_id',
        'folder_id',
        'uploaded_by',
        'disk',
        'path',
        'thumbnail_path',
        'webp_path',
        'original_name',
        'file_name',
        'mime_type',
        'extension',
        'file_type',
        'size',
        'width',
        'height',
        'title_en',
        'title_ar',
        'alt_en',
        'alt_ar',
        'caption_en',
        'caption_ar',
        'tags',
        'is_shared',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tags' => 'array',
            'is_shared' => 'boolean',
            'size' => 'integer',
            'width' => 'integer',
            'height' => 'integer',
        ];
    }

    /**
     * @return BelongsTo<Faculty, $this>
     */
    public function faculty(): BelongsTo
    {
        return $this->belongsTo(Faculty::class);
    }

    /**
     * @return BelongsTo<MediaFolder, $this>
     */
    public function folder(): BelongsTo
    {
        return $this->belongsTo(MediaFolder::class, 'folder_id');
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    /**
     * @return HasMany<MediaUsage, $this>
     */
    public function usages(): HasMany
    {
        return $this->hasMany(MediaUsage::class);
    }

    public function scopeAccessibleForCurrentTenant(Builder $query, ?User $user = null): Builder
    {
        $tenant = app(TenantContext::class);
        $actor = $user ?? Auth::user();

        if ($tenant->isResolved()) {
            return $query->where(function (Builder $q) use ($tenant): void {
                $q->where('faculty_id', $tenant->facultyId())
                    ->orWhere('is_shared', true);
            });
        }

        if ($actor instanceof User && $actor->hasGlobalAccess()) {
            return $query;
        }

        if ($actor instanceof User) {
            $ids = $tenant->accessibleFacultyIds($actor);

            return $query->where(function (Builder $q) use ($ids): void {
                $q->whereIn('faculty_id', $ids)->orWhere('is_shared', true);
            });
        }

        return $query->whereRaw('1 = 0');
    }

    public function url(): string
    {
        return str_starts_with($this->path, 'images/')
            ? asset($this->path)
            : Storage::disk($this->disk ?: 'public')->url($this->path);
    }

    public function thumbnailUrl(): ?string
    {
        if ($this->thumbnail_path) {
            return str_starts_with($this->thumbnail_path, 'images/')
                ? asset($this->thumbnail_path)
                : Storage::disk($this->disk ?: 'public')->url($this->thumbnail_path);
        }

        return $this->isImage() ? $this->url() : null;
    }

    public function webpUrl(): ?string
    {
        if (! $this->webp_path) {
            return null;
        }

        return str_starts_with($this->webp_path, 'images/')
            ? asset($this->webp_path)
            : Storage::disk($this->disk ?: 'public')->url($this->webp_path);
    }

    public function isImage(): bool
    {
        return $this->file_type === 'image';
    }

    public function humanSize(): string
    {
        $bytes = max(0, (int) $this->size);
        $units = ['B', 'KB', 'MB', 'GB'];
        $power = $bytes > 0 ? (int) floor(log($bytes, 1024)) : 0;
        $power = min($power, count($units) - 1);

        return number_format($bytes / (1024 ** $power), $power === 0 ? 0 : 1).' '.$units[$power];
    }

    public function referenceCount(): int
    {
        $direct = $this->usages()->count();
        $newsRefs = News::withTrashed()->where('featured_image_id', $this->id)->orWhere('og_image_id', $this->id)->count();
        $eventRefs = Event::withTrashed()->where('featured_image_id', $this->id)->count();
        $pageRefs = Page::withTrashed()->where('og_image_id', $this->id)->count();
        $deptRefs = Department::withTrashed()->where('featured_image_id', $this->id)->count();
        $progRefs = AcademicProgram::withTrashed()->where('featured_image_id', $this->id)->count();

        return $direct + $newsRefs + $eventRefs + $pageRefs + $deptRefs + $progRefs;
    }
}
