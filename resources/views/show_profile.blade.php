@extends('layouts.app')

@section('content')

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">{{__('Profile')}}</div>

                <div class="card-body">
                    @if($errors->any())
                    @foreach ($errors->all() as $error)
                    <p>{{$error}}</p>
                    @endforeach
                    @endif

                    <form action="{{route('edit.profile')}}" method="post">
                        @csrf
                        <div class="form-group">
                            <label>Name</label>
                            <input class="form-control" type="text" name="name" placeholder="Name" value="{{$user->name}}">
                        </div>

                        <div class="form-group">
                            <label>Email</label>
                            <input class="form-control" type="email" value="{{$user->email}}" disabled>
                        </div>

                        <div class="form-group">
                            <label>Role</label>
                            <input class="form-control" type="role" value="{{$user->is_admin ? 'Admin' : 'Member'}}" disabled>
                        </div>

                        <div class="form-group">
                            <label>Password</label>
                            <input class="form-control" type="password" name="password">
                        </div>

                        <div class="form-group">
                            <label>Password Confirmation</label>
                            <input class="form-control" type="password" name="password_confirmation">
                        </div>
                        <button class="btn btn-primary mt-3" type="submit">Change Profile</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection