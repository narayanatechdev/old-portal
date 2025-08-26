<!DOCTYPE html PUBLIC "-//W3C//DTD HTML 4.01//EN">
<html>

<head>
    <title>IAAM Delegates Portal</title>
</head>

<body>
    <div align="left">
        <!-- Website Logo Start -->

        @include('emails.header')
        <!-- Email Body Start -->
        <div style="border:0px solid #e75c17;float: left;width:772px;">

            @yield('content')

            @include('emails.footermembership')
        </div>
        <!-- Email Body End -->
    </div>
</body>

</html>