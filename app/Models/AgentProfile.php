<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AgentProfile extends Model
{
    protected $fillable = [
        'user_id', 'phone', 'city', 'state', 'experience_years',
        'bio', 'specialization', 'license_status', 'resume_path',
        'photo_path', 'is_available', 'is_approved',
    ];

    protected $casts = [
        'is_available' => 'boolean',
        'is_approved'  => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
