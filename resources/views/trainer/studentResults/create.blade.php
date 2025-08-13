@extends('dashboard.dashboard')
@section('page-content')
<div class="container">
	<header class="header">
		<h3 id="title" class="text-left ml-4 mr-4">Add Student Result</h3>
	</header>
	<div class="form-wrap col-sm-9 m-4">	
	

    <form method="post" action="{{ route('studentResults.store')}}" autocomplete="off"
      enctype="multipart/form-data">
      @csrf
      @method('post')
			<div class="row">
				<div class="col-md-6">
					<div class="form-group">
						<label id="name-label" for="name">Project Name</label>
						<input type="text" name="project_name" id="name" placeholder="Enter name" class="form-control" required>
					</div>
				</div>

                <div class="col-md-6">
					<div class="form-group">
						<label>Course</label>
						<select id="dropdown" name="course_id" class="form-control" required>
                          <option disabled selected value>Select</option>
                           @foreach($coursesOfTrainer as $course)
							<option value="{{$course->id}}">{{$course->course->name}}</option>
                           @endforeach
						</select>
					</div>
				</div>



                <div class="col-md-6">
					<div class="form-group">
						<label>Add Student</label>
						<select id="dropdown" name="student_id" class="form-control" required>
                          <option disabled selected value>Select</option>
                          @foreach($coursesOfTrainer as $course)
                            @foreach($course->student as $student)
                                 <option value="{{$student->student->id}}">{{$student->student->name}}</option>
                             @endforeach
                           @endforeach


						</select>
					</div>
				</div>




				<div class="col-md-6">
					<div class="form-group">
						<label id="part1-label" for="part_1">Part 1</label>
						<input type="text" name="part_1" id="part_1" placeholder="Enter result" class="form-control" required>
					</div>
				</div>

				<div class="col-md-6">
					<div class="form-group">
						<label id="part2-label" for="part_2">Part 2</label>
						<input type="text" name="part_2" id="part_2" placeholder="Enter result" class="form-control" required>
					</div>
				</div>

                <div class="col-md-6">
					<div class="form-group">
						<label id="part3-label" for="part_2">Part 3</label>
						<input type="text" name="part_3" id="part_3" placeholder="Enter result" class="form-control" required>
					</div>
				</div>



				<div class="col-md-6">
					<div class="form-group">
						<label id="result-label" for="result">Result </label>
						<input type="text" name="result" id="result" placeholder="Enter final result" class="form-control" required>
					</div>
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