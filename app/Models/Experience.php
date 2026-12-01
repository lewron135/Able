<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Experience extends Model
{
    protected $fillable = [
        'user_id',
        'title',
        'company_name',
        'start_date',
        'end_date',
        'description',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function isCurrent(): bool
    {
        return $this->end_date === null;
    }

    /** Contoh: "Jan 2024 – Sekarang". */
    public function periodLabel(): string
    {
        $end = $this->end_date ? $this->end_date->translatedFormat('M Y') : 'Sekarang';

        return $this->start_date->translatedFormat('M Y').' – '.$end;
    }
}
