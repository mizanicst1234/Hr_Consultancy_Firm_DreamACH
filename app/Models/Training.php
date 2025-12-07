<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Training extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'type',
        'short_description',
        'description',
        'start_date',
        'end_date',
        'location',
        'capacity',
        'fee',
        'is_online',
        'status',
        'image',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date'   => 'date',
        'is_online'  => 'boolean',
    ];

    protected static function booted()
    {
        static::creating(function (Training $training) {
            if (empty($training->slug)) {
                $training->slug = Str::slug($training->title) . '-' . uniqid();
            }
        });
    }
}
