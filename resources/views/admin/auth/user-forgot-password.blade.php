<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Forgot Password</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <link rel="stylesheet" href="{{ asset('admin-assets/plugins/fontawesome-free/css/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('admin-assets/css/adminlte.min.css') }}">
    <style>
        .login-box {
            width: 480px !important;
            margin: 0 auto;
        }
        .login-box .card {
            width: 480px !important;
            margin-left: auto !important;
            margin-right: auto !important;
        }
        .login-box .card-body {
            padding: 20px !important;
        }
        .login-box .card-header {
            padding: 15px 20px !important;
        }
    </style>
</head>
<body class="hold-transition login-page">

<div class="login-box">
    @include('admin.message')
    <div class="card card-outline card-primary">

        <div class="card-header text-center">
            <a href="#" class="h3">Forgot Password?</a>
        </div>

        <div class="card-body" style="padding: 30px !important;">
            <p class="login-box-msg">We'll send you a reset link on your email.</p>

            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <form action="{{ route('admin.forgotPassword') }}" method="POST">
                @csrf

                <div class="input-group mb-3">
                    <input type="text" name="email"
                        class="form-control @error('email') is-invalid @enderror"
                        placeholder="Email"
                        value="{{ old('email') }}">
                    <div class="input-group-append">
                        <div class="input-group-text">
                            <span class="fas fa-envelope"></span>
                        </div>
                    </div>
                    @error('email')
                    <div class="w-100">
                        <p class="invalid-feedback d-block">{{ $message }}</p>
                    </div>
                    @enderror
                </div>

                <div class="row">
                    <div class="col-12">
                        <button type="submit" class="btn btn-primary btn-block">
                            <i class="fas fa-paper-plane mr-1"></i> Send Reset Link
                        </button>
                    </div>
                </div>

            </form>

            <p class="mt-3 mb-0 text-center">
                <a href="{{ route('admin.login') }}">
                    <i class="fas fa-arrow-left mr-1"></i> Back to Login
                </a>
            </p>

        </div>
    </div>
</div>

<script src="{{ asset('admin-assets/plugins/jquery/jquery.min.js') }}"></script>
<script src="{{ asset('admin-assets/plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('admin-assets/js/adminlte.min.js') }}"></script>
</body>
</html>