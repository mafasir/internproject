@extends('layout.master')

@section('styles')
    @parent
    <style>
        body {
            background-color: #f8f9fa;
        }
        .wrapper {
            display: flex;
            min-height: 100vh;
        }
        .sidebar {
            width: 250px;
            background: #343a40;
            color: #fff;
            flex-shrink: 0;
        }
        .sidebar h2 {
            padding: 20px;
            margin: 0;
            background: #212529;
            font-size: 1.25rem;
        }
        .sidebar ul {
            list-style: none;
            padding: 0;
        }
        .sidebar ul li {
            padding: 15px 20px;
        }
        .sidebar ul li a {
            color: #adb5bd;
            text-decoration: none;
            display: block;
        }
        .sidebar ul li a:hover,
        .sidebar ul li.active a {
            color: #fff;
            background: #495057;
            border-radius: 5px;
        }
        .content {
            flex: 1;
            padding: 20px;
        }
    </style>
@endsection

@section('content')
    <div class="wrapper">
        <!-- Sidebar -->
        <nav class="sidebar">
            <h2>My Dashboard</h2>
            <ul>
                <li class="@yield('home_active')"><a href="{{ route('dashboard') }}">🏠 Home</a></li>
                <li class="@yield('users_active')"><a href="{{ route('users.index') }}">👥 Users</a></li>
                <li class="@yield('payment_active')"><a href="{{ route('payments.index') }}">� Payments</a></li>
                <li ><a href="{{ route('logout') }}">👤 Logout</a></li>
            </ul>
        </nav>

        <!-- Page Content -->
        <div class="content">
            @yield('page_content')
        </div>
    </div>
@endsection
