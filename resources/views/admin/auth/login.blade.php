<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Laravel Shop Admin-Login</title>
	<!-- Google Font: Source Sans Pro -->
	<link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
	<!-- Font Awesome -->
	<link rel="stylesheet" href="{{ asset('admin-assets/plugins/fontawesome-free/css/all.min.css')}}">
	<!-- Theme style -->
	<link rel="stylesheet" href="{{ asset('admin-assets/css/adminlte.min.css')}}">
	<link rel="stylesheet" href="{{ asset('admin-assets/css/custom.css')}}">
	<style>
		#eyeToggle .input-group-text {
			background: transparent !important;
			border: none !important;
			box-shadow: none !important;
		}
	</style>
</head>

<body class="hold-transition login-page">
	<div class="login-box">

		<!-- /.login-logo -->

		@include('admin.message')
		<div class="card card-outline card-primary">
			<div class="card-header text-center">
				<a href="#" class="h3">Admin Login</a>
			</div>
			<div class="card-body">
				<p class="login-box-msg">Sign in to start your session</p>

				<form action="{{ route('admin.authenticate') }}" method="post">
					@csrf

					{{-- Email --}}
					<div class="input-group mb-3">
						<input type="email" value="{{ old('email') }}" name="email" id="email"
							class="form-control @error('email') is-invalid @enderror" placeholder="Email">
						<div class="input-group-append">
							<div class="input-group-text">
								<span class="fas fa-envelope"></span>
							</div>
						</div>
						@error('email')
						<p class="invalid-feedback">{{ $message }}</p>
						@enderror
					</div>

					{{-- Password --}}
					<div class="input-group mb-3">

						<div style="position:relative; flex:1;">
							<input type="password" name="password"
								class="form-control @error('password') is-invalid @enderror"
								id="password" placeholder="Password"
								oninput="handleEyeVisibility(this)"
								style="padding-right: 30px; border-right: none;">

							{{-- 👁️ Eye icon INSIDE input --}}
							<span id="eyeToggle"
								onclick="togglePassword()"
								style="display: none;
						                position: absolute;
						                right: @error('password') 30px @else 8px @enderror;
						                top: 50%;
						                transform: translateY(-50%);
						                z-index: 100;
						                cursor: pointer;
						                color: #6c757d;">
								<i class="fas fa-eye" id="toggleIcon"></i>
							</span>
						</div>

						{{-- 🔒 Lock icon --}}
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

					{{-- Remember Me + Login Button --}}
					<div class="row">
						<div class="col-8">
							<div class="icheck-primary">
								<input type="checkbox" id="remember">
								<label for="remember" style="font-weight:400; font-size:0.98rem;">
									Remember Me
								</label>
							</div>
						</div>
						<div class="col-4">
							<button type="submit" class="btn btn-primary btn-block">Login</button>
						</div>
					</div>

				</form>

				{{-- Forgot password --}}
				<p class="mb-1 mt-3">
					<a href="{{ route('admin.forgotPassword') }}">I forgot my password</a>
				</p>
			</div>
			<!-- /.card-body -->
		</div>
		<!-- /.card -->
	</div>
	<!-- ./wrapper -->
	<!-- jQuery -->
	<script src="{{ asset('admin-assets/plugins/jquery/jquery.min.js')}}"></script>
	<!-- Bootstrap 4 -->
	<script src="{{ asset('admin-assets/plugins/bootstrap/js/bootstrap.bundle.min.js')}}"></script>
	<!-- AdminLTE App -->
	<script src="{{ asset('admin-assets/js/adminlte.min.js')}}"></script>

	<script>
		// Show/hide eye icon based on input
		function handleEyeVisibility(input) {
			const eyeToggle = document.getElementById('eyeToggle');
			if (input.value.length > 0) {
				eyeToggle.style.display = 'flex';
			} else {
				eyeToggle.style.display = 'none';
				// Reset to password type when cleared
				input.type = 'password';
				document.getElementById('toggleIcon').classList.remove('fa-eye-slash');
				document.getElementById('toggleIcon').classList.add('fa-eye');
			}
		}

		// Toggle show/hide password
		function togglePassword() {
			const password = document.getElementById('password');
			const icon = document.getElementById('toggleIcon');

			if (password.type === 'password') {
				password.type = 'text';
				icon.classList.remove('fa-eye');
				icon.classList.add('fa-eye-slash');
			} else {
				password.type = 'password';
				icon.classList.remove('fa-eye-slash');
				icon.classList.add('fa-eye');
			}
		}
	</script>
</body>

</html>