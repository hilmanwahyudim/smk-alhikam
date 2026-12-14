<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class ContactMessage extends Model
{
    protected $fillable = [
        'name',
        'phone',
        'email',
        'subject',
        'message',
        'is_read',
        'read_at',
    ];

    /**
     * @var array<string, mixed>
     */
    protected $attributes = [
        'is_read' => false,
    ];

    protected function casts(): array
    {
        return [
            'is_read' => 'boolean',
            'read_at' => 'datetime',
        ];
    }

    /**
     * Scope a query to only include unread contact messages.
     */
    public function scopeUnread(Builder $query): Builder
    {
        return $query->where('is_read', false);
    }

    /**
     * Build a normalized WhatsApp quick-reply URL when the sender provided a phone number.
     */
    public function whatsappReplyUrl(?string $schoolName = null): ?string
    {
        $digits = SchoolSetting::normalizeWhatsAppNumber($this->phone);

        if (! $digits) {
            return null;
        }

        $resolvedSchoolName = $schoolName ?: SchoolSetting::current()->name;
        $text = rawurlencode("Assalamualaikum {$this->name}, terima kasih telah menghubungi {$resolvedSchoolName} terkait \"{$this->subject}\". ");

        return 'https://wa.me/'.$digits.'?text='.$text;
    }
}
