<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Crypt;

class AnalyticsSetting extends Model
{
    /**
     * @var list<string>
     */
    protected $fillable = [
        'faculty_id',
        'provider',
        'is_enabled',
        'consent_required',
        'public_config',
        'encrypted_credentials',
        'last_verified_at',
    ];

    /**
     * @var list<string>
     */
    protected $hidden = [
        'encrypted_credentials',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_enabled' => 'boolean',
            'consent_required' => 'boolean',
            'public_config' => 'array',
            'last_verified_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<Faculty, $this>
     */
    public function faculty(): BelongsTo
    {
        return $this->belongsTo(Faculty::class);
    }

    /**
     * @param  array<string, mixed>  $credentials
     */
    public function setCredentials(array $credentials): void
    {
        $filtered = array_filter($credentials, static fn ($v): bool => $v !== null && $v !== '');
        $this->encrypted_credentials = empty($filtered)
            ? null
            : Crypt::encryptString(json_encode($filtered, JSON_THROW_ON_ERROR));
    }

    /**
     * @return array<string, mixed>
     */
    public function decryptedCredentials(): array
    {
        if (empty($this->encrypted_credentials)) {
            return [];
        }

        try {
            $decoded = json_decode(Crypt::decryptString($this->encrypted_credentials), true, 512, JSON_THROW_ON_ERROR);

            return is_array($decoded) ? $decoded : [];
        } catch (\Throwable) {
            return [];
        }
    }

    public function hasCredentials(): bool
    {
        return ! empty($this->encrypted_credentials);
    }

    public function isConfigured(): bool
    {
        $public = array_filter($this->public_config ?? [], static fn ($v): bool => $v !== null && $v !== '');

        return $this->is_enabled && (! empty($public) || $this->hasCredentials());
    }
}
