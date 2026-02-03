<!-- <html>
<head>
  <style>
    @page { margin: 250px 10px 10px 10px;}
    #header { position: fixed; top: -240px;}
    #footer { position: fixed; bottom:1px;font-size: 10px;}
    #footer .page:after { contet: counter(page, upper-roman); }
  </style>
      <style>
        @page { margin: 250px 30px 10px 30px; } /* Adjusted left margin from 10px to 30px */
        #header { position: fixed; top: -240px; }
        #footer { position: fixed; bottom: 1px; font-size: 10px; }
        #footer .page:after { content: counter(page, upper-roman); }
        body {
            font-family: Arial, sans-serif;
        }
        .header, .footer {
            text-align: center;
        }
        .content {
            margin-top: 50px;
        }
        .logo {
            width: 100px;
        }
        .signature {
            width: 150px;
            margin-top: 50px;
        }
    </style>
<body>
  <div id="header" style="border: 0px solid #FF0000;">
     <img src="{{$invitationbanner}}"/>
  </div>
  <div id="content" style="border: 0px solid #000;width:100%; font-family:Arial;">
    <p style="margin-left:5px;margin-right:5px;width:20%;border-right:2px solid #848cf8;float: left;font-size:10px;font-family:Arial;text-align: left;">
         </p>
    <div style="float: left;width:98%;line-height: 25px;border: 0px solid #000;">
    <p>{{$currentDate}}</p>
	<p style="width:100%;line-height: 25px;border: 0px solid #000;text-align:center;font-size:16px;"><strong>INVITATION LETTER</strong></p>
	<p style="text-align:justify;font-size:14px;width:100%;line-height: 5px;">To,</p>
	<p style="text-align:justify;font-size:14px;width:100%;line-height: 5px;"><strong>{{$abstract->user->title}} {{$abstract->user->first_name}} {{$abstract->user->last_name}},</strong></p>
	<p style="text-align:justify;font-size:14px;width:100%;line-height: 5px;">{{$abstract->user->affiliation}}, {{$abstract->user->country}}</p>
	<p style="text-align:justify;font-size:14px;width:100%;line-height: 5px;">E-mail: &nbsp;{{$abstract->user->email}}</p><br/>
	<p style="text-align:justify;font-size:14px;width:100%;line-height: 5px;">Dear&nbsp;<strong>{{$abstract->user->title}} {{$abstract->user->last_name}}</strong>,</p>
	<p style="text-align:justify;font-size:14px;width:100%;line-height: 25px;border: 0px solid #000;">The {{$abstract->event->name}} (<a href="www.advancedmaterialscongress.org/europe">www.advancedmaterialscongress.org/europe</a>) is an annual assembly organized by the International Association of Advanced Materials in Stockholm, Sweden during 26-28 August 2024. This congress intends to provide an opportunity to promote intensive discussions and collaborations among participants to enhance and widen the knowledge of advanced materials science, engineering & technology and to surge innovation and responsiveness for the technological needs towards advancements of materials to sustainable and greener world.</p>
	<p style="text-align:justify;font-size:14px;width:100%;line-height: 25px;border: 0px solid #000;">We are pleased to accept your abstract and invite you to join us in this important international event to contribute your own expertise and present <strong>{{ $abstract->mode->title }}</strong> on your submitted work entitled, ‘<strong>{{ $abstract->abstract_title }}</strong>’. Your abstract is also going to be published in the Congress Proceedings Book with ISBN number. All attendees must register for the congress and pay the appropriate registration fee on due date. Organizer does not provide financial support for travel, accommodation, or other costs.</p>
	<p style="text-align:justify;font-size:14px;width:100%;line-height: 25px;border: 0px solid #000;">If it is required for you to get a travel visa to attend this congress, please use this letter as an official invitation. Thank you for your interest in participating in this assembly. We look forward to welcoming you in the Congress.</p>
	<p style="text-align:justify;font-size:14px;width:100%;line-height: 25px;border: 0px solid #000;">Yours sincerely</p>
	<p style="text-align:left;font-size:10px;width:100%;line-height: 25px;border: 0px solid #000;"><span style="text-align:left;width:100%;border: 0px solid #000;"><img src="{{$signaturePath}}" width="100"/></p>
	<p style="text-align:left;font-size:14px;width:100%;line-height:12px;"><strong>(Dr. Ashutosh Tiwari)</strong><br/>Secretary General<br/>International Association of Advanced Materials<br/>E-mail: <a href="mailto:secretarygeneral@iaamonline.org">secretarygeneral@iaamonline.org</a><br/>URL: <a href="https://www.iaamonline.org/secretary-general/" target="_blank">www.iaamonline.org/secretary-general</a></p>
   </div>
 </div>
 <div id="footer" style="text-align:center;border-top:2px solid #848cf8;">
	 <p style="margin-top:0; font-family:Arial;font-size:15px; margin-bottom:2px;text-align:center;"><strong>International Association of Advanced Materials (Org. nr. 802503-6784)</strong><br/>Gammalkilsvägen 18, Ulrika 59053, Sweden.  URL: <a style="text-decoration:underline" href="http://www.iaamonline.org" target="_blank">www.iaamonline.org</a></br>Tel: (+46) 1313-2424, E-mail: <a style="text-decoration:underline" href="mailto:contact@iaamonline.org">contact@iaamonline.org</a></p>
 </div>
