<?php

namespace App\Models;

use App\Models\Concerns\HasBilingualAttributes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class Faculty extends Model
{
    use HasBilingualAttributes, HasFactory, SoftDeletes;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'code',
        'slug',
        'name_en',
        'name_ar',
        'short_name_en',
        'short_name_ar',
        'description_en',
        'description_ar',
        'logo_path',
        'favicon_path',
        'primary_color',
        'secondary_color',
        'email',
        'phone',
        'address_en',
        'address_ar',
        'social_links',
        'homepage_layout',
        'seo_defaults',
        'is_active',
        'maintenance_mode',
        'maintenance_message_en',
        'maintenance_message_ar',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'social_links' => 'array',
            'homepage_layout' => 'array',
            'seo_defaults' => 'array',
            'is_active' => 'boolean',
            'maintenance_mode' => 'boolean',
        ];
    }

    /**
     * @return HasMany<Domain, $this>
     */
    public function domains(): HasMany
    {
        return $this->hasMany(Domain::class);
    }

    /**
     * @return HasOne<Domain, $this>
     */
    public function primaryDomain(): HasOne
    {
        return $this->hasOne(Domain::class)->where('is_primary', true);
    }

    /**
     * @return HasMany<FacultySetting, $this>
     */
    public function settings(): HasMany
    {
        return $this->hasMany(FacultySetting::class);
    }

    /**
     * @return BelongsToMany<User, $this>
     */
    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'faculty_user')
            ->withPivot(['role_id', 'is_primary'])
            ->withTimestamps();
    }

    /**
     * @return HasMany<Page, $this>
     */
    public function pages(): HasMany
    {
        return $this->hasMany(Page::class);
    }

    /**
     * @return HasMany<Menu, $this>
     */
    public function menus(): HasMany
    {
        return $this->hasMany(Menu::class);
    }

    /**
     * @return HasMany<Department, $this>
     */
    public function departments(): HasMany
    {
        return $this->hasMany(Department::class);
    }

    /**
     * @return HasMany<AcademicProgram, $this>
     */
    public function academicPrograms(): HasMany
    {
        return $this->hasMany(AcademicProgram::class);
    }

    /**
     * @return HasMany<News, $this>
     */
    public function news(): HasMany
    {
        return $this->hasMany(News::class);
    }

    /**
     * @return HasMany<Event, $this>
     */
    public function events(): HasMany
    {
        return $this->hasMany(Event::class);
    }

    /**
     * @return HasMany<Media, $this>
     */
    public function media(): HasMany
    {
        return $this->hasMany(Media::class);
    }

    /**
     * @return HasMany<Research, $this>
     */
    public function research(): HasMany
    {
        return $this->hasMany(Research::class);
    }

    /**
     * @return HasMany<Facility, $this>
     */
    public function facilities(): HasMany
    {
        return $this->hasMany(Facility::class);
    }

    /**
     * @return HasMany<Accreditation, $this>
     */
    public function accreditations(): HasMany
    {
        return $this->hasMany(Accreditation::class);
    }

    /**
     * @return HasMany<Faq, $this>
     */
    public function faqs(): HasMany
    {
        return $this->hasMany(Faq::class);
    }

    /**
     * @return HasOne<SeoSetting, $this>
     */
    public function seoSetting(): HasOne
    {
        return $this->hasOne(SeoSetting::class);
    }

    /**
     * @return HasMany<AnalyticsSetting, $this>
     */
    public function analyticsSettings(): HasMany
    {
        return $this->hasMany(AnalyticsSetting::class);
    }

    /**
     * @return HasMany<MigrationSourceRecord, $this>
     */
    public function migrationSourceRecords(): HasMany
    {
        return $this->hasMany(MigrationSourceRecord::class);
    }

    public function logoUrl(): ?string
    {
        if (! $this->logo_path) {
            return null;
        }

        return str_starts_with($this->logo_path, 'images/')
            ? asset($this->logo_path)
            : Storage::disk('public')->url($this->logo_path);
    }

    public function faviconUrl(): ?string
    {
        if (! $this->favicon_path) {
            return null;
        }

        return str_starts_with($this->favicon_path, 'images/')
            ? asset($this->favicon_path)
            : Storage::disk('public')->url($this->favicon_path);
    }

    public function localDevUrl(): string
    {
        $prefix = trim((string) config('tenancy.local_dev_prefix', 'faculty'), '/');

        return url('/'.$prefix.'/'.$this->slug);
    }

    public function publicUrl(string $path = ''): string
    {
        $base = rtrim($this->localDevUrl(), '/');
        $suffix = ltrim($path, '/');

        return $suffix === '' ? $base : $base.'/'.$suffix;
    }

    public function heroImageUrl(): ?string
    {
        $configured = $this->homepage_layout['hero_image'] ?? null;
        if (is_string($configured) && $configured !== '') {
            return str_starts_with($configured, 'images/')
                ? asset($configured)
                : Storage::disk('public')->url($configured);
        }

        foreach (['webp', 'jpg', 'png'] as $ext) {
            $rel = 'images/faculties/'.$this->slug.'.'.$ext;
            if (is_file(public_path($rel))) {
                return asset($rel);
            }
        }

        return null;
    }
}
