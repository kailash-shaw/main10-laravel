<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;

class Help extends Model
{
    use HasFactory;
    protected $fillable = [
        'help_type',
        'title',
        'descriptions',
        'status'
    ];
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
