<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>login</title>
  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome -->
  <link href="{{ asset('css/plugins/fontawesome-free/css/all.min.css') }}" rel="stylesheet">  
  <link href="{{ asset('css/plugins/icheck-bootstrap/icheck-bootstrap.min.css') }}" rel="stylesheet">  
  <link href="{{ asset('css/adminlte.min.css') }}" rel="stylesheet">  
  <!-- <link rel="icon" href="https://www.iaamonline.org/image/setting/1586513802logoBlue.svg?v=2" /> -->
  <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('img/favicon-32x32.png')}}">
</head>
<body class="hold-transition login-page">
    
        <main class="py-4">
            @yield('content')
        </main>
        
<script src="{{ asset('js/plugins/jquery/jquery.min.js') }}"></script>
<script src="{{ asset('js/plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('js/adminlte.min.js') }}"></script>
</body>
</html>
