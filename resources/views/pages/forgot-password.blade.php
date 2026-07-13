<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password - ProjexaCon</title>

    <link href="{{ asset('assets/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">

    <style>
        body{
            min-height:100vh;
            margin:0;
            display:flex;
            justify-content:center;
            align-items:center;
            background:linear-gradient(135deg,#0f172a 0%,#1e3a8a 55%,#2563eb 100%);
            font-family:Arial, Helvetica, sans-serif;
        }

        .login-panel{
            width:380px;
            background:#ffffff;
            border-radius:14px;
            padding:32px;
            box-shadow:0 10px 35px rgba(0,0,0,0.18);
            border:none;
        }

        .logo-box{
            width:46px;
            height:46px;
            background:#3157c8;
            color:#fff;
            font-size:28px;
            font-weight:bold;
            border-radius:10px;
            margin:0 auto 14px;
            display:flex;
            align-items:center;
            justify-content:center;
            box-shadow:0 6px 14px rgba(49,87,200,0.35);
        }

        .brand-title{
            font-size:26px;
            font-weight:700;
            text-align:center;
            margin-bottom:4px;
            color:#111827;
        }

        .brand-subtitle{
            text-align:center;
            color:#6b7280;
            font-size:13px;
            margin-bottom:28px;
            letter-spacing:0.5px;
        }

        .forgot-title{
            text-align:center;
            font-size:18px;
            font-weight:700;
            color:#111827;
            margin-bottom:10px;
        }

        .forgot-text{
            text-align:center;
            color:#6b7280;
            font-size:14px;
            margin-bottom:24px;
            line-height:1.6;
        }

        .form-group label{
            font-weight:600;
            margin-bottom:8px;
            color:#111827;
        }

        .form-control{
            height:44px;
            border-radius:8px;
            border:1px solid #d1d5db;
            box-shadow:none;
            transition:0.3s ease;
        }

        .form-control:focus{
            border-color:#3157c8;
            box-shadow:0 0 0 3px rgba(49,87,200,0.12);
        }

        .btn-primary{
            height:44px;
            border:none;
            border-radius:8px;
            background:#1e3a8a;
            font-weight:600;
            transition:0.3s ease;
        }

        .btn-primary:hover{
            background:#162d6b;
        }

        .btn-default{
            height:44px;
            border-radius:8px;
            border:1px solid #d1d5db;
            background:#fff;
            font-weight:600;
            transition:0.3s ease;
        }

        .btn-default:hover{
            background:#f3f4f6;
        }

        hr{
            margin:20px 0;
            border-color:#e5e7eb;
        }

        .alert{
            border-radius:8px;
            font-size:13px;
        }
    </style>
</head>

<body>

    <div class="login-panel">

        <div class="logo-box">P</div>

        <div class="brand-title">ProjexaCon</div>

        <div class="brand-subtitle">
            SMART CONSTRUCTION CRM
        </div>

        <div class="forgot-title">
            Forgot Password
        </div>

        <p class="forgot-text">
            Enter your email address and we will send you a password reset link.
        </p>

        <form action="{{ route('password.email') }}" method="POST">
            @csrf

            @if(session('status'))
                <div class="alert alert-success">
                    {{ session('status') }}
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger">
                    <ul style="margin-bottom:0;padding-left:20px;">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="form-group">
                <label>Email Address</label>

                <input
                    type="email"
                    name="email"
                    class="form-control"
                    placeholder="Enter your email"
                    required
                    value="{{ old('email') }}"
                >
            </div>

            <button type="submit" class="btn btn-primary btn-block">
                Send Password Reset Link
            </button>

            <hr>

            <a href="{{ route('login') }}" class="btn btn-default btn-block">
                Back to Login
            </a>

        </form>

    </div>

    <script src="https://code.jquery.com/jquery-1.11.3.min.js"></script>
    <script src="{{ asset('assets/bootstrap/js/bootstrap.min.js') }}"></script>

</body>
</html>