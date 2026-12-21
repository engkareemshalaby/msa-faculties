<?php

namespace Database\Factories;

use App\Models\Faculty;
use App\Models\Page;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Page>
 */
class PageFactory extends Factory
{
    protected $model = Page::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = fake()->unique()->sentence(3);

        return [
            'faculty_id' => Faculty::factory(),
            'title_en' => $title,
            'title_ar' => 'صفحة '.$title,
            'slug_en' => Str::slug($title),
            'slug_ar' => Str::slug($title).'-ar',
            'excerpt_en' => fake()->sentence(),
            'excerpt_ar' => 'ملخص الصفحة التجريبي.',
            'template' => 'default',
            'status' => 'published',
            'published_at' => now(),
        ];
    }
}
