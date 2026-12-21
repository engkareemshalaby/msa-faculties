<?php

namespace App\Models\Concerns;

trait HasBilingualAttributes
{
    public function translated(string $field, ?string $locale = null): ?string
    {
        $loc = $locale ?? app()->getLocale();
        $primary = $field.'_'.($loc === 'ar' ? 'ar' : 'en');
        $fallback = $field.'_'.($loc === 'ar' ? 'en' : 'ar');

        $value = $this->getAttribute($primary);
        if (is_string($value) && trim($value) !== '') {
            return $value;
        }

        $fallbackValue = $this->getAttribute($fallback);

        return is_string($fallbackValue) ? $fallbackValue : null;
    }
}
