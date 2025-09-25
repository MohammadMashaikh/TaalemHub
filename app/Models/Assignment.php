<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Assignment extends Model implements HasMedia
{
    use InteractsWithMedia;

    protected $fillable = [
        'title',
        'description',
        'course_id',
        'due_date',
        'points'
    ];

    protected $casts = [
        'due_date' => 'date',
        'created_at' => 'date'
    ];


    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }


    public function submissions()
    {
        return $this->hasMany(Submission::class);
    }

}
