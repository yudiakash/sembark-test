@extends('layouts.app')

@section('content')

@if(auth()->user()->role != 'superadmin')

    <a href="{{ route('shorturls.create') }}">
        Create Short URL
    </a>

@endif

<h2>Short URLs</h2>

<table border="1">
<tr>
    <th>Short Code</th>
    <th>Original URL</th>
    <th>Company</th>
    <th>Created By</th>
</tr>

@foreach($urls as $url)
<tr>
    <td>
        <a href="{{ url('s/'.$url->code) }}">
        {{ url('s/'.$url->code) }}
    </a>
    </td>
    <td>{{ $url->original_url }}</td>
    <td>{{ $url->company->name ?? '-' }}</td>
    <td>{{ $url->user->name ?? '-' }}</td>

</tr>
@endforeach

</table>

@endsection