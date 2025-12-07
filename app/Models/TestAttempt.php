<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class TestAttempt extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'category_id', 'score', 'details'];

    protected $casts = ['details' => 'array'];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
