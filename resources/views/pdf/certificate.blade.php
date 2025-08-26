<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <style>
        html, body {
            margin: 0;
            padding: 0;
            height: 100%;
            width: 100%;
        }
        .certificate-container {
            width: 846.75pt; /* Match custom width */
            height: 595.5pt; /* Match custom height */
            background: url('{{ public_path('img/certificate-background.png') }}') no-repeat center center;
            background-size: cover;
            position: relative;
            text-align: center;
            font-family: 'Times New Roman', Times, serif;
            position: absolute;
            top: 0;
            left: 0;
        }
        .logo {
            width: 100px;
            position: absolute;
            top: 20px;
            left: 50%;
            transform: translateX(-50%);
        }
        .certificate-title {
            font-size: 36px;
            font-weight: bold;
            margin-top: 120px;
        }
        .certificate-text {
            font-size: 18px;
            margin: 20px 0;
        }
        .footer {
            position: absolute;
            bottom: 50px;
            width: 100%;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <div class="certificate-container">
        <!-- <img src="{{ public_path('images/logo.png') }}" class="logo" alt="Logo"> -->
        <h1 class="certificate-title">Fellow of International Association of Advanced Materials</h1>
        <p class="certificate-text">This certifies that</p>
        <h2>{{ $name }}</h2>
        <p class="certificate-text">
            has been admitted as a<br>
            <strong>Fellow</strong><br>
            In recognition for contribution to<br>
            <strong>{{ $contribution }}</strong>
        </p>
        <p class="certificate-text">Entitlement to use the designatory letters “FIAAM”</p>
        <p class="footer">
            Date of Issue: {{ $issueDate }}<br>
            Place and Country: {{ $place }}<br>
            Certificate Number: {{ $certificateNumber }}
        </p>
    </div>
</body>
</html>
