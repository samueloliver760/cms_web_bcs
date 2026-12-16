<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    <title>@yield('title')</title>
    <link rel="icon"
        href="https://bcs-web-event.s3.ap-southeast-2.amazonaws.com/unpar_scholarship/logo_bcs_yhkafw.png">
    <link rel="stylesheet" type="text/css" href="{{ asset('css/app.css') }}">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://code.jquery.com/jquery-1.9.1.min.js"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/2.0.1/css/toastr.css" rel="stylesheet" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/2.0.1/js/toastr.js"></script>

    <style>
        @font-face {
            font-family: 'Open Sans';
        }

        :root {
            --background: #D2D6DF;
        }

        html,
        body {
            width: 100%;
            height: 100%;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Open Sans', Arial, sans-serif;
        }

        .login-page {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background-position: center;
            background-repeat: no-repeat;

            padding: 20px;
            box-sizing: border-box;
        }

        .login-container {
            width: 100%;
            max-width: 450px;
        }

        .login-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .login-header img {
            width: 100px;
            height: 100px;
            object-fit: contain;
            margin-bottom: 15px;
        }

        .login-header h2 {
            margin: 0;
            font-size: 28px;
            font-weight: 700;
        }

        .login-header p {
            margin-top: 8px;
            color: #777;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            text-align: left;
        }

        .form-control {
            width: 100%;
            height: 46px;
            padding: 10px 14px;

            box-sizing: border-box;

            border: 1px solid #d0d5dd;
            border-radius: 8px;

            font-size: 14px;
            outline: none;
        }

        .form-control:focus {
            border-color: #dc3545;
            box-shadow: 0 0 0 3px rgba(220, 53, 69, 0.1);
        }

        .forgot-password {
            text-align: right;
            margin-top: -8px;
            margin-bottom: 20px;
        }

        .login-button {
            width: 100%;
            height: 46px;

            border: none;
            border-radius: 8px;

            background: #dc3545;
            color: white;

            font-size: 16px;
            font-weight: 600;

            cursor: pointer;
        }

        .login-button:hover {
            background: #c82333;
        }

        .swal2-popup {
            font-size: 1.6rem !important;
        }

        .text {
            border: 2px solid black;
            border-radius: 7px;
            display: flex;
            align-items: center;
            background: white;
        }
    </style>
</head>

<body class="login-page">

    <div class="login-container">

        <div class="login-card">

            @yield('content')

        </div>

    </div>

    <script src="{{ asset('js/patternfly.js') }}"></script>

    @yield('script')

</body>

</html>
