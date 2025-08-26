@extends('emails.layout')
@section('content')
    <p>Dear {{$user->title}} {{$user->first_name}} {{$user->last_name}},<p>
    {!! $content !!}
@endsection
