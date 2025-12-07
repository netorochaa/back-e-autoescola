<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Category extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'type'];

    public function questions()
    {
        return $this->hasMany(Question::class);
    }

    public function videos()
    {
        return $this->hasMany(Video::class);
    }
}
