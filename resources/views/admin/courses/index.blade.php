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
                        <th>Name</th>
                        <th class="text-center">Description</th>
                        <th class="text-center">Start / End Date</th>
                        <th class="text-center">Actions</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($courses as $course)
                    <tr>
                        <td class="text-center text-muted">{{$course->id}}</td>
                        <td>
                            <div class="widget-content p-0">
                                <div class="widget-content-wrapper">
                                    <div class="widget-content-left flex2">
                                        <div class="widget-heading">{{$course->name}}</div>
                                        <div class="widget-subheading opacity-7">{{ $course->type . ' ' . $course->cost}}</div>
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td class="text-center">{{ $course->description}}</td>
                        <td class="text-center">
                           
                            <div class="badge badge-warning">{{ $course->start_date . ' / ' . $course->end_date }}</div>
                        
                        </td>

                        <td class="text-center">
                        <form class="inline_icon_form delete-form" method="POST"
                            action="{{ route('courses.destroy',['course' => $course->id]) }}">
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