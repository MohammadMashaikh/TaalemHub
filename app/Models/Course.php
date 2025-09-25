<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Course extends Model implements HasMedia
{
    use InteractsWithMedia, HasFactory;

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date'
    ];

    protected $guarded = [];


    public function category()
    {
        return $this->belongsTo(Category::class);
    }


    public function students()
    {
        return $this->belongsToMany(User::class, 'course_student', 'course_id', 'student_id')
        ->withPivot('grade')
        ->withTimestamps();
    }


    public function students_count()
    {
        return $this->students()->count();
    }


    public function instructor()
    {
        return $this->belongsTo(User::class, 'instructor_id');
    }


    public function assignments(): HasMany
    {
        return $this->hasMany(Assignment::class);
    }
}
