<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class fasility extends Model
{
    protected $fillable = [
        'name',
        'description',
        'type',
        'document',
    ];
}
