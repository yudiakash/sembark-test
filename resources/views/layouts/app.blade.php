<!DOCTYPE html>
<html>
<head>
    <title>Admin Panel</title>

    <style>
        body{
            margin:0;
            font-family: Arial, Helvetica, sans-serif;
        }

        .header{
            background:#222;
            color:white;
            padding:15px;
        }

        .container{
            display:flex;
        }

        .sidebar{
            width:220px;
            height:100vh;
            background:#f4f4f4;
            padding:20px;
        }

        .sidebar a{
            display:block;
            padding:10px;
            margin-bottom:5px;
            text-decoration:none;
            background:#ddd;
            color:#000;
        }

        .content{
            flex:1;
            padding:20px;
        }

        .logout-btn{
            margin-top:20px;
        }
    </style>

</head>
<body>

<div class="header">
    <h2>Laravel Role Based Admin Panel</h2>
</div>

<div class="container">

    <div class="sidebar">

        <h3>Menu</h3>

        {{-- SuperAdmin Menu --}}
        @if(auth()->user()->role == 'superadmin')
            <a href="{{ route('superadmin.dashboard') }}">Dashboard</a>
            <a href="{{ route('admins.index') }}">Manage Admin</a>    
            <a href="{{ route('superadmin.companies.index') }}">Manage Companies</a>    
            <a href="{{ route('shorturls.index') }}">View Short URLs</a>


            <a href="#">System Settings</a>
        @endif

        {{-- Admin Menu --}}
        @if(auth()->user()->role == 'admin')
            <a href="{{ route('admin.dashboard') }}">Dashboard</a>
            <a href="{{ route('shorturls.index') }}">View Short URLs</a>
            <a href="{{ route('admin.members.index') }}">
                Manage Members
            </a>
            <a href="#">Reports</a>
        @endif

        {{-- Member Menu --}}
        @if(auth()->user()->role == 'member')
            <a href="{{ route('member.dashboard') }}">Dashboard</a>
            <a href="{{ route('shorturls.index') }}">View Short URLs</a>
            <a href="#">My Profile</a>
        @endif

        <form method="POST" action="{{ route('logout') }}" class="logout-btn">
            @csrf
            <button type="submit">Logout</button>
        </form>

    </div>

    <div class="content">
        @yield('content')
    </div>

</div>

</body>
</html>