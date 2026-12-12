<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Enquiry extends Model
{
    protected $fillable = [
        'source',
        'name',
        'email',
        'phone',
        'course',
        'message',
        'status',
        'admin_notes',
    ];
}
