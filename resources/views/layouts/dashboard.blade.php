<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <style>
        body{
            margin:0;
            font-family: Arial;
        }

        .sidebar{
            width:220px;
            height:100vh;
            background:#111;
            color:white;
            float:left;
            padding:20px;
        }

        .sidebar a{
            display:block;
            color:white;
            text-decoration:none;
            padding:10px;
            margin-bottom:5px;
            background:#222;
        }

        .sidebar a:hover{
            background:#444;
        }

        .content{
            margin-left:220px;
            padding:20px;
        }

        .header{
            background:#f4f4f4;
            padding:10px;
            margin-bottom:20px;
        }
    </style>
</head>

<body>

<div class="sidebar">

    <h3>Dashboard</h3>

    @if(auth()->user()->role == 'superadmin')

        <a href="{{ route('admins.index') }}">Manage Admin</a>

    @endif

    @if(auth()->user()->role == 'admin')

        <a href="{{ route('members.index') }}">Manage Members</a>

    @endif

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button style="margin-top:20px;">Logout</button>
    </form>

</div>

<div class="content">

    <div class="header">
        Welcome {{ auth()->user()->name }}
    </div>

    @if(session('success'))
        <p style="color:green">{{ session('success') }}</p>
    @endif

    @yield('content')

</div>

</body>
</html>