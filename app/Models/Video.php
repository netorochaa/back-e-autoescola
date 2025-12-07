<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Video extends Model
{
    use HasFactory;

    protected $fillable = ['category_id', 'title', 'url', 'duration'];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
