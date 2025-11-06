<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class book extends Model
{
    /** @use HasFactory<\Database\Factories\bookFactory> */
    use HasFactory;

    
    protected $fillable = [
        'title',
        'author',
        'published_year',
        'cover_image'
    ];
}
