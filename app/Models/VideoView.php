<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class VideoView extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'video_id', 'watched_at'];

    protected $casts = ['watched_at' => 'datetime'];

    public function video()
    {
        return $this->belongsTo(Video::class);
    }
}
