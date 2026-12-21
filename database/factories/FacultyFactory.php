<?php

namespace Database\Factories;

use App\Models\Faculty;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Faculty>
 */
class FacultyFactory extends Factory
{
    protected $model = Faculty::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = 'Faculty of '.fake()->unique()->words(2, true);
        $slug = Str::slug($name);

        return [
            'code' => strtoupper(Str::random(4)),
            'slug' => $slug,
            'name_en' => $name,
            'name_ar' => 'كلية '.fake()->word(),
            'short_name_en' => Str::limit($name, 24, ''),
            'short_name_ar' => 'كلية',
            'description_en' => fake()->paragraph(),
            'description_ar' => 'وصف تعريفي تجريبي للكلية بجامعة أكتوبر للعلوم الحديثة والآداب.',
            'primary_color' => '#0B1F3A',
            'secondary_color' => '#C8A45D',
            'email' => $slug.'@msa.edu.eg',
            'phone' => '+20 2 3837 1517',
            'is_active' => true,
            'maintenance_mode' => false,
        ];
    }
}
