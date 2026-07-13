<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ProjexaCon - Sign Up</title>
    <link href="{{ asset('assets/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <style>
        html,
        body {
            min-height: 100%;
        }

        body {
            margin: 0;
            background:
                linear-gradient(135deg, rgba(17, 24, 39, 0.96) 0%, rgba(31, 60, 136, 0.92) 58%, rgba(15, 23, 42, 0.98) 100%),
                #111827;
            color: #1f2937;
            font-family: Arial, Helvetica, sans-serif;
        }

        .signup-page {
            min-height: 100vh;
            display: table;
            width: 100%;
            padding: 24px 15px;
        }

        .signup-page-inner {
            display: table-cell;
            vertical-align: middle;
        }

        .signup-panel {
            width: 100%;
            max-width: 450px;
            margin: 0 auto;
            background: #ffffff;
            border: 0;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 22px 55px rgba(15, 23, 42, 0.34);
        }

        .signup-panel .panel-body {
            padding: 28px 38px 26px;
        }

        .brand-block {
            text-align: center;
            margin-bottom: 22px;
        }

        .brand-mark {
            display: inline-block;
            width: 52px;
            height: 52px;
            margin-bottom: 12px;
            border-radius: 10px;
            background: linear-gradient(135deg, #1f3c88 0%, #3b82f6 100%);
            color: #ffffff;
            font-size: 25px;
            font-weight: 700;
            line-height: 52px;
            text-align: center;
            box-shadow: 0 10px 24px rgba(31, 60, 136, 0.28);
        }

        .brand-title {
            margin: 0;
            color: #111827;
            font-size: 30px;
            font-weight: 600;
            line-height: 1.2;
            letter-spacing: 0.2px;
        }

        .brand-tagline {
            margin: 6px 0 0;
            color: #7b8796;
            font-size: 11px;
            font-weight: 400;
            letter-spacing: 0.35px;
            text-transform: uppercase;
        }

        .signup-panel label {
            color: #374151;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .signup-panel .form-group {
            margin-bottom: 16px;
        }

        .signup-panel .form-control {
            height: 44px;
            background-color: #f8fafc;
            border: 1px solid #d6dde8;
            border-radius: 6px;
            box-shadow: none;
            color: #111827;
            font-size: 14px;
            padding: 10px 13px;
            transition: border-color 0.22s ease, box-shadow 0.22s ease, background-color 0.22s ease;
        }

        .signup-panel .form-control:focus {
            background-color: #fbfdff;
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.16);
        }

        .signup-panel .checkbox {
            margin-top: 2px;
            margin-bottom: 18px;
        }

        .signup-panel .checkbox label {
            color: #5f6b7a;
            font-size: 13px;
            font-weight: 400;
        }

        .signup-panel .alert {
            border-radius: 6px;
            font-size: 13px;
            padding: 11px 13px;
            margin-bottom: 20px;
        }

        .signup-panel .alert ul {
            margin-bottom: 0;
            padding-left: 18px;
        }

        .btn-register {
            height: 44px;
            background: #1f3c88;
            border: 1px solid #1f3c88;
            border-radius: 6px;
            color: #ffffff;
            font-size: 14px;
            font-weight: 600;
            letter-spacing: 0.2px;
            transition: background 0.24s ease, border-color 0.24s ease, box-shadow 0.24s ease, transform 0.24s ease;
        }

        .btn-register:hover,
        .btn-register:focus {
            background: #163272;
            border-color: #163272;
            color: #ffffff;
            box-shadow: 0 9px 18px rgba(31, 60, 136, 0.22);
            transform: translateY(-2px);
        }

        .signup-divider {
            margin: 20px 0 16px;
            border-top: 1px solid #edf1f6;
        }

        .auth-link-text {
            margin: 0;
            color: #5f6b7a;
            font-size: 13px;
            line-height: 1.5;
        }

        .auth-link-text a {
            color: #1f3c88;
            font-weight: 600;
            transition: color 0.2s ease;
        }

        .auth-link-text a:hover,
        .auth-link-text a:focus {
            color: #163272;
            text-decoration: none;
        }

        .signup-note {
            margin: 18px 0 0;
            color: #8a95a5;
            font-size: 12px;
            line-height: 1.5;
            text-align: center;
        }

        @media (max-width: 480px) {
            .signup-page {
                padding: 18px 12px;
            }

            .signup-panel .panel-body {
                padding: 24px 22px 22px;
            }

            .brand-mark {
                width: 46px;
                height: 46px;
                line-height: 46px;
                font-size: 22px;
            }

            .brand-title {
                font-size: 26px;
            }
        }
    </style>
</head>

<body>
    <div class="signup-page">
        <div class="signup-page-inner">
            <div class="panel panel-default signup-panel">
                <div class="panel-body">
                    <div class="brand-block">
                        <span class="brand-mark">P</span>
                        <h1 class="brand-title">ProjexaCon</h1>
                        <p class="brand-tagline">Smart Construction CRM</p>
                    </div>

                    <form action="{{ url('/signup') }}" method="POST">
                        @csrf

                        @if($errors->any())
                        <div class="alert alert-danger">
                            <ul>
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                        @endif

                        <div class="form-group">
                            <label>Full Name</label>
                            <input type="text" name="name" class="form-control" placeholder="Enter your name" required value="{{ old('name') }}">
                        </div>
                        <div class="form-group">
                            <label>Email Address</label>
                            <input type="email" name="email" class="form-control" placeholder="Enter email" required value="{{ old('email') }}">
                        </div>
                        <div class="form-group">
                            <label>Password</label>
                            <input type="password" name="password" class="form-control" id="password" placeholder="Enter password" required>
                        </div>
                        <div class="form-group">
                            <label>Confirm Password</label>
                            <input type="password" name="password_confirmation" class="form-control" id="password_confirmation" placeholder="Confirm password" required>
                        </div>
                        <div class="checkbox">
                            <label>
                                <input type="checkbox" onclick="togglePassword()"> Show Password
                            </label>
                        </div>
                        <button type="submit" class="btn btn-primary btn-register btn-block">
                            Register
                        </button>
                        <hr class="signup-divider">
                        <div class="text-center">
                            <p class="auth-link-text">Already have an account? <a href="{{ url('/') }}">Login</a></p>
                        </div>
                        <p class="signup-note">
                            Project management, billing, handover, and client coordination in one workspace.
                        </p>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        function togglePassword() {
            var password = document.getElementById("password");
            var passwordConfirmation = document.getElementById("password_confirmation");
            var nextType = password.type === "password" ? "text" : "password";

            password.type = nextType;
            passwordConfirmation.type = nextType;
        }
    </script>
    <script src="https://code.jquery.com/jquery-1.11.3.min.js"></script>
    <script src="{{ asset('assets/bootstrap/js/bootstrap.min.js') }}"></script>
</body>

</html>
