<?php

namespace Database\Factories;

use App\Models\Faculty;
use App\Models\News;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<News>
 */
class NewsFactory extends Factory
{
    protected $model = News::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = fake()->unique()->sentence(5);

        return [
            'faculty_id' => Faculty::factory(),
            'title_en' => $title,
            'title_ar' => 'خبر أكاديمي: '.$title,
            'slug_en' => Str::slug($title),
            'slug_ar' => Str::slug($title).'-ar',
            'excerpt_en' => fake()->sentence(12),
            'excerpt_ar' => 'ملخص الخبر الأكاديمي التجريبي.',
            'content_en' => '<p>'.fake()->paragraphs(2, true).'</p>',
            'content_ar' => '<p>محتوى الخبر التجريبي لجامعة MSA.</p>',
            'status' => 'published',
            'published_at' => now(),
        ];
    }
}
