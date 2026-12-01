<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Accommodation extends Model
{
    protected $fillable = ['name', 'slug', 'description'];

    public function jobListings(): BelongsToMany
    {
        return $this->belongsToMany(JobListing::class);
    }

    /** Pelamar yang membutuhkan akomodasi ini. */
    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class);
    }
}
