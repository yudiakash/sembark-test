@extends('layouts.app')

@section('content')

<h2>Create Short URL</h2>

<form method="POST" action="{{ route('shorturls.store') }}">
@csrf

<input type="text" name="original_url" placeholder="Enter Original URL">

<button>Create</button>

</form>

@endsection