<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Review extends Model
{
    use HasFactory;

    protected $fillable = ['request_id', 'rating', 'comment'];

    public function request()
    {
        return $this->belongsTo(InstructorRequest::class);
    }
}
