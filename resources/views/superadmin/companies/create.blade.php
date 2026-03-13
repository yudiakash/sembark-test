@extends('layouts.app')

@section('content')

<h2>Create Company</h2>

<form method="POST" action="{{ route('superadmin.companies.store') }}">
@csrf

<input type="text" name="name" placeholder="Company Name">

<button>Create</button>

</form>

@endsection