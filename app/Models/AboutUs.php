<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;

class AboutUs extends Model
{
    use HasFactory;
    protected $fillable = [
        'title',
        'slug',
        'descriptions',
        'status'
    ];
    // protected $table = 'about_us';


    /**
     * Interact with the user's descriptions.
     *
     * @return \Illuminate\Database\Eloquent\Casts\Attribute
     */
    protected function descriptions(): Attribute
    {
        return new Attribute(
            get: fn ($value) => html_entity_decode($value),
            set: fn ($value) => htmlentities($value),
        );
    }
}
