<?php

namespace App\Models;

use App\Models\Concerns\BelongsToFaculty;
use App\Models\Concerns\HasBilingualAttributes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Accreditation extends Model
{
    use BelongsToFaculty, HasBilingualAttributes, HasFactory, SoftDeletes;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'faculty_id',
        'title_en',
        'title_ar',
        'body_en',
        'body_ar',
        'certificate_number',
        'granted_at',
        'expires_at',
        'summary_en',
        'summary_ar',
        'logo_id',
        'document_id',
        'status',
        'sort_order',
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
            'granted_at' => 'date',
            'expires_at' => 'date',
            'sort_order' => 'integer',
            'import_metadata' => 'array',
        ];
    }

    /**
     * @return BelongsTo<Media, $this>
     */
    public function logo(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'logo_id');
    }

    /**
     * @return BelongsTo<Media, $this>
     */
    public function document(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'document_id');
    }
}
