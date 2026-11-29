<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Conference extends Model
{
    /**
     * Fields that can be mass assigned (from forms and seeders).
     */
    protected $fillable = [
        'title',
        'description',
        'date',
        'address',
    ];

    /**
     * Attribute type casting.
     */
    protected function casts(): array
    {
        return [
            'date' => 'date',
        ];
    }
}