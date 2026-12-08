<?php

namespace App\Models;

use App\Support\GeneratesUniqueSlug;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StudentWork extends Model
{
    use GeneratesUniqueSlug;

    protected $fillable = [
        'title',
        'slug',
        'major_id',
        'student_name',
        'class_year',
        'summary',
        'description',
        'image_path',
        'project_url',
        'is_featured',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'is_featured' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (self $work): void {
            if (! $work->slug && $work->title) {
                $work->slug = $work->makeUniqueSlug(self::class, $work->title);
            }
        });
    }

    public function major(): BelongsTo
    {
        return $this->belongsTo(Major::class);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query
            ->orderByDesc('is_featured')
            ->orderBy('sort_order')
            ->orderByDesc('id');
    }
}
