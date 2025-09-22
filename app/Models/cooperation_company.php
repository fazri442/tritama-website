<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class cooperation_company extends Model
{
    protected $table = 'cooperation_companies';

    protected $fillable = [
        'company_name',
        'field_of_collaboration',
        'type_collaboration',
        'description_collaboration',
        'start_collaboration',
        'finish_collaboration',
        'document_collaboration',
        'status',
    ];
}
