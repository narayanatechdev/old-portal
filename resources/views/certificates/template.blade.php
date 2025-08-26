<!DOCTYPE html>
<html>
<head>
<style>
        @page {
            margin: 0;
        }

        html, body {
            margin: 0;
            padding: 0;
            width: 100%;
            height: 100%;
            font-family: 'Times New Roman', Times, serif;
        }

        body {
            background: url('{{ public_path("certificate-bg.jpg") }}') no-repeat center center;
            background-size: cover;
            font-family: 'Times New Roman', serif;
        }

        .content {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center; /* Vertical centering */
    height: 100%;
    padding: 0 100px;
    text-align: center;
    box-sizing: border-box;
}

        p {
    margin-top: 20px;
}

        .name {
    position: absolute;
    top: 290px;
    left: 50%;
    transform: translateX(-50%);
    font-size: 30px;
}

.affiliation {
    position: absolute;
    top: 350px;
    left: 50%;
    transform: translateX(-50%);
    font-size: 16px;
    font-style: italic;
}

.lecture{
    position: absolute;
    top: 380px;
    left: 50%;
    transform: translateX(-50%);
    font-size: 16px;
}
.on{
    position: absolute;
    top: 410px;
    left: 50%;
    transform: translateX(-50%);
    font-size: 16px;
    font-weight: bold;
}

.title{
    position: absolute;
    top: 440px;
    left: 50%;
    transform: translateX(-50%);
    font-size: 16px;
    font-weight: bold;
}

.in{
    position: absolute;
    top: 470px;
    left: 50%;
    transform: translateX(-50%);
    font-size: 16px;
    font-weight: bold;
}

.event{
    position: absolute;
    top: 500px;
    left: 50%;
    transform: translateX(-50%);
    font-size: 16px;
}

.date{
    position: absolute;
    top: 530px;
    left: 50%;
    transform: translateX(-50%);
    font-size: 16px;
}

.venue{
    position: absolute;
    top: 560px;
    left: 50%;
    transform: translateX(-50%);
    font-size: 16px; 
}

.address{
    position: absolute;
    top: 590px;
    left: 50%;
    transform: translateX(-50%);
    font-size:20px;
}

.eventDate{
    position: absolute;
    top: 842px;
    left: 22%;
    transform: translateX(-50%);
    font-size:14px;
}

.place{
    position: absolute;
    top: 872px;
    left: 24%;
    transform: translateX(-50%);
    font-size:16px;
}



/* Continue similarly for other blocks */

    </style>
</head>
<body>
<div class="content">
    <div class="name">{{ $name }}</div>
    <div class="affiliation">{{ $affiliationdata }}</div>
    <div class="lecture">Delivered <b>{{ $lectureType }}</b></div>
    <div class="on">on</div>
    <div class="title">"{{ $papertitle }}"</div>
    <div class="in">in the</div>
    <div class="event">{{ $eventName }},</div>
    <div class="date">{{ $eventDate }}</div>
    <div class="venue"><b>Onsite Venue</b></div>
    <div class="address">{{ $address }}</div>
    <div class="eventDate">{{ $eventDate }}</div>
    <div class="place">{{ $place }}</div>
</div>

</body>
</html>

