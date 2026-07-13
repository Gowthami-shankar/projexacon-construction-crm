<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ProjexaCon - Smart Construction CRM</title>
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

        .login-page {
            min-height: 100vh;
            display: table;
            width: 100%;
            padding: 24px 15px;
        }

        .login-page-inner {
            display: table-cell;
            vertical-align: middle;
        }

        .login-panel {
            width: 100%;
            max-width: 450px;
            margin: 0 auto;
            background: #ffffff;
            border: 0;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 22px 55px rgba(15, 23, 42, 0.34);
        }

        .login-panel .panel-body {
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

        .login-panel label {
            color: #374151;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .login-panel .form-group {
            margin-bottom: 16px;
        }

        .login-panel .form-control {
            height: 44px;
            border: 1px solid #d6dde8;
            border-radius: 6px;
            box-shadow: none;
            color: #111827;
            font-size: 14px;
            padding: 10px 13px;
            transition: border-color 0.22s ease, box-shadow 0.22s ease, background-color 0.22s ease;
        }

        .login-panel .form-control:focus {
            background-color: #fbfdff;
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.16);
        }

        .login-panel .checkbox {
            margin-top: 2px;
            margin-bottom: 18px;
        }

        .login-panel .checkbox label {
            color: #5f6b7a;
            font-size: 13px;
            font-weight: 400;
        }

        .login-panel .alert {
            border-radius: 6px;
            font-size: 13px;
            padding: 11px 13px;
            margin-bottom: 20px;
        }

        .login-panel .alert ul {
            margin-bottom: 0;
            padding-left: 18px;
        }

        .btn-login {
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

        .btn-login:hover,
        .btn-login:focus {
            background: #163272;
            border-color: #163272;
            color: #ffffff;
            box-shadow: 0 9px 18px rgba(31, 60, 136, 0.22);
            transform: translateY(-2px);
        }

        .btn-create {
            height: 42px;
            border-color: #d6dde8;
            border-radius: 6px;
            color: #1f3c88;
            font-size: 14px;
            font-weight: 600;
            line-height: 28px;
            transition: background 0.24s ease, border-color 0.24s ease, color 0.24s ease, box-shadow 0.24s ease, transform 0.24s ease;
        }

        .btn-create:hover,
        .btn-create:focus {
            background: #f4f7fb;
            border-color: #b9c6d8;
            color: #163272;
            box-shadow: 0 7px 16px rgba(15, 23, 42, 0.08);
            transform: translateY(-1px);
        }

        .login-divider {
            margin: 20px 0 16px;
            border-top: 1px solid #edf1f6;
        }

        .forgot-link {
            display: inline-block;
            color: #1f3c88;
            font-size: 13px;
            font-weight: 400;
            margin-top: 15px;
            transition: color 0.2s ease;
        }

        .forgot-link:hover,
        .forgot-link:focus {
            color: #163272;
            text-decoration: none;
        }

        .login-note {
            margin: 18px 0 0;
            color: #8a95a5;
            font-size: 12px;
            line-height: 1.5;
            text-align: center;
        }

        @media (max-width: 480px) {
            .login-page {
                padding: 18px 12px;
            }

            .login-panel .panel-body {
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
    <div class="login-page">
        <div class="login-page-inner">
            <div class="panel panel-default login-panel">
                <div class="panel-body">
                    <div class="brand-block">
                        <span class="brand-mark">P</span>
                        <h1 class="brand-title">ProjexaCon</h1>
                        <p class="brand-tagline">Smart Construction CRM</p>
                    </div>

                    <form action="{{ url('/login') }}" method="POST">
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
                            <label>Email Address</label>
                            <input type="email" name="email" class="form-control" placeholder="Enter email" required value="{{ old('email') }}">
                        </div>
                        <div class="form-group">
                            <label>Password</label>
                            <input type="password" name="password" class="form-control" id="password" placeholder="Enter password" required>
                        </div>
                        <div class="checkbox">
                            <label>
                                <input type="checkbox" onclick="togglePassword()"> Show Password
                            </label>
                        </div>
                        <button type="submit" class="btn btn-primary btn-login btn-block">
                            Login
                        </button>
                        <hr class="login-divider">
                        <a href="{{ url('/signup') }}" class="btn btn-default btn-create btn-block">
                            Create New Account
                        </a>
                        <div class="text-center">
                            <a href="{{ route('password.request') }}" class="forgot-link">Forgot Password?</a>
                        </div>
                        <p class="login-note">
                            Project management, billing, handover, and client coordination in one workspace.
                        </p>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        function togglePassword() {
            var x = document.getElementById("password");
            if (x.type === "password") {
                x.type = "text";
            } else {
                x.type = "password";
            }
        }
    </script>
    <script src="https://code.jquery.com/jquery-1.11.3.min.js"></script>
    <script src="{{ asset('assets/bootstrap/js/bootstrap.min.js') }}"></script>
</body>

</html>
