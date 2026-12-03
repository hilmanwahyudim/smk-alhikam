<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Achievement extends Model
{
    protected $fillable = [
        'title',
        'rank',
        'level',
        'year',
        'recipient',
        'description',
        'image_path',
    ];

    protected function casts(): array
    {
        return [
            'year' => 'integer',
        ];
    }
}
