@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Admin Dashboard</h1>
    <p>Welcome, {{ Auth::user()->name }}!</p>

    <div class="row mt-4">
        <div class="col-md-3 mb-3">
            <a href="{{ route('admin.users.index') }}" class="btn btn-primary btn-block">Users</a>
        </div>
        <div class="col-md-3 mb-3">
            <a href="{{ route('admin.roles.index') }}" class="btn btn-secondary btn-block">Roles</a>
        </div>
        <div class="col-md-3 mb-3">
            <a href="{{ route('admin.permissions.index') }}" class="btn btn-info btn-block">Permissions</a>
        </div>
        <div class="col-md-3 mb-3">
            <a href="{{ route('admin.buses.index') }}" class="btn btn-warning btn-block">Buses</a>
        </div>
        <div class="col-md-3 mb-3">
            <a href="{{ route('admin.rides.index') }}" class="btn btn-success btn-block">Rides</a>
        </div>
        <div class="col-md-3 mb-3">
            <a href="{{ route('admin.bookings.index') }}" class="btn btn-dark btn-block">Bookings</a>
        </div>
    </div>
</div>
@endsection