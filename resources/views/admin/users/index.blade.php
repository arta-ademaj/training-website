@extends('dashboard.dashboard')
@section('page-content')

<div class="col-md-12">
        <div class="main-card mb-3 card">
            <div class="card-header">Active Users</div>
            <div class="table-responsive">
                <table class="align-middle mb-0 table table-borderless table-striped table-hover">
                    <thead>
                    <tr>
                        <th class="text-center">ID</th>
                        <th>Name</th>
                        <th class="text-center">City</th>
                        <th class="text-center">Role</th>
                        <th class="text-center">Actions</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($users as $user)
                    <tr>
                        <td class="text-center text-muted">{{$user->id}}</td>
                        <td>
                            <div class="widget-content p-0">
                                <div class="widget-content-wrapper">
                                    <div class="widget-content-left flex2">
                                        <div class="widget-heading">{{$user->name . $user->surname }}</div>
                                        <div class="widget-subheading opacity-7">{{ $user->email}}</div>
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td class="text-center">{{ $user->address }}</td>
                        <td class="text-center">
                            @if($user->role)
                            <div class="badge badge-warning">{{$user->role->name}}</div>
                            @endif
                        </td>

                        <td class="text-center">
                        <form class="inline_icon_form delete-form" method="POST"
                            action="{{ route('users.destroy',['user' => $user->id]) }}">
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
            <div class="d-block text-center card-footer">
                <button class="mr-2 btn-icon btn-icon-only btn btn-outline-danger"><i class="pe-7s-trash btn-icon-wrapper"> </i></button>
                <button class="btn-wide btn btn-success">Save</button>
            </div>
        </div>
    </div>
</div>
@endsection