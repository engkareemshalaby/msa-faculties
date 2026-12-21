<?php

namespace Database\Factories;

use App\Models\Event;
use App\Models\Faculty;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Event>
 */
class EventFactory extends Factory
{
    protected $model = Event::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = fake()->unique()->sentence(4);
        $start = now()->addDays(fake()->numberBetween(3, 45));

        return [
            'faculty_id' => Faculty::factory(),
            'title_en' => $title,
            'title_ar' => 'فعالية: '.$title,
            'slug_en' => Str::slug($title),
            'slug_ar' => Str::slug($title).'-ar',
            'summary_en' => fake()->sentence(),
            'summary_ar' => 'ملخص الفعالية التجريبية.',
            'description_en' => '<p>'.fake()->paragraph().'</p>',
            'description_ar' => '<p>تفاصيل الفعالية الأكاديمية.</p>',
            'starts_at' => $start,
            'ends_at' => (clone $start)->addHours(3),
            'location_en' => 'MSA Campus — Main Auditorium',
            'location_ar' => 'حرم جامعة MSA — القاعة الرئيسية',
            'organizer_en' => 'Faculty Dean Office',
            'organizer_ar' => 'مكتب عميد الكلية',
            'status' => 'published',
            'published_at' => now(),
        ];
    }
}
