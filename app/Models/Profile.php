<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{

    protected $fillable = [
        'slug',
        'first_name',
        'last_name',
        'email',
        'phone',
        'company',
        'job_title'
    ];
}
