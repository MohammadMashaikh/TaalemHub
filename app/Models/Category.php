<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    

    public function course()
    {
        return $this->hasMany(Course::class);
    }
    

    public function instructors()
    {
        return $this->hasMany(User::class);
    }

}
