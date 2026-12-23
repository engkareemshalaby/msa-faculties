<?php

namespace App\Models;

use App\Models\Concerns\BelongsToFaculty;
use App\Models\Concerns\HasBilingualAttributes;
use Illuminate\Database\Eloquent\Model;

class MigrationSourceRecord extends Model
{
    use BelongsToFaculty, HasBilingualAttributes;

    public const TYPE_FIELD_OF_STUDY = 'field_of_study';

    public const TYPE_STUDENT_ACTIVITY = 'student_activity';

    public const TYPE_DOCUMENT_LINK = 'document_link';

    public const TYPE_MEDIA_LINK = 'media_link';

    public const TYPE_SOURCE_PAGE = 'source_page';

    public const TYPE_LEGACY_REDIRECT = 'legacy_redirect_candidate';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'faculty_id',
        'record_type',
        'source_url',
        'legacy_path',
        'title_en',
        'title_ar',
        'summary_en',
        'summary_ar',
        'status',
        'review_status',
        'source_hash',
        'metadata',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'metadata' => 'array',
        ];
    }
}
