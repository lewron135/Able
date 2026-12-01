<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Application extends Model
{
    public const STATUSES = [
        'applied' => 'Applied',
        'in_review' => 'In Review',
        'interview' => 'Interview',
        'accepted' => 'Accepted',
        'rejected' => 'Rejected',
    ];

    /** Status yang masih boleh ditarik oleh pelamar. */
    public const WITHDRAWABLE = ['applied', 'in_review'];

    public const INTERVIEW_PREFERENCES = [
        'video_jbi' => 'Video call + juru bahasa isyarat',
        'text_chat' => 'Chat teks',
        'in_person' => 'Tatap muka',
    ];

    /** Nilai default (sama dengan default kolom di migrasi). */
    protected $attributes = [
        'status' => 'applied',
        'interview_preference' => 'video_jbi',
        'share_accommodation' => false,
    ];

    protected $fillable = [
        'job_listing_id',
        'user_id',
        'cv_path',
        'cv_original_name',
        'cover_letter',
        'interview_preference',
        'accommodation_note',
        'share_accommodation',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'share_accommodation' => 'boolean',
        ];
    }

    public function jobListing(): BelongsTo
    {
        return $this->belongsTo(JobListing::class);
    }

    /** Pelamar. */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }

    public function interviewPreferenceLabel(): string
    {
        return self::INTERVIEW_PREFERENCES[$this->interview_preference] ?? $this->interview_preference;
    }

    public function canBeWithdrawn(): bool
    {
        return in_array($this->status, self::WITHDRAWABLE, true);
    }

    /**
     * Info disabilitas & akomodasi pelamar hanya boleh tampil ke perekrut jika
     * pelamar mengizinkan di lamaran ini DAN visibilitas profilnya bukan "hidden".
     */
    public function canShowAccommodationToEmployer(): bool
    {
        $profile = $this->user?->seekerProfile;

        return $this->share_accommodation && $profile && ! $profile->isDisabilityHidden();
    }
}
