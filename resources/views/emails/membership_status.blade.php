@extends('emails.layoutmembership')
@section('content')
<p>Dear {{$user}},<p>

{!! str_replace('{status}', $currentStatus, $content) !!}

@endsection