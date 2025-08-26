@extends('emails.layout')
@section('content')
<p>Dear {{$user->title}} {{$user->first_name}} {{$user->last_name}},<p>
<p>Thank you for registering for the {{$eventname}}. We are pleased to inform you that your registration has been successfully received. You will receive an invoice for the payment process shortly.</p>

<p>We are also delighted to confirm the successful submission of your abstract titled, "{{$paper_title}}" for presentation at the Congress. Your abstract will undergo a review by our esteemed scientific committee, and you will be notified of their decision shortly.</p>

<p>For your reference, please note your <strong>Registration ID: {{$registernumber}}</strong>.Kindly keep this ID for any future communications.</p>
@endsection