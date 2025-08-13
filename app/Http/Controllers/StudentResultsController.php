<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\StudentResults;
use App\Models\CourseDetails;
use App\Models\CourseStudents;
use Illuminate\Support\Facades\Auth;

class StudentResultsController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $studentsResults = StudentResults::all();
        return view('trainer.studentResults.index', compact('studentsResults'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $coursesOfTrainer = CourseDetails::with(['course','trainer'])->where('trainer_id', Auth::user()->id)->get();

        foreach( $coursesOfTrainer as $courseofTrainer){
            $courseofTrainer->student = CourseStudents::with('student')->where('course_details_id',$courseofTrainer->id)->get();
        }


        return view('trainer.studentResults.create', compact('coursesOfTrainer'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        StudentResults::create([
            'course_id' => $request['course_id'],
            'trainer_id' => Auth::user()->id,
            'student_id' =>$request['student_id'],
            'project_name' => $request['project_name'],
            'part_1' => $request['part_1'],
            'part_2' => $request['part_2'],
            'part_3' => $request['part_3'],
            'result' => $request['result'],
        ]);

        return redirect()->route('studentResults.index');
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
        StudentResults::destroy($id);
        return redirect()->back()->with('success', 'Course deleted successfully!');
    }
}
