@extends('layout.authenticate')
@section('title', 'Login')
@section('content')

    <style>
        .login-box-body {
            width: 100%;
            max-width: 450px;
            margin: 0 auto;
            padding: 40px;
            background: rgba(255, 255, 255, 0.95);
            border-radius: 12px;

            box-shadow:
                0 4px 10px rgba(0, 0, 0, 0.10),
                0 10px 30px rgba(0, 0, 0, 0.10);

            box-sizing: border-box;
        }

        .login-logo {
            text-align: center;
            margin-bottom: 20px;
        }

        .login-logo img {
            width: 120px;
            height: auto;
            object-fit: contain;
        }

        .login-title {
            text-align: center;
            font-size: 30px;
            font-weight: 700;
            margin: 0 0 30px 0;
        }

        .login-form-group {
            margin-bottom: 22px;
        }

        .login-form-group h3 {
            text-align: left;
            font-size: 16px;
            font-weight: 600;
            margin: 0 0 8px 0;
        }

        .login-input-wrapper {
            display: flex;
            align-items: center;

            width: 100%;
            height: 50px;

            background: #ffffff;
            border: 1px solid #ced4da;
            border-radius: 8px;

            box-sizing: border-box;

            transition: border-color 0.2s, box-shadow 0.2s;
        }

        .login-input-wrapper:focus-within {
            border-color: #dc3545;
            box-shadow: 0 0 0 3px rgba(220, 53, 69, 0.12);
        }

        .login-input {
            flex: 1;

            width: 100%;
            height: 100%;

            padding: 0 14px;

            border: none;
            outline: none;
            background: transparent;

            font-size: 15px;
            box-sizing: border-box;
        }

        .password-toggle {
            width: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            color: #777;
            padding: 0 10px;
        }

        .password-toggle:hover {
            color: #333;
        }

        .login-button {
            width: 100%;
            height: 50px;
            border: none;
            border-radius: 8px;
            background: #dc0000;
            color: white;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
            transition: background 0.2s, transform 0.1s;
        }

        .login-button:hover {
            background: #b90000;
        }

        .login-button:active {
            transform: translateY(1px);
        }

        @media (max-width: 576px) {
            .login-box-body {
                padding: 30px 25px;
            }

            .login-title {
                font-size: 26px;
            }
        }
    </style>


    <div class="login-box-body">

        <div class="login-logo">
            <img src="https://bcs-web-event.s3.ap-southeast-2.amazonaws.com/unpar_scholarship/logo_bcs_yhkafw.png"
                alt="BCS Logo" style="width: 100px; height: auto;">
        </div>

        <h2 class="login-title">
            Login
        </h2>

        @if ($errors->any())
            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    Swal.fire({
                        icon: 'error',
                        title: `{{ __('message.validation_error') }}`,
                        html: `
                        <div style="text-align: center;">
                            {!! implode('', $errors->all(':message <br>')) !!}
                        </div>
                    `
                    });
                });
            </script>
        @endif


        <form method="POST" action="">
            @csrf

            <div class="form-group">
                <label for="email" class="sr-only">Email</label>
                <div class="text">
                    <input type="text" name="user_email" id="user_email" class="form-control input-lg"
                        placeholder="Email" autocomplete="off" autofocus>
                </div>
            </div>

            <div class="form-group">
                <label for="user_password" class="sr-only">Password</label>
                <div class="text">
                    <input type="password" name="user_password" id="user_password" class="form-control input-lg"
                        placeholder="Password" style="border: none;">
                    <img src="https://bcs-web-event.s3.ap-southeast-2.amazonaws.com/others/eye-slash-solid.svg"
                        alt="Toggle Password Visibility" id="eyeicon" class="password-toggle">
                </div>

            </div>

            <div class="form-group">

                <button type="submit" class="login-button" id="btn_login">
                    Login
                </button>

            </div>

        </form>
    </div>

@endsection


@section('script')

    <script>
        const seepassword = document.querySelector("#eyeicon");
        const inputed_password = document.getElementById("user_password");

        seepassword.onclick = function() {

            if (inputed_password.type === "password") {

                inputed_password.type = "text";

                seepassword.src =
                    "https://bcs-web-event.s3.ap-southeast-2.amazonaws.com/others/eye-solid.svg";

                seepassword.alt = "Hide Password";

            } else {

                inputed_password.type = "password";

                seepassword.src =
                    "https://bcs-web-event.s3.ap-southeast-2.amazonaws.com/others/eye-slash-solid.svg";

                seepassword.alt = "Show Password";

            }

        };
    </script>

@endsection
@section('script')
    <script>
        let eyeicon = document.getElementById("eyeicon");
        let password = document.getElementById("user_password");
        eyeicon.onclick = function() {
            if (password.type == "password") {
                password.type = "text";
                eyeicon.className = "fa fa-eye-slash"
            } else {
                password.type = "password";
                eyeicon.className = "fa fa-eye"
            }
        }
    </script>
