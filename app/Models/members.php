<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class members extends Model
{
    protected $table = 'members';

    protected $fillable = [
        'name_member',
        'position_member',
        'photo_member',
        'description_member',
        'member_id',
    ];

    public function user(){
        return $this->belongsTo(User::class, 'member_id');
    }
}
