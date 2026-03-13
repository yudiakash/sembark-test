@extends('layouts.dashboard')

@section('content')

<h2>Create Admin</h2>

<form method="POST" action="{{ route('admins.store') }}">
@csrf

<input type="text" name="name" placeholder="Admin Name"><br><br>

<input type="email" name="email" placeholder="Email"><br><br>

<input type="password" name="password" placeholder="Password"><br><br>

<select name="company_id">
    <option value="">Select Company</option>

    @foreach($companies as $company)
        <option value="{{ $company->id }}">
            {{ $company->name }}
        </option>
    @endforeach

</select><br><br>

<button>Create Admin</button>

</form>

@endsection