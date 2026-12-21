<?php

namespace App\Services;

use App\Models\Media;
use App\Models\SystemSetting;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class MediaService
{
    public function maxUploadKb(): int
    {
        $setting = SystemSetting::query()->where('group', 'media')->where('key', 'max_upload_kb')->first();

        return $setting ? max(512, (int) $setting->value) : (int) config('cms.media.max_upload_kb', 15360);
    }

    public function upload(
        UploadedFile $file,
        User $uploader,
        ?int $facultyId,
        ?int $folderId = null,
        bool $isShared = false,
        ?array $meta = []
    ): Media {
        $ext = strtolower($file->getClientOriginalExtension());
        $blocked = (array) config('cms.media.blocked_extensions', []);
        $allowedExt = (array) config('cms.media.allowed_extensions', []);

        if ($ext === '' || in_array($ext, $blocked, true) || ! in_array($ext, $allowedExt, true)) {
            throw ValidationException::withMessages(['files' => __('cms.errors.unsafe_file_type')]);
        }

        $mime = (string) $file->getMimeType();
        $fileType = $this->resolveFileType($mime);
        if ($fileType === null) {
            throw ValidationException::withMessages(['files' => __('cms.errors.unsafe_file_type')]);
        }

        $maxBytes = $this->maxUploadKb() * 1024;
        if ($file->getSize() > $maxBytes) {
            throw ValidationException::withMessages([
                'files' => 'File exceeds the maximum configured limit of '.$this->maxUploadKb().' KB.',
            ]);
        }

        $disk = (string) config('cms.media.disk', 'public');
        $prefix = $facultyId ? 'media/faculty-'.$facultyId : 'media/shared';
        $dateDir = now()->format('Y/m');
        $safeBase = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) ?: 'file';
        $storedName = $safeBase.'-'.Str::lower(Str::random(8)).'.'.$ext;
        $path = $file->storeAs($prefix.'/'.$dateDir, $storedName, $disk);

        $width = null;
        $height = null;
        $thumbnailPath = null;
        $webpPath = null;

        if ($fileType === 'image') {
            $fullPath = Storage::disk($disk)->path($path);
            $imageInfo = @getimagesize($fullPath);
            if ($imageInfo !== false) {
                $width = (int) $imageInfo[0];
                $height = (int) $imageInfo[1];
                [$thumbnailPath, $webpPath] = $this->generateVariants($fullPath, $disk, $prefix.'/'.$dateDir, $safeBase, $mime);
            }
        }

        $originalName = $file->getClientOriginalName();
        $titleFallback = pathinfo($originalName, PATHINFO_FILENAME);

        return Media::query()->create([
            'faculty_id' => $facultyId,
            'folder_id' => $folderId,
            'uploaded_by' => $uploader->id,
            'disk' => $disk,
            'path' => $path,
            'thumbnail_path' => $thumbnailPath,
            'webp_path' => $webpPath,
            'original_name' => $originalName,
            'file_name' => $storedName,
            'mime_type' => $mime,
            'extension' => $ext,
            'file_type' => $fileType,
            'size' => (int) $file->getSize(),
            'width' => $width,
            'height' => $height,
            'title_en' => $meta['title_en'] ?? $titleFallback,
            'title_ar' => $meta['title_ar'] ?? $titleFallback,
            'alt_en' => $meta['alt_en'] ?? $titleFallback,
            'alt_ar' => $meta['alt_ar'] ?? $titleFallback,
            'caption_en' => $meta['caption_en'] ?? null,
            'caption_ar' => $meta['caption_ar'] ?? null,
            'tags' => $meta['tags'] ?? [],
            'is_shared' => $isShared || $facultyId === null,
        ]);
    }

    private function resolveFileType(string $mime): ?string
    {
        foreach ((array) config('cms.media.allowed_mimes', []) as $type => $mimes) {
            if (in_array($mime, (array) $mimes, true)) {
                return (string) $type;
            }
        }

        return null;
    }

    /**
     * @return array{0: ?string, 1: ?string}
     */
    private function generateVariants(string $sourcePath, string $disk, string $dir, string $baseName, string $mime): array
    {
        if (! extension_loaded('gd')) {
            return [null, null];
        }

        $source = match ($mime) {
            'image/jpeg' => @imagecreatefromjpeg($sourcePath),
            'image/png' => @imagecreatefrompng($sourcePath),
            'image/gif' => @imagecreatefromgif($sourcePath),
            'image/webp' => function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($sourcePath) : false,
            default => false,
        };

        if (! $source) {
            return [null, null];
        }

        $origW = imagesx($source);
        $origH = imagesy($source);
        $thumbMaxW = (int) config('cms.media.thumbnail.width', 480);
        $thumbMaxH = (int) config('cms.media.thumbnail.height', 320);
        $quality = (int) config('cms.media.thumbnail.quality', 82);

        $thumbnailPath = null;
        $webpPath = null;
        $unique = Str::lower(Str::random(6));

        $ratio = min($thumbMaxW / max(1, $origW), $thumbMaxH / max(1, $origH), 1);
        $targetW = max(1, (int) round($origW * $ratio));
        $targetH = max(1, (int) round($origH * $ratio));

        $thumb = imagecreatetruecolor($targetW, $targetH);
        if ($thumb !== false) {
            imagealphablending($thumb, false);
            imagesavealpha($thumb, true);
            imagecopyresampled($thumb, $source, 0, 0, 0, 0, $targetW, $targetH, $origW, $origH);

            $relThumb = $dir.'/thumb-'.$baseName.'-'.$unique.'.jpg';
            $absThumb = Storage::disk($disk)->path($relThumb);
            if (! is_dir(dirname($absThumb))) {
                mkdir(dirname($absThumb), 0755, true);
            }
            if (@imagejpeg($thumb, $absThumb, $quality)) {
                $thumbnailPath = $relThumb;
            }
            imagedestroy($thumb);
        }

        $generateWebp = SystemSetting::query()->where('group', 'media')->where('key', 'generate_webp')->value('value');
        $shouldWebp = $generateWebp === null ? true : filter_var($generateWebp, FILTER_VALIDATE_BOOLEAN);

        if ($shouldWebp && function_exists('imagewebp') && $mime !== 'image/webp') {
            $relWebp = $dir.'/'.$baseName.'-'.$unique.'.webp';
            $absWebp = Storage::disk($disk)->path($relWebp);
            if (! is_dir(dirname($absWebp))) {
                mkdir(dirname($absWebp), 0755, true);
            }
            if (@imagewebp($source, $absWebp, $quality)) {
                $webpPath = $relWebp;
            }
        }

        imagedestroy($source);

        return [$thumbnailPath, $webpPath];
    }
}
