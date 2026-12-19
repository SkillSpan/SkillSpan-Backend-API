<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TalentContactPreference extends Model
{
    protected $fillable = ['student_id', 'invitations_allowed', 'messages_allowed'];

    protected $casts = ['invitations_allowed' => 'boolean', 'messages_allowed' => 'boolean'];
}
