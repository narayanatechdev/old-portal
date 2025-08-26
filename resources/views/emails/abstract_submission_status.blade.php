@extends('emails.layout')
@section('content')
<p>Dear {{$user->title}} {{$user->first_name}} {{$user->last_name}},<p>

{!! str_replace('{status}', $currentStatus, $content) !!}

@endsection