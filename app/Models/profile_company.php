<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class profile_company extends Model
{
    protected $table = 'profile_companies';

    protected $fillable = [
        'name_company',
        'logo_company',
        'address_company',
        'phone_company',
        'vision_company',
        'mission_company',
        'email_company',
        'about_company',
    ];   
}
