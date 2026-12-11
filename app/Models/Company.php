<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class Company extends Model
{
    public const STATUS_PENDING = 'pending';
    public const STATUS_VERIFIED = 'verified';
    public const STATUS_REJECTED = 'rejected';

    public const STATUSES = [
        self::STATUS_PENDING => 'Menunggu verifikasi',
        self::STATUS_VERIFIED => 'Terverifikasi',
        self::STATUS_REJECTED => 'Ditolak',
    ];

    protected $attributes = [
        'is_verified' => false,
        'verification_status' => self::STATUS_PENDING,
    ];

    /** Jaga is_verified (dipakai fitur lain) tetap sinkron dengan verification_status. */
    protected static function booted(): void
    {
        static::saving(function (Company $company) {
            if ($company->isDirty('is_verified') && ! $company->isDirty('verification_status')) {
                if ($company->is_verified) {
                    $company->verification_status = self::STATUS_VERIFIED;
                } elseif ($company->verification_status === self::STATUS_VERIFIED) {
                    $company->verification_status = self::STATUS_PENDING;
                }
            }
        });
    }

    protected $fillable = [
        'user_id',
        'name',
        'industry',
        'location',
        'website',
        'description',
        'is_verified',
        'verified_at',
        'verification_status',
        'rejection_reason',
        'legal_registration_number',
        'legal_document_path',
    ];

    protected function casts(): array
    {
        return [
            'is_verified' => 'boolean',
            'verified_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function jobListings(): HasMany
    {
        return $this->hasMany(JobListing::class);
    }

    public function applications(): HasManyThrough
    {
        return $this->hasManyThrough(Application::class, JobListing::class);
    }

    public function scopePending(Builder $query): Builder
    {
        return $query->where('verification_status', self::STATUS_PENDING);
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->verification_status] ?? $this->verification_status;
    }

    public function approve(): void
    {
        $this->update([
            'is_verified' => true,
            'verification_status' => self::STATUS_VERIFIED,
            'verified_at' => now(),
            'rejection_reason' => null,
        ]);
    }

    public function reject(string $reason): void
    {
        $this->update([
            'is_verified' => false,
            'verification_status' => self::STATUS_REJECTED,
            'verified_at' => null,
            'rejection_reason' => $reason,
        ]);
    }

    public function scopeVerified(Builder $query): Builder
    {
        return $query->where('is_verified', true);
    }

    /** Lowongan boleh tampil ke publik: sudah diverifikasi dan akunnya tidak dinonaktifkan. */
    public function isPublic(): bool
    {
        return $this->is_verified && ! $this->user?->isSuspended();
    }

    public function initials(): string
    {
        return initials($this->name);
    }
}
