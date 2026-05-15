<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name', 'email', 'password', 'role',
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function isAgent(): bool { return $this->role === 'agent'; }
    public function isCompany(): bool { return $this->role === 'company'; }
    public function isAdmin(): bool { return $this->role === 'admin'; }

    public function agentProfile()
    {
        return $this->hasOne(AgentProfile::class);
    }

    public function companyProfile()
    {
        return $this->hasOne(CompanyProfile::class);
    }

    public function licenseApplications()
    {
        return $this->hasMany(LicenseApplication::class);
    }

    public function jobPostings()
    {
        return $this->hasMany(JobPosting::class);
    }

    public function jobApplications()
    {
        return $this->hasMany(JobApplication::class);
    }
}
