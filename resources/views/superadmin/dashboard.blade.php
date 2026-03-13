@extends('layouts.app')

@section('content')

<h1>{{ $title }}</h1>

<p>Total Users : {{ $totalUsers }}</p>
<p>Total Admins : {{ $totalAdmins }}</p>
<p>Total Members : {{ $totalMembers }}</p>

@endsection