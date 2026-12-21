<?php

namespace App\Models;

use App\Models\Concerns\BelongsToFaculty;
use App\Models\Concerns\HasBilingualAttributes;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class NewsTag extends Model
{
    use BelongsToFaculty, HasBilingualAttributes;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'faculty_id',
        'name_en',
        'name_ar',
        'slug',
    ];

    /**
     * @return BelongsToMany<News, $this>
     */
    public function news(): BelongsToMany
    {
        return $this->belongsToMany(News::class, 'news_news_tag');
    }
}
