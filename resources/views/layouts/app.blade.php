<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - NKR Tech Solutions</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <div class="container">
        <nav class="navbar">
            <div class="nav-brand">
                <h2>NKR Tech Solutions</h2>
            </div>
            <div class="nav-menu">
                @auth
                    <span class="nav-user">Welcome, {{ auth()->user()->name }}</span>
                    
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="nav-link">Dashboard</a>
                        <a href="{{ route('admin.employees.index') }}" class="nav-link">Employees</a>
                        <a href="{{ route('admin.tasks.index') }}" class="nav-link">Tasks</a>
                        <a href="{{ route('admin.leaves.index') }}" class="nav-link">Leaves</a>
                        <a href="{{ route('admin.attendance.index') }}" class="nav-link">Attendance</a>
                    @elseif(auth()->user()->isEmployee())
                        <a href="{{ route('employee.dashboard') }}" class="nav-link">Dashboard</a>
                        <a href="{{ route('employee.attendance.index') }}" class="nav-link">My Attendance</a>
                        <a href="{{ route('employee.tasks.index') }}" class="nav-link">My Tasks</a>
                        <a href="{{ route('employee.leaves.index') }}" class="nav-link">My Leaves</a>
                        <a href="{{ route('employee.profile') }}" class="nav-link">Profile</a>
                    @endif
                    
                    <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                        @csrf
                        <button type="submit" class="btn btn-logout">Logout</button>
                    </form>
                @endauth
            </div>
        </nav>

        <main class="main-content">
            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-error">
                    {{ session('error') }}
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-error">
                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>

        <footer class="footer">
            <p>&copy; {{ date('Y') }} NKR Tech Solutions. All rights reserved.</p>
        </footer>
    </div>
</body>
</html>
