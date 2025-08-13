@extends('dashboard.dashboard')
@section('page-content')
<div class="container">
	<header class="header">
		<h3 id="title" class="text-left ml-4 mr-4">Add Course</h3>

	</header>
	<div class="form-wrap col-sm-9 m-4">	
	

    <form method="post" action="{{ route('courses.store')}}" autocomplete="off"
      enctype="multipart/form-data">
      @csrf
      @method('post')
			<div class="row">
				<div class="col-md-6">
					<div class="form-group">
						<label id="name-label" for="name">Name</label>
						<input type="text" name="name" id="name" placeholder="Enter name" class="form-control" required>
					</div>
				</div>

				<div class="col-md-6">
					<div class="form-group">
						<label id="description-label" for="description">Description</label>
						<input type="text" name="description" id="description" placeholder="Enter description" class="form-control" required>
					</div>
				</div>

				<div class="col-md-6">
					<div class="form-group">
						<label id="type-label" for="type">Type</label>
						<input type="text" name="type" id="type" placeholder="Enter type" class="form-control" required>
					</div>
				</div>

				<div class="col-md-6">
					<div class="form-group">
						<label id="cost-label" for="cost">Cost</label>
						<input type="text" name="cost" id="cost" placeholder="Enter cost" class="form-control" required>
					</div>
				</div>


				<div class="col-md-6">
					<div class="form-group">
						<label id="date-label" for="start_date">Start date</label>
						<input type="date" name="start_date" id="start_date" placeholder="Enter start date" class="form-control" required>
					</div>
				</div>

                
				<div class="col-md-6">
					<div class="form-group">
						<label id="date-label" for="end_date">End date</label>
						<input type="date" name="end_date" id="end_date" placeholder="Enter end date" class="form-control" required>
					</div>
				</div>

				<div class="col-md-6">
					<div class="form-group">
						<label id="content-label" for="content">Content</label>
						<textarea rows="4" cols="50" name="content" id="content" placeholder="Content" class="form-control" required></textarea>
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