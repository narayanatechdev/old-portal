<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $page->title }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet">
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
    <link rel="icon" href="https://www.iaamonline.org/image/setting/1586513802logoBlue.svg?v=2" />
</head>
<body>
    <main id="main">
        <section style="padding:0px;">
            <div class="container mt-5">
                {!! $page->content !!}
            </div>
        </section>
    </main>
    <footer class="container mt-5">
    <div class="footer-container">
        <div class="footer-links">
            <a href="https://www.iaamonline.org/" target="_blank">Home</a> · 
            <a href="https://www.iaamonline.org/about-iaam" target="_blank">About Us</a> · 
            <a href="https://www.iaamonline.org/privacy-policy" target="_blank">Privacy Policy</a> · 
            <a href="https://www.iaamonline.org/terms-conditions" target="_blank">Terms and Conditions</a> · 
            <a href="https://www.iaamonline.org/contact-us" target="_blank">Contact Us</a> · 
        </div>
    </div>
    <div class="footer-copyright">
        <p>Copyright © 2024 <a href="#">International Association of Advanced Materials (IAAM)</a>. All rights reserved, including those for text and data mining, AI training, and similar technologies.</p>
    </div>
</footer>
</body>
</html>