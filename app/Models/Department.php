<?php

namespace App\Models;

use App\Models\Concerns\BelongsToFaculty;
use App\Models\Concerns\HasBilingualAttributes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Department extends Model
{
    use BelongsToFaculty, HasBilingualAttributes, HasFactory, SoftDeletes;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'faculty_id',
        'code',
        'name_en',
        'name_ar',
        'slug_en',
        'slug_ar',
        'description_en',
        'description_ar',
        'head_name_en',
        'head_name_ar',
        'email',
        'phone',
        'featured_image_id',
        'status',
        'sort_order',
        'meta_title_en',
        'meta_title_ar',
        'meta_description_en',
        'meta_description_ar',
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
            'sort_order' => 'integer',
            'import_metadata' => 'array',
        ];
    }

    /**
     * @return HasMany<AcademicProgram, $this>
     */
    public function academicPrograms(): HasMany
    {
        return $this->hasMany(AcademicProgram::class);
    }

    /**
     * @return BelongsTo<Media, $this>
     */
    public function featuredImage(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'featured_image_id');
    }
}
