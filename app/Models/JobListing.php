<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class JobListing extends Model
{
    public const WORK_TYPES = [
        'remote' => 'Remote',
        'hybrid' => 'Hybrid',
        'onsite' => 'On-site',
    ];

    public const EMPLOYMENT_TYPES = [
        'full_time' => 'Penuh waktu',
        'part_time' => 'Paruh waktu',
        'contract' => 'Kontrak',
        'internship' => 'Magang',
    ];

    public const STATUSES = [
        'open' => 'Dibuka',
        'closed' => 'Ditutup',
    ];

    /** Warna pastel kartu lowongan (class CSS .job-card--{warna}). */
    public const PASTELS = ['peach', 'mint', 'lavender', 'blue', 'pink', 'gray'];

    protected $attributes = [
        'status' => 'open',
    ];

    protected $fillable = [
        'company_id',
        'category_id',
        'title',
        'description',
        'requirements',
        'location',
        'work_type',
        'employment_type',
        'salary_min',
        'salary_max',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'salary_min' => 'integer',
            'salary_max' => 'integer',
        ];
    }

    // ---- Relasi ----

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function accommodations(): BelongsToMany
    {
        return $this->belongsToMany(Accommodation::class);
    }

    public function applications(): HasMany
    {
        return $this->hasMany(Application::class);
    }

    // ---- Scope ----

    public function scopeOpen(Builder $query): Builder
    {
        return $query->where('status', 'open');
    }

    /** Lowongan perusahaan terverifikasi yang akunnya aktif (dipakai di semua halaman publik). */
    public function scopeFromPublicCompany(Builder $query): Builder
    {
        return $query->whereHas('company', fn (Builder $q) => $q
            ->where('is_verified', true)
            ->whereHas('user', fn (Builder $u) => $u->whereNull('suspended_at')));
    }

    // ---- Helper ----

    /** Lowongan yang tidak publik hanya boleh dilihat pemilik, admin, dan yang sudah melamar. */
    public function canBeViewedBy(?User $user): bool
    {
        if ($this->company->isPublic()) {
            return true;
        }

        return $user !== null && (
            $user->isAdmin()
            || $this->company->user_id === $user->id
            || $this->applications()->where('user_id', $user->id)->exists()
        );
    }

    public function isOpen(): bool
    {
        return $this->status === 'open';
    }

    public function workTypeLabel(): string
    {
        return self::WORK_TYPES[$this->work_type] ?? $this->work_type;
    }

    public function employmentTypeLabel(): string
    {
        return self::EMPLOYMENT_TYPES[$this->employment_type] ?? $this->employment_type;
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }

    /** Contoh: "Rp 9–12 jt / bln", "Rp 4 jt+ / bln", atau "Gaji dirahasiakan". */
    public function salaryLabel(): string
    {
        $fmt = function (int $n): string {
            if ($n >= 1_000_000) {
                $jt = $n / 1_000_000;

                return rtrim(rtrim(number_format($jt, 1, ',', '.'), '0'), ',');
            }

            return number_format($n, 0, ',', '.');
        };
        $unit = fn (int $n) => $n >= 1_000_000 ? ' jt' : '';

        if ($this->salary_min && $this->salary_max) {
            return 'Rp '.$fmt($this->salary_min).'–'.$fmt($this->salary_max).$unit($this->salary_max).' / bln';
        }
        if ($this->salary_min) {
            return 'Rp '.$fmt($this->salary_min).$unit($this->salary_min).'+ / bln';
        }
        if ($this->salary_max) {
            return 'Hingga Rp '.$fmt($this->salary_max).$unit($this->salary_max).' / bln';
        }

        return 'Gaji dirahasiakan';
    }

    /** Warna pastel yang konsisten per perusahaan. */
    public function pastel(): string
    {
        return self::PASTELS[($this->company_id ?? 0) % count(self::PASTELS)];
    }
}
