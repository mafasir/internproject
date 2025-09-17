@extends('layout.sidebar')

@section('title', 'Home Dashboard')
@section('home_active', 'active')

@section('page_content')
    <h1>Welcome, {{ Auth::user()->name ?? 'User' }} 🎉</h1>
    <p>This is your home dashboard content.</p>

    <div class="row mt-4">
        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">Users</h5>
                    <p class="card-text">Manage system users.</p>
                    <a href="#" class="btn btn-primary btn-sm">View</a>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">Reports</h5>
                    <p class="card-text">View system reports.</p>
                    <a href="#" class="btn btn-success btn-sm">Open</a>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">Settings</h5>
                    <p class="card-text">Update configurations.</p>
                    <a href="#" class="btn btn-warning btn-sm">Edit</a>
                </div>
            </div>
        </div>
    </div>
@endsection
