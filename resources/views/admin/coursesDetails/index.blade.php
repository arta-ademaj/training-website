@extends('dashboard.dashboard')
@section('page-content')

<div class="col-md-12">
        <div class="main-card mb-3 card">
            <div class="card-header">Courses</div>
            <div class="table-responsive">
                <table class="align-middle mb-0 table table-borderless table-striped table-hover">
                    <thead>
                    <tr>
                        <th class="text-center">ID</th>
                        <th>Course</th>
                        <th class="text-center">Trainer</th>
                        <th class="text-center">Students</th>
                        <th class="text-center">Actions</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($coursesDetails as $course)
                    <tr>
                        <td class="text-center text-muted">{{$course->id}}</td>
                        <td>
                            <div class="widget-content p-0">
                                <div class="widget-content-wrapper">
                                    <div class="widget-content-left flex2">
                                    @if(!empty($course->course))
                                        <div class="widget-heading">{{ $course->course->name}}</div>
                                      
                                        <div class="widget-subheading opacity-7">{{ $course->course->type}}</div>
                                    </div>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td class="text-center">{{ $course->trainer->name}}</td>
                        <td class="text-center">
                           @foreach($course->student as $student)
                            <div class="badge badge-warning">{{$student->student->name}}</div>
                            @endforeach
                        
                        </td>

                        <td class="text-center">
                        <form class="inline_icon_form delete-form" method="POST"
                            action="{{ route('coursesDetails.destroy',['coursesDetail' => $course->id]) }}">
                            @csrf
                            {{method_field('DELETE')}}
                            <button type="submit" id="PopoverCustomT-1" class="btn btn-danger btn-sm">Delete</button>
                        </form>
                        </td>
                    </tr>

                    @endforeach
                    </tbody>
                </table>
            </div>
           
        </div>
    </div>
</div>
@endsection