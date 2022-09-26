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
    /**
     * Get all of the comments for the Service
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function serviceFiles()
    {
        return $this->hasMany(ServiceImage::class, 'service_id', 'id');
    }
}
