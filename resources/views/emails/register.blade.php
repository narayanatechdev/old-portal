@extends('emails.layout')
@section('content')
<table cellpadding="0" cellspacing="0" border="0">
    <tr>
        <td style="font-family:Arial, Helvetica, sans-serif; font-size:12px; line-height:18px;">
           <p>Dear {{$user->title}} {{$user->first_name}} {{$user->last_name}},<p>
            <p>Welcome to the IAAM Conference Registration and Abstract Submission System.</p>
            <p>To submit your abstract and finalize the registration process, click on the following link or copy and
                <!-- paste the URL into your browser, <a href="{{ $url }}">{{ $url }}</a> -->
                <a href="{{ url('/set-password?token=' . $token . '&email=' . $email) }}">Set Password</a>
                <a href="{{ url('/set-password?token=' . $token . '&email=' . $email) }}">{{ url('/set-password?token=' . $token . '&email=' . $email) }}</a>
            </p>
                <p>After clicking the link, you will find two options: </p>
                <ul>
                    <li>1.Abstract Submission: Submit your abstract for a lecture, oral, or poster presentation </li> 
                    <li>2.Registration: If you wish to attend the event without a presentation, please select the "Registration" option.</li>
                </ul>
                   
                
            <p>If you require any assistance, feel free to contact us.</p>
        </td>
    </tr>
</table>
@endsection