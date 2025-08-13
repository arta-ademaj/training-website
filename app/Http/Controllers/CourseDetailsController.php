<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CourseDetails;
use App\Models\Courses;
use App\Models\User;
use App\Models\CourseStudents;

class CourseDetailsController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()

    {   $coursesDetails = CourseDetails::with(['course','trainer'])->get();
        foreach( $coursesDetails as $courseDetails){
            $courseDetails->student = CourseStudents::with('student')->where('course_details_id',$courseDetails->id)->get();
            // dd($coursesDetails);
        }
        
        return view('admin.coursesDetails.index', compact('coursesDetails'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $courses = Courses::all();
        $trainers = User::where('role_id', 2)->get(); 
        $students = User::where('role_id', 3) ->get();
        return view('admin.coursesDetails.create',compact('courses', 'trainers', 'students'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $courseDetails = CourseDetails::create([
            'course_id' => $request['course'],
            'trainer_id' => $request['trainer'],
            'is_active' => 1,
            
        ]);

        CourseStudents::create([
            'course_details_id' => $courseDetails->id,
            'student_id' => $request['student'],
        ]);



        return redirect()->route('coursesDetails.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $courseDetails = CourseDetails::destroy($id);
        CourseStudents::where('course_details_id',$id)->delete();
        return redirect()->back()->with('success', 'Course deleted successfully!');
    }


}
