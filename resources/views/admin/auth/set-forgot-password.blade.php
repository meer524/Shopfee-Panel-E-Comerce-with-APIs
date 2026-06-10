<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Reset Password</title>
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

        {{-- ✅ Same as login page --}}
        #eyeToggle1,
        #eyeToggle2 {
            background: transparent !important;
            border: none !important;
            box-shadow: none !important;
        }
    </style>
</head>
<body class="hold-transition login-page">
<div class="login-box">
    <div class="card card-outline card-primary">

        <div class="card-header text-center">
            <a href="#" class="h3">Reset Password</a>
        </div>

        <div class="card-body" style="padding: 30px !important;">
            <p class="login-box-msg">Enter your new password below.</p>

            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <form action="{{ route('admin.resetPassword') }}" method="POST">
                @csrf

                <!-- Hidden Email Value -->
                <input type="hidden" name="email" value="{{$encryptedEmail}}">

                {{-- New Password --}}
                <div class="input-group mb-3">
                    <div style="position:relative; flex:1;">
                        <input type="password" name="password" id="password"
                            class="form-control @error('password') is-invalid @enderror"
                            placeholder="New Password"
                            oninput="handleEye1(this)"
                            style="padding-right:30px; border-right:none;">

                        <span id="eyeToggle1" onclick="togglePass1()"
                            style="
                                display:none;
                                position:absolute;
                                right: @error('password') 30px @else 8px @enderror;
                                top:50%;
                                transform:translateY(-50%);
                                z-index:100;
                                cursor:pointer;
                                color:#6c757d;">
                            <i class="fas fa-eye" id="toggleIcon1"></i>
                        </span>
                    </div>
                    <div class="input-group-append">
                        <div class="input-group-text" style="border-left:none;">
                            <span class="fas fa-lock"></span>
                        </div>
                    </div>
                    @error('password')
                    <div class="w-100">
                        <p class="invalid-feedback d-block">{{ $message }}</p>
                    </div>
                    @enderror
                </div>

                {{-- Confirm Password --}}
                <div class="input-group mb-3">
                    <div style="position:relative; flex:1;">
                        <input type="password" name="password_confirmation" id="password2"
                            class="form-control"
                            placeholder="Confirm New Password"
                            oninput="handleEye2(this)"
                            style="padding-right:30px; border-right:none;">

                        <span id="eyeToggle2" onclick="togglePass2()"
                            style="
                                display:none;
                                position:absolute;
                                right:8px;
                                top:50%;
                                transform:translateY(-50%);
                                z-index:100;
                                cursor:pointer;
                                color:#6c757d;">
                            <i class="fas fa-eye" id="toggleIcon2"></i>
                        </span>
                    </div>
                    <div class="input-group-append">
                        <div class="input-group-text" style="border-left:none;">
                            <span class="fas fa-lock"></span>
                        </div>
                    </div>
                </div>

                {{-- Submit --}}
                <div class="row">
                    <div class="col-12">
                        <button type="submit" class="btn btn-primary btn-block">
                            <i class="fas fa-key mr-1"></i> Reset Password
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

<script>
    // ── Password 1 eye toggle ──
    function handleEye1(input) {
        const eye = document.getElementById('eyeToggle1');
        if (input.value.length > 0) {
            eye.style.display = 'block';
        } else {
            eye.style.display = 'none';
            input.type = 'password';
            document.getElementById('toggleIcon1').className = 'fas fa-eye';
        }
    }
    function togglePass1() {
        const p = document.getElementById('password');
        const i = document.getElementById('toggleIcon1');
        if (p.type === 'password') {
            p.type = 'text';
            i.className = 'fas fa-eye-slash';
        } else {
            p.type = 'password';
            i.className = 'fas fa-eye';
        }
    }

    // ── Password 2 eye toggle ──
    function handleEye2(input) {
        const eye = document.getElementById('eyeToggle2');
        if (input.value.length > 0) {
            eye.style.display = 'block';
        } else {
            eye.style.display = 'none';
            input.type = 'password';
            document.getElementById('toggleIcon2').className = 'fas fa-eye';
        }
    }
    function togglePass2() {
        const p = document.getElementById('password2');
        const i = document.getElementById('toggleIcon2');
        if (p.type === 'password') {
            p.type = 'text';
            i.className = 'fas fa-eye-slash';
        } else {
            p.type = 'password';
            i.className = 'fas fa-eye';
        }
    }
</script>
</body>
</html>