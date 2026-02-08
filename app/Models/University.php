<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class University extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'logo',
        'website',
        'description',
    ];

    /**
     * University memiliki banyak Scholarship
     */
    public function scholarships(): HasMany
    {
        return $this->hasMany(Scholarship::class);
    }
}
