@extends('emails.layout')
@section('content')
<p>Dear {{$author['first_name']}} {{$author['last_name']}},</p>
<p>We are pleased to confirm that we have received an abstract submission titled "{{$paper_title}}" for {{$eventname}} by {{$user->title}} {{$user->first_name}} {{$user->last_name}}.</p>
<p>We would like to take this opportunity to invite you to attend {{$eventname}}.</p>
<p>Please complete your registration at the following link: https://register.iaamonline.org/.</p>
<p>Should you have any questions or require assistance, please feel free to contact us.</p>
@endsection