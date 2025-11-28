<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Job extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'company',
        'location',
        'is_remote',
        'employment_type',
        'date_posted',
        'description',
        'duties',
        'qualifications',
        'how_to_apply',
        'url',
        'source',
        'date_scraped',
        'category',
    ];

    protected $casts = [
        'is_remote'     => 'boolean',
        'date_posted'   => 'date',
        'date_scraped'  => 'datetime',
    ];
}
