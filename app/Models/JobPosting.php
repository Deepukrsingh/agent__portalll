<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JobPosting extends Model
{
    protected $fillable = [
        'user_id', 'title', 'city', 'state', 'job_type',
        'description', 'requirements', 'salary_range', 'experience_required', 'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function company()
    {
        return $this->belongsTo(User::class, 'user_id')->with('companyProfile');
    }

    public function applications()
    {
        return $this->hasMany(JobApplication::class);
    }
}
