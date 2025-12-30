<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WellnessArticle extends Model
{
    use HasFactory;

    protected $fillable = [
        'slug',
        'title',
        'author',
        'content',
        'thumbnail',
        'user_id'
    ];

    // RELASI
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
