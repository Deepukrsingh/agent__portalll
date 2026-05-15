<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LicenseApplication extends Model
{
    protected $fillable = [
        'user_id', 'license_type', 'document_path', 'status', 'admin_notes',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
