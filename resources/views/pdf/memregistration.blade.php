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
            <span style="font-size: 24px;">Invoice</span><br /><br />
            Org. nr. 802503-6784 <br />
            VAT nr. SE559167388301 <br />
            Date: {{$currentDate}} <br />
            Invoice nr. {{$registration->registernumber}}<br />
            <strong>Due Date: {{$dateAfterFiveDays}} </strong>
        </div>

    </div>
    <div id="content" style="width:100%;border:0px solid #000000;">
        <div
            style="margin-top:5px;display: inline-block;border: 0px solid #000000;color:#000;font-size: 15px;font-family:Arial;text-align: left;line-height:20px;">
            <span style="font-size:20px;">Invoice Number</span> <br /><span
                style="font-size:20px;"><strong>{{$registration->registernumber}}</strong></span><br /><br />
            <span
                style="margin-left:20px;font-size:15px;font-family:Arial;text-align: left;color: #000;margin: 2px;">BILL
                TO</span><br />
            <strong>{{ $registration->title }} {{ $registration->firstname }}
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
        @if ($registration->invoice_type === 1)
        <p style="line-height:25px;margin-top:10px;">
            <span
                style="margin-left:10px;">• Please include the invoice number/registration number in your bank transfer
                message if applicable.<span><br /><span style="margin-left:10px;">• We accept payments through Wire
                        transfer, Credit card and PayPal.</strong></span><br /><span style="margin-left:10px;">• <i>Wire
                            Transfer Instructions</i>: Bank Account Name: <strong> VBRI Sverige AB</strong>, VAT nr.
                        SE556988378701, Bank Name: <strong>Nordea Bank AB</strong>, Bank Address: <strong>Kungsgatan 20,
                            58102, Linkoping, Sweden</strong>, Account Number (IBAN): <strong> SE97 9500 0099 6026 0733
                            3628</strong>, Swift Code (BICkod): <strong>NDEASESS</strong></span><br /><span
                        style="margin-left:10px;">• <i>PayPal Instructions</i>: Our PayPal recipient email address is <a
                            style="text-decoration:underline"
                            href="mailto:contact@vbripress.com">contact@vbripress.com</a> </span></p>
        @elseif ($registration->invoice_type === 2)
        <p style="line-height:25px;margin-top:10px;">Thank you for your registration! <br />We accept payments through
            Wire transfer, Online payment by Credit & Debit card and PayPal. Please include the invoice number in your
            bank transfer and online payment message as applicable.</br>
            <span style="margin-left:10px;">Wire Transfer Instructions: Bank Account Name: <strong>International
                            Association of Advanced Materials</strong>, Bank Name:<strong> Nordea Bank AB</strong>, Bank
                        Address: <strong>Kungsgatan 20, 58102, Linkoping, Sweden</strong>, Account Number
                        (IBAN):<strong> SE789500 0099604208192288</strong>, Swift Code (BICkod):
                        <strong>NDEASESS</strong><br />
                        <span style="margin-left:10px;"><strong>Online Payment:</strong> The payment gateway weblink is <a
                            href="https://gateway.iaamonline.org/">https://gateway.iaamonline.org/</a>. We accept online payment
                        by Credit & Debit cards.</span></br>
                        <span style="margin-left:10px;"><i>PayPal Instructions</i>: Our PayPal recipient email address is
                        <a style="text-decoration:underline"
                            href="mailto:contact@iaamonline.org">contact@iaamonline.org</a> </span>
        </p>
        @endif
        <p>&nbsp;</p>
        <p style="font-size: 15px;font-family:Arial;text-align: center;line-height:18px;font-style: italic;">This is a
            Computer-Generated Invoice.<br />If you have any questions about this invoice, please contact us.</p>
    </div>

    <div id="footer" style="text-align:center;margin-bottom:20px;">
        @if ($registration->invoice_type === 1)
        <p style="font-family:Arial;font-size:15px;  margin-bottom:2px;text-align:center;">
            VBRI Sverige AB (Org. nr. 556988-3787), Gammalkilsvägen 18, Ulrika 59053, Sweden <br /> Tel: (+46)
            1331-2424, E-mail: <a style="text-decoration:underline"
                href="mailto:communication@advancedmaterialscongress.org">communication@advancedmaterialscongress.org</a>,
            URL: <a style="text-decoration:underline" href="www.vbrigroup.com" target="_blank">www.vbrigroup.com</a></p>
        @elseif ($registration->invoice_type === 2)
        <p style="font-family:Arial;font-size:15px;  margin-bottom:2px;text-align:center;">
            <span><strong>International Association of Advanced Materials</strong></span><br>Gammalkilsvägen 18, Ulrika
            59053, Sweden <br /> Tel: (+46) 1331-2424, E-mail: <a style="text-decoration:underline"
                href="mailto:contact@iaamonline.org">contact@iaamonline.org</a>, URL: <a
                style="text-decoration:underline" href="www.iaamonline.org" target="_blank">www.iaamonline.org</a></p>
        @endif
    </div>
</body>

</html>