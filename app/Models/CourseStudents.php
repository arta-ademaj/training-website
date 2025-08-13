<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CourseStudents extends Model
{
    use HasFactory;

                /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'course_details_id', 'student_id'
    ];


    public function student()
    {
        return $this->hasOne(User::class,'id','student_id');
    }
}

