<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SeekerProfile extends Model
{
    public const VISIBILITY = [
        'applied' => 'Hanya perekrut yang saya lamar',
        'verified' => 'Semua perekrut terverifikasi',
        'hidden' => 'Disembunyikan',
    ];

    protected $attributes = [
        'disability_visibility' => 'applied',
    ];

    protected $fillable = [
        'user_id',
        'headline',
        'location',
        'about',
        'disability_type',
        'disability_visibility',
        'skills',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** Keahlian sebagai array, dari teks "a, b, c". */
    public function skillList(): array
    {
        return array_values(array_filter(array_map('trim', explode(',', (string) $this->skills))));
    }

    public function visibilityLabel(): string
    {
        return self::VISIBILITY[$this->disability_visibility] ?? $this->disability_visibility;
    }

    public function isDisabilityHidden(): bool
    {
        return $this->disability_visibility === 'hidden';
    }
}
