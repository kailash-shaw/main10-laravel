<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use HasFactory;
    protected $fillable = [
        'first_name',
        'last_name',
        'address',
        'zip',
        'phone',
        'image',
        'email',
        'details',
        'landmark',
        'service',
        'service_code',
        'visit_time',
        'status'
    ];
}
