<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Alumni extends Model
{
    protected $table = 'alumni';
    use HasFactory;

    protected $fillable = [
        'nisn',
        'name',
        'email',
        'birth',
        'address',
        'graduation_year',
        'major',
        'phone',
        'is_registered',
        'status',
        'company_name',
        'job_position',
        'university_name',
        'major',
    ];

    // public function Account()
    // {
    //     return $this->belongsTo(User::class, 'alumni_id');
    // }
}
