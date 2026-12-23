<?php

namespace App\Models;

use App\Models\Concerns\BelongsToFaculty;
use App\Models\Concerns\HasBilingualAttributes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Research extends Model
{
    use BelongsToFaculty, HasBilingualAttributes, HasFactory, SoftDeletes;

    protected $table = 'research';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'faculty_id',
        'department_id',
        'title_en',
        'title_ar',
        'slug_en',
        'slug_ar',
        'abstract_en',
        'abstract_ar',
        'content_en',
        'content_ar',
        'authors_en',
        'authors_ar',
        'journal_en',
        'journal_ar',
        'doi',
        'publication_year',
        'research_url',
        'featured_image_id',
        'document_id',
        'status',
        'is_featured',
        'author_id',
        'source_url',
        'review_status',
        'source_hash',
        'import_metadata',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'publication_year' => 'integer',
            'is_featured' => 'boolean',
            'import_metadata' => 'array',
        ];
    }

    /**
     * @return BelongsTo<Department, $this>
     */
    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    /**
     * @return BelongsTo<Media, $this>
     */
    public function featuredImage(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'featured_image_id');
    }

    /**
     * @return BelongsTo<Media, $this>
     */
    public function document(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'document_id');
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }
}