</body>
</html> -->

<!-- <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Letter</title>
    <style>
        @page { margin: 250px 10px 10px 10px; } /* Adjusted left margin from 10px to 30px */
        #header { position: fixed; top: -240px; }
        #footer { position: fixed; bottom: 1px; font-size: 10px; }
        #footer .page:after { content: counter(page, upper-roman); }
    </style>
</head>
<body>
    <div id="header" style="border: 0px solid #FF0000;">
        <img src="{{ $invitationbanner }}" alt="Invitation Banner"/>
    </div>
    <div id="content" style="border: 0px solid #000; width: 100%; font-family: Arial;">
        <div style="float: left; width: 98%; line-height: 25px; border: 0px solid #000;">
            <p>{{ $currentDate }}</p>
            <p style="width: 100%; line-height: 25px; border: 0px solid #000; text-align: center; font-size: 16px;"><strong>INVITATION LETTER</strong></p>
            <p style="text-align: justify; font-size: 14px; width: 100%; line-height: 5px;">To,</p>
            <p style="text-align: justify; font-size: 14px; width: 100%; line-height: 5px;"><strong>{{ $abstract->user->title }} {{ $abstract->user->first_name }} {{ $abstract->user->last_name }},</strong></p>
            <p style="text-align: justify; font-size: 14px; width: 100%; line-height: 5px;">{{ $abstract->user->affiliation }}, {{ $abstract->user->country }}</p>
            <p style="text-align: justify; font-size: 14px; width: 100%; line-height: 5px;">E-mail: {{ $abstract->user->email }}</p><br/>
            <p style="text-align: justify; font-size: 14px; width: 100%; line-height: 5px;">Dear <strong>{{ $abstract->user->title }} {{ $abstract->user->last_name }}</strong>,</p>
            <p style="text-align: justify; font-size: 14px; width: 100%; line-height: 25px; border: 0px solid #000;">
                The {{ $abstract->event->name }} (<a href="www.advancedmaterialscongress.org/europe">www.advancedmaterialscongress.org/europe</a>) is an annual assembly organized by the International Association of Advanced Materials in Stockholm, Sweden during 26-28 August 2024. This congress intends to provide an opportunity to promote intensive discussions and collaborations among participants to enhance and widen the knowledge of advanced materials science, engineering & technology and to surge innovation and responsiveness for the technological needs towards advancements of materials to sustainable and greener world.
            </p>
            <p style="text-align: justify; font-size: 14px; width: 100%; line-height: 25px; border: 0px solid #000;">
                We are pleased to accept your abstract and invite you to join us in this important international event to contribute your own expertise and present <strong>{{ $abstract->mode->title }}</strong> on your submitted work entitled, ‘<strong>{{ $abstract->abstract_title }}</strong>’. Your abstract is also going to be published in the Congress Proceedings Book with ISBN number. All attendees must register for the congress and pay the appropriate registration fee on due date. Organizer does not provide financial support for travel, accommodation, or other costs.
            </p>
            <p style="text-align: justify; font-size: 14px; width: 100%; line-height: 25px; border: 0px solid #000;">
                If it is required for you to get a travel visa to attend this congress, please use this letter as an official invitation. Thank you for your interest in participating in this assembly. We look forward to welcoming you in the Congress.
            </p>
            <p style="text-align: justify; font-size: 14px; width: 100%; line-height: 25px; border: 0px solid #000;">Yours sincerely</p>
            <p style="text-align: left; font-size: 10px; width: 100%; line-height: 25px; border: 0px solid #000;">
                <img src="{{ $signaturePath }}" width="100" alt="Signature"/>
            </p>
            <p style="text-align: left; font-size: 14px; width: 100%; line-height: 12px;">
                <strong>(Dr. Ashutosh Tiwari)</strong><br/>
                Secretary General<br/>
                International Association of Advanced Materials<br/>
                E-mail: <a href="mailto:secretarygeneral@iaamonline.org">secretarygeneral@iaamonline.org</a><br/>
                URL: <a href="https://www.iaamonline.org/secretary-general/" target="_blank">www.iaamonline.org/secretary-general</a>
            </p>
        </div>
    </div>
    <div id="footer" style="text-align: center; border-top: 2px solid #848cf8;">
        <p style="margin-top: 0; font-family: Arial; font-size: 15px; margin-bottom: 2px; text-align: center;">
            <strong>International Association of Advanced Materials (Org. nr. 802503-6784)</strong><br/>
            Gammalkilsvägen 18, Ulrika 59053, Sweden.<br/>
            URL: <a style="text-decoration: underline;" href="http://www.iaamonline.org" target="_blank">www.iaamonline.org</a><br/>
            Tel: (+46) 1313-2424, E-mail: <a style="text-decoration: underline;" href="mailto:contact@iaamonline.org">contact@iaamonline.org</a>
        </p>
    </div>
