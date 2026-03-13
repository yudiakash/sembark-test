
@extends('layouts.dashboard')

@section('content')

<h2>Admins</h2>

<a href="{{ route('admins.create') }}">Create Admin</a>

<table border="1">
<tr>
    <th>Name</th>
    <th>Email</th>
    <th>Action</th>
</tr>

@foreach($admins as $admin)
<tr>
    <td>{{ $admin->name }}</td>
    <td>{{ $admin->email }}</td>
    <td>
        <a href="{{ route('admins.edit',$admin->id) }}">Edit</a>

        <form method="POST" action="{{ route('admins.destroy',$admin->id) }}">
            @csrf
            @method('DELETE')
            <button>Delete</button>
        </form>
    </td>
</tr>
@endforeach

</table>

@endsection