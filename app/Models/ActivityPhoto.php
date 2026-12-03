<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ActivityPhoto extends Model
{
    protected $fillable = [
        'title',
        'category',
        'activity_date',
        'description',
        'image_path',
    ];

    protected function casts(): array
    {
        return [
            'activity_date' => 'date',
        ];
    }
}
