<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password - ProjexaCon</title>
    <link href="{{ asset('assets/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <style>
        body { height: 100vh; background: linear-gradient(to bottom, #e9eef5, #f3f4f6); display: flex; justify-content: center; align-items: center; font-family: Arial, Helvetica, sans-serif; }
        .panel { background: white; border-radius: 8px; border-top: 4px solid #1f3c88; box-shadow: 0 6px 18px rgba(0,0,0,0.1); }
        .login-panel { width: 380px; margin: auto; }
        .logo { font-weight: bold; font-size: 26px; margin-bottom: 20px; }
        .btn-primary { background: #1f2937; border: none; }
        .btn-primary:hover { background: #111827; }
        .form-control:focus { border-color: #1f3c88; box-shadow: 0 0 4px rgba(31,60,136,0.3); }
    </style>
</head>
<body>
    <div class="panel panel-default login-panel">
        <div class="panel-body">
            <h3 class="text-center logo">Reset Password</h3>
            <p class="text-center" style="margin-bottom:20px; color:#555;">Choose a new password for your account.</p>
            <form action="{{ route('password.update') }}" method="POST">
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">

                @if($errors->any())
                <div class="alert alert-danger" style="padding: 10px; margin-bottom: 15px;">
                    <ul style="margin-bottom: 0; padding-left: 20px; font-size: 13px;">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                <div class="form-group">
                    <label>Email Address</label>
                    <input type="email" name="email" class="form-control" placeholder="Enter your email" required value="{{ old('email', $email) }}">
                </div>
                <div class="form-group">
                    <label>New Password</label>
                    <input type="password" name="password" class="form-control" placeholder="Enter new password" required>
                </div>
                <div class="form-group">
                    <label>Confirm Password</label>
                    <input type="password" name="password_confirmation" class="form-control" placeholder="Confirm new password" required>
                </div>

                <button type="submit" class="btn btn-primary btn-block">Reset Password</button>
                <hr>
                <a href="{{ route('login') }}" class="btn btn-default btn-block">Back to Login</a>
            </form>
        </div>
    </div>
    <script src="https://code.jquery.com/jquery-1.11.3.min.js"></script>
    <script src="{{ asset('assets/bootstrap/js/bootstrap.min.js') }}"></script>
</body>
</html>
