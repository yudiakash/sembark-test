@extends('layouts.app')

@section('content')

<h2>Create Member</h2>

<form method="POST" action="{{ route('admin.members.store') }}">
@csrf

<input type="text" name="name" placeholder="Member Name"><br><br>

<input type="email" name="email" placeholder="Email"><br><br>

<input type="password" name="password" placeholder="Password"><br><br>

<button>Create Member</button>

</form>

@endsection