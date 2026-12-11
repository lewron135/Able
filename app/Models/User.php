<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public const ROLE_SEEKER = 'seeker';
    public const ROLE_EMPLOYER = 'employer';
    public const ROLE_ADMIN = 'admin';

    public const ROLES = [
        self::ROLE_SEEKER => 'Pelamar',
        self::ROLE_EMPLOYER => 'Perusahaan',
        self::ROLE_ADMIN => 'Admin',
    ];

    protected $attributes = [
        'role' => self::ROLE_SEEKER,
    ];

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'phone',
        'suspended_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'suspended_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // ---- Relasi ----

    public function seekerProfile(): HasOne
    {
        return $this->hasOne(SeekerProfile::class);
    }

    public function company(): HasOne
    {
        return $this->hasOne(Company::class);
    }

    public function experiences(): HasMany
    {
        return $this->hasMany(Experience::class)->orderByDesc('start_date');
    }

    public function educations(): HasMany
    {
        return $this->hasMany(Education::class)->orderByDesc('start_year');
    }

    /** Kebutuhan akomodasi pelamar. */
    public function accommodations(): BelongsToMany
    {
        return $this->belongsToMany(Accommodation::class);
    }

    /**
     * Kelengkapan profil pelamar.
     * Mengembalikan ['percent' => int, 'items' => [label => bool]].
     */
    public function profileCompletion(): array
    {
        $this->loadMissing(['seekerProfile', 'accommodations', 'experiences', 'educations']);
        $profile = $this->seekerProfile;

        $items = [
            'Nomor telepon' => filled($this->phone),
            'Headline / posisi yang dicari' => filled($profile?->headline),
            'Lokasi' => filled($profile?->location),
            'Ringkasan diri' => filled($profile?->about),
            'Keahlian' => filled($profile?->skills),
            'Pengalaman kerja' => $this->experiences->isNotEmpty(),
            'Riwayat pendidikan' => $this->educations->isNotEmpty(),
            'Kebutuhan akomodasi' => $this->accommodations->isNotEmpty(),
        ];

        return [
            'percent' => (int) round(count(array_filter($items)) / count($items) * 100),
            'items' => $items,
        ];
    }

    public function savedJobs(): BelongsToMany
    {
        return $this->belongsToMany(JobListing::class, 'saved_jobs')->withTimestamps();
    }

    public function applications(): HasMany
    {
        return $this->hasMany(Application::class);
    }

    // ---- Helper peran ----

    public function hasRole(string ...$roles): bool
    {
        return in_array($this->role, $roles, true);
    }

    public function isSeeker(): bool
    {
        return $this->role === self::ROLE_SEEKER;
    }

    public function isEmployer(): bool
    {
        return $this->role === self::ROLE_EMPLOYER;
    }

    public function isSuspended(): bool
    {
        return $this->suspended_at !== null;
    }

    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    public function roleLabel(): string
    {
        return self::ROLES[$this->role] ?? $this->role;
    }

    /** Nama route tujuan setelah login, sesuai peran. */
    public function homeRoute(): string
    {
        return match ($this->role) {
            self::ROLE_ADMIN => 'admin.dashboard',
            self::ROLE_EMPLOYER => 'employer.dashboard',
            default => 'seeker.dashboard',
        };
    }

    /** Inisial untuk avatar, mis. "Dimas Pratama" -> "DP". */
    public function initials(): string
    {
        return initials($this->name);
    }
}
