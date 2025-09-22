<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class contact_message extends Model
{
    protected $table = 'contact_messages';

    protected $fillable = [
        'name_contact',
        'email_contact',
        'subject_contact',
        'message_contact',
        'status',
        'submitted_at',
    ];
}
