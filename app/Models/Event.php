<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Event extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'short_description',
        'description',
        'event_datetime',
        'location',
        'is_paid',
        'fee',
        'registration_link',
        'status',
    ];

    protected $casts = [
        'event_datetime' => 'datetime',
        'is_paid'        => 'boolean',
    ];

    protected static function booted()
    {
        static::creating(function (Event $event) {
            if (empty($event->slug)) {
                $event->slug = Str::slug($event->title) . '-' . uniqid();
            }
        });
    }
}
