@extends('dashboard.dashboard')
@section('page-content')
<div class="container">
	<header class="header">
		<h3 id="title" class="text-left ml-4 mr-4">Add Course Details</h3>

	</header>
	<div class="form-wrap col-sm-9 m-4">	
	

    <form method="post" action="{{ route('coursesDetails.store')}}" autocomplete="off"
      enctype="multipart/form-data">
      @csrf
      @method('post')
		
			

            <div class="col-md-6">
					<div class="form-group">
						<label>Course</label>
						<select id="dropdown" name="course" class="form-control" required>
                          <option disabled selected value>Select</option>
                           @foreach($courses as $course)
							<option value="{{$course->id}}">{{$course->name}}</option>
                           @endforeach
						</select>
					</div>
				</div>




				<div class="col-md-6">
					<div class="form-group">
						<label>Add Trainer</label>
						<select id="dropdown" name="trainer" class="form-control" required>
                          <option disabled selected value>Select</option>
                           @foreach($trainers as $trainer)
							<option value="{{$trainer->id}}">{{$trainer->name}}</option>
                           @endforeach
						</select>
					</div>
				</div>

                <div class="col-md-6">
					<div class="form-group">
						<label>Add Student</label>
						<select id="dropdown" name="student" class="form-control" required>
                          <option disabled selected value>Select</option>
                           @foreach($students as $student)
							<option value="{{$student->id}}">{{$student->name}}</option>
                           @endforeach
						</select>
					</div>
				</div>
	






			
			
	
			</div>


			
			<div class="row">
				<div class="col-md-4 mb-5">
					<button type="submit" id="submit" class="btn btn-primary btn-block ml-5">Add Course</button>
				</div>
			</div>

		</form>
	</div>	
</div>
@endsection