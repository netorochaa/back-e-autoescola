<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Instructor extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'document_front_photo_path',
        'document_back_photo_path',
        'selfie_photo_path',
        'is_verified',
        'bio',
        'whatsapp',
        'cities',
        'availability',
        'plans',
        'rating_avg',
    ];

    protected $casts = [
        'is_verified' => 'boolean',
        'cities' => 'array',
        'availability' => 'array',
        'plans' => 'array',
        'rating_avg' => 'decimal:2',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function requests()
    {
        return $this->hasMany(InstructorRequest::class);
    }
}
