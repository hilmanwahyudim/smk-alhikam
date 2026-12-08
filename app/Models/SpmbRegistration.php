<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class SpmbRegistration extends Model
{
    public const STATUS_PENDING = 'pending';

    public const STATUS_VERIFIED = 'verified';

    public const STATUS_ACCEPTED = 'accepted';

    public const STATUS_REJECTED = 'rejected';

    public const STATUSES = [
        self::STATUS_PENDING,
        self::STATUS_VERIFIED,
        self::STATUS_ACCEPTED,
        self::STATUS_REJECTED,
    ];

    public const WAVES = [
        'Gelombang 1',
        'Gelombang 2',
        'Gelombang 3',
    ];

    protected $fillable = [
        'registration_code',
        'full_name',
        'nisn',
        'origin_school',
        'major_id',
        'wave',
        'phone',
        'parent_name',
        'parent_phone',
        'address',
        'notes',
        'status',
    ];

    public function major(): BelongsTo
    {
        return $this->belongsTo(Major::class);
    }

    /**
     * @return array<string, string>
     */
    public static function statusLabels(): array
    {
        return [
            self::STATUS_PENDING => 'Menunggu',
            self::STATUS_VERIFIED => 'Terverifikasi',
            self::STATUS_ACCEPTED => 'Diterima',
            self::STATUS_REJECTED => 'Ditolak',
        ];
    }

    public function statusLabel(): string
    {
        return self::statusLabels()[$this->status] ?? ucfirst((string) $this->status);
    }

    public static function generateRegistrationCode(string $year = '2027'): string
    {
        do {
            $suffix = Str::upper(Str::random(4));
            $code = "SPMB-{$year}-{$suffix}";
        } while (static::query()->where('registration_code', $code)->exists());

        return $code;
    }
}
