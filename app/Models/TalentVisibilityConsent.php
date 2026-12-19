<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TalentVisibilityConsent extends Model
{
    protected $fillable = ['student_id', 'company_visible', 'visible_sections', 'consent_version', 'granted_at', 'withdrawn_at'];

    protected $casts = [
        'company_visible' => 'boolean',
        'visible_sections' => 'array',
        'granted_at' => 'datetime',
        'withdrawn_at' => 'datetime',
    ];
}
