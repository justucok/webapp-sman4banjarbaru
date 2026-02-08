<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Job extends Model
{
    use HasFactory;

    protected $fillable = [
        'company_id',
        'title',
        'description',
        'location',
        'job_type',
        'salary_min',
        'salary_max',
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
     * Relasi: Job milik Company
     */
    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }
}
