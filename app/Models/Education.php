<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Education extends Model
{
    // "education" dianggap kata tak terhitung oleh Laravel, jadi nama tabel ditulis eksplisit.
    protected $table = 'educations';

    protected $fillable = [
        'user_id',
        'institution',
        'degree',
        'field_of_study',
        'start_year',
        'end_year',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function periodLabel(): string
    {
        return trim(($this->start_year ?? '').' – '.($this->end_year ?? 'Sekarang'), ' –');
    }
}
