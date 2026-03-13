@extends('layouts.app')

@section('content')

<h2>Members</h2>

<a href="{{ route('admin.members.create') }}">Create Member</a>

<table border="1">
<tr>
    <th>Name</th>
    <th>Email</th>
    <th>Action</th>
</tr>

@foreach($members as $member)
<tr>
    <td>{{ $member->name }}</td>
    <td>{{ $member->email }}</td>
    <td>
        <form method="POST"
              action="{{ route('admin.members.destroy',$member->id) }}">
            @csrf
            @method('DELETE')
            <button>Delete</button>
        </form>
    </td>
</tr>
@endforeach

</table>

@endsection