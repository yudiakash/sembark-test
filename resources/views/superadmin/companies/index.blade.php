@extends('layouts.app')

@section('content')

<h2>Companies</h2>

<a href="{{ route('superadmin.companies.create') }}">Create Company</a>

<table border="1">
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Action</th>
</tr>

@foreach($companies as $company)
<tr>
    <td>{{ $company->id }}</td>
    <td>{{ $company->name }}</td>
    <td>
        <form method="POST"
              action="{{ route('superadmin.companies.destroy',$company->id) }}">
            @csrf
            @method('DELETE')
            <button>Delete</button>
        </form>
    </td>
</tr>
@endforeach

</table>

@endsection