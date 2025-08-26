<html>

<head>
    <style>
    @page {
        margin: 5px 5px 5px 5px;
    }

    #header {
        position: fixed;
        width: 100%;
    }

    #footer {
        position: fixed;
        bottom: -10px;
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

    .header,
    .footer {
        text-align: center;
    }

    #content {
        margin-top: 155px;
    }
    </style>
</head>

<body style="padding:5px;;font-family:Arial;">
    <div id="header">
        <div
            style="line-height:20px;font-size: 15px;font-family:Arial;text-align: left;float: left;display: inline-block;border: 0px solid #000000;">
            <img src="{{ $invitationbanner }}" height="150" />
           
        </div>
        <div style="padding-right:10px;line-height:20px;font-size: 15px;font-family:Arial;text-align: right;float: right;display: inline-block;border: 0px solid #000000;">
            <span style="font-size: 24px;">Receipt</span><br /><br />
            Org. nr. 802503-6784 <br />
            Date: {{$currentDate}} <br />
            Receipt nr. {{$registration->registernumber}}<br />
        </div>

    </div>
    <div id="content" style="width:100%;border:0px solid #000000;">
        <div
            style="margin-top:5px;display: inline-block;border: 0px solid #000000;color:#000;font-size: 15px;font-family:Arial;text-align: left;line-height:20px;">
            <span style="font-size:20px;">Receipt Number</span> <br /><span
                style="font-size:20px;"><strong>{{$registration->registernumber}}</strong></span><br /><br />
            <span
                style="margin-left:20px;font-size:15px;font-family:Arial;text-align: left;color: #000;margin: 2px;">BILL
                TO</span><br />
            <strong>{{ $registration->title }} {{ $registration->firstname  }}
                {{ $registration->lastname }},</strong><br />
            {{ $registration->affiliation }}, {{$registration->country }} <br />
            E-mail: <a style="text-decoration:underline"
                href="mailto:{{ $registration->email }}">{{ $registration->email }}</a><br />
        </div>
        <table
            style="width:100%;margin-top:5px;border: 0px solid black;background-color: transparent;border-spacing: 0;border-collapse: collapse;">
            <tr style="background-color:#999;">
                <td colspan="2" style="padding:5px;"><span
                        style="color:#fff;font-size:20px;"><strong>Descriptions</strong></span></td>
                <td style="text-align:right;padding:5px;"><span
                        style="color:#fff;font-size:20px;"><strong>Amount</strong></span></td>
            </tr>
            <tr>
                <td colspan="2" style="text-align:left;padding:5px;width:50px;">IAAM {{ optional($registration->membershipstatus)->name ?? 'No Status' }} Fee</td>
                <td style="text-align:right;margin-right:5px;padding:10px;">
                   
                    {{ number_format($registration->reg_price, 2, '.', '') }}
                </td>
            </tr>
           
            <tr style="background-color:#ccc;">
                <td colspan="2" style="padding:10px;text-align:left;font-size:20px;"><span><strong>Total
                            Payment</strong></span></td>
                <td style="text-align:right;font-size:20px;padding:10px;"><strong>
                        {{ $registration->currency_type === 'EUR' ? '€' : ($registration->currency_type === 'USD' ? '$' : '₹') }}
                        {{ number_format($registration->total_price,2, '.', '') }}</strong></td>
            </tr>
        </table>
       
        <p>&nbsp;</p>
        <p style="font-size: 15px;font-family:Arial;text-align: center;line-height:18px;font-style: italic;">Thank you very much for your payment!</p>
    </div>

 
</body>

</html>