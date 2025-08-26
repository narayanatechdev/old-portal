<!DOCTYPE html>
<html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Warning and Confirmation</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/css/bootstrap.min.css" rel="stylesheet">
    </head>

    <body>
        <div class="vh-100 d-flex justify-content-center align-items-center">
            <div>
                <div class="mb-4 text-center">
                    <!-- Warning Icon -->
                    <svg xmlns="http://www.w3.org/2000/svg" class="text-warning" width="75" height="75"
                        fill="currentColor" class="bi bi-exclamation-triangle-fill" viewBox="0 0 16 16">
                        <path
                            d="M8 0a8 8 0 1 0 0 16A8 8 0 0 0 8 0zm.89 4.88c-.22 0-.44.07-.63.19-.19.12-.34.29-.43.49-.09.2-.12.43-.1.65l.25 4.69c.02.38.33.67.7.67.37 0 .68-.29.7-.67l.25-4.69c.02-.22-.02-.45-.1-.65-.09-.2-.24-.37-.43-.49-.19-.12-.41-.19-.63-.19zm.08 9.52c-.19 0-.37-.07-.52-.2-.14-.13-.23-.31-.23-.51s.09-.38.23-.51c.15-.13.33-.2.52-.2.19 0 .37.07.52.2.14.13.23.31.23.51s-.09.38-.23.51c-.15.13-.33.2-.52.2z" />
                    </svg>
                </div>
                <div class="row">
                    <div class="mb-4 text-center">
                        @if (session('warning'))
                            <div class="alert alert-warning">
                                {{ session('warning') }}
                            </div>
                        @endif
                    </div>   
                </div> 
                <div class="text-center">
                    <h1>Warning!</h1>
                    <p class="warning-message">
                    You have already submitted an abstract for this {{$name}}. If you wish to submit again, please click the <a href="{{$resubmiturl}}">Re-Submit</a></p>
                    <p><strong>Previous Registration Number: {{$registernumber}}</strong></p>
                    <a href="{{$url}}" target="_blank"><button class="btn btn-warning">Go Back</button></a>
                </div>
            </div>
        </div>
    </body>
</html>
