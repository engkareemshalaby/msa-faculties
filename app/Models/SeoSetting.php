<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SeoSetting extends Model
{
    /**
     * @var list<string>
     */
    protected $fillable = [
        'faculty_id',
        'default_meta_title_en',
        'default_meta_title_ar',
        'default_meta_description_en',
        'default_meta_description_ar',
        'default_og_image_id',
        'robots_txt',
        'sitemap_enabled',
        'hreflang_enabled',
        'schema_org',
        'social_profiles',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'sitemap_enabled' => 'boolean',
            'hreflang_enabled' => 'boolean',
            'schema_org' => 'array',
            'social_profiles' => 'array',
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
     * @return BelongsTo<Media, $this>
     */
    public function defaultOgImage(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'default_og_image_id');
    }
}