</body>
</html> -->


<!-- resources/views/pdf/letter.blade.php -->

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Letter</title>
    <style>
        @page { 
            margin: 250px 30px 60px 30px; 
        }
        #header { 
            position: fixed; 
            top: -240px; 
            width: 100%;
            text-align: center;
        }
        #footer { 
            position: fixed; 
            bottom: -30px; 
            width: 100%; 
            text-align: center; 
            font-size: 10px; 
            border-top: 2px solid #848cf8;
            padding-top: 5px;
        }
        #footer .page:after { 
            content: counter(page, upper-roman); 
        }
        body {
            font-family: Arial, sans-serif;
        }
        .header, .footer {
            text-align: center;
        }
        .content {
            margin-top: 50px;
        }
    </style>
</head>
<body>
    <div id="header">
        <img src="{{ $invitationbanner }}" alt="Invitation Banner"/>
    </div>
    <div id="content" style="width: 100%;">
        <div style="margin-left: 5px; margin-right: 5px;">
            <p>{{ $currentDate }}</p>
            <p style="width: 100%; line-height: 25px; border: 0px solid #000; text-align: center; font-size: 16px;"><strong>INVITATION LETTER</strong></p>
            <p style="text-align: justify; font-size: 14px; width: 100%; line-height: 5px;">To,</p>
            <p style="text-align: justify; font-size: 14px; width: 100%; line-height: 5px;"><strong>{{ $abstract->user->title }} {{ $abstract->user->first_name }} {{ $abstract->user->last_name }},</strong></p>
            {{-- <p style="text-align: justify; font-size: 14px; width: 100%; line-height: 5px;">{{ $abstract->user->affiliation }}, {{ $user->country->name }}</p> --}}
            <p style="text-align: justify; font-size: 14px; width: 100%; line-height: 5px;">E-mail: {{ $abstract->user->email }}</p><br/>
            <p style="text-align: justify; font-size: 14px; width: 100%; line-height: 5px;">Dear <strong>{{ $abstract->user->title }} {{ $abstract->user->last_name }}</strong>,</p>
            <p style="text-align: justify; font-size: 14px;">
                The {{ $abstract->event->name }} (<a href="{{$abstract->event->url}}">{{$abstract->event->url}}</a>) is an annual assembly organized by the International Association of Advanced Materials in Stockholm, Sweden during {{$abstract->event->eventdate}}. This congress intends to provide an opportunity to promote intensive discussions and collaborations among participants to enhance and widen the knowledge of advanced materials science, engineering & technology and to surge innovation and responsiveness for the technological needs towards advancements of materials to sustainable and greener world.
            </p>
            <p style="text-align: justify; font-size: 14px;">
                We are pleased to accept your abstract and invite you to join us in this important international event to contribute your own expertise and present <strong>{{ $abstract->status->name}}</strong> on your submitted work entitled, '<strong>{{ $abstract->abstract_title }}</strong>'. Your abstract is also going to be published in the Congress Proceedings Book with ISBN number. All attendees must register for the congress and pay the appropriate registration fee on due date. Organizer does not provide financial support for travel, accommodation, or other costs.
            </p>
            <p style="text-align: justify; font-size: 14px;">
                If it is required for you to get a travel visa to attend this congress, please use this letter as an official invitation. Thank you for your interest in participating in this assembly. We look forward to welcoming you in the Congress.
            </p>
            <p style="text-align: justify; font-size: 14px;">Yours sincerely</p>
            <p style="text-align: left; font-size: 10px;">
                <img src="{{ $signaturePath }}" alt="Signature" width="100" alt="Signature"/>
            </p>
            <p style="text-align: left; font-size: 14px;">
                <strong>(Dr. Ashutosh Tiwari)</strong><br/>
                Secretary General<br/>
                International Association of Advanced Materials<br/>
                E-mail: <a href="mailto:secretarygeneral@iaamonline.org">secretarygeneral@iaamonline.org</a><br/>
                URL: <a href="https://www.iaamonline.org/secretary-general/" target="_blank">www.iaamonline.org/secretary-general</a>
            </p>
        </div>
    </div>
    <div id="footer">
        <p style="margin-top: 0; font-size: 14px; margin-bottom: 2px; text-align: center;">
            <strong>International Association of Advanced Materials (Org. nr. 802503-6784)</strong><br/>
            Gammalkilsvagen 18, Ulrika 59053, Sweden.<br/>
            URL: <a style="text-decoration: underline;" href="http://www.iaamonline.org" target="_blank">www.iaamonline.org</a><br/>
            Tel: (+46) 1313-2424, E-mail: <a style="text-decoration: underline;" href="mailto:contact@iaamonline.org">contact@iaamonline.org</a>
        </p>
    </div>
</body>
</html>
