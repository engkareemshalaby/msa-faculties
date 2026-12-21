<?php

namespace App\Models;

use App\Models\Concerns\BelongsToFaculty;
use App\Models\Concerns\HasBilingualAttributes;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class NewsCategory extends Model
{
    use BelongsToFaculty, HasBilingualAttributes;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'faculty_id',
        'name_en',
        'name_ar',
        'slug_en',
        'slug_ar',
        'sort_order',
    ];

    /**
     * @return HasMany<News, $this>
     */
    public function news(): HasMany
    {
        return $this->hasMany(News::class, 'category_id');
    }
}
