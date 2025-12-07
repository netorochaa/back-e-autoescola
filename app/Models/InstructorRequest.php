<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class InstructorRequest extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'instructor_id', 'status', 'contact_data'];

    protected $casts = ['contact_data' => 'array'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function instructor()
    {
        return $this->belongsTo(Instructor::class);
    }

    public function review()
    {
        return $this->hasOne(Review::class, 'request_id');
    }

    protected $appends = ['reviewed'];

    public function getReviewedAttribute()
    {
        return $this->review()->exists();
    }
}
