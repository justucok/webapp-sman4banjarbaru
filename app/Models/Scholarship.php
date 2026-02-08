<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Scholarship extends Model
{
    use HasFactory;

    protected $fillable = [
        'university_id',
        'title',
        'description',
        'level',
        'deadline',
        'is_active',
        'published_at',
    ];

    protected $casts = [
        'deadline' => 'date',
        'published_at' => 'datetime',
        'is_active' => 'boolean',
    ];

    /**
     * Scholarship milik University
     */
    public function university(): BelongsTo
    {
        return $this->belongsTo(University::class);
    }
}
