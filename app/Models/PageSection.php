<?php

namespace App\Models;

use App\Models\Concerns\BelongsToFaculty;
use App\Models\Concerns\HasBilingualAttributes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PageSection extends Model
{
    use BelongsToFaculty, HasBilingualAttributes, HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'page_id',
        'faculty_id',
        'type',
        'title_en',
        'title_ar',
        'content_en',
        'content_ar',
        'settings',
        'sort_order',
        'is_enabled',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'content_en' => 'array',
            'content_ar' => 'array',
            'settings' => 'array',
            'sort_order' => 'integer',
            'is_enabled' => 'boolean',
        ];
    }

    /**
     * @return BelongsTo<Page, $this>
     */
    public function page(): BelongsTo
    {
        return $this->belongsTo(Page::class);
    }
}
