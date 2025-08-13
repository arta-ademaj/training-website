<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CourseDetails extends Model
{
    use HasFactory;

            /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'course_id', 'trainer_id', 'is_active'
    ];

    public function course()
    {
        return $this->hasOne(Courses::class, 'id','course_id');
    }

    public function trainer()
    {
        return $this->hasOne(User::class,'id','trainer_id');
    }
}
