<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
	<title>Admin Template</title>

	<!-- Favicon and CSS -->
	<link rel="shortcut icon" href="{{ asset('assets/img/favicon.png') }}">
	<link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
	<link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
</head>

<body class="bg-linear-gradiant">

	<div id="global-loader" style="display: none;">
		<div class="page-loader"></div>
	</div>

	<!-- Session Messages -->
	<div class="container mt-3">
		@if (session('success'))
			<div class="alert alert-success">{{ session('success') }}</div>
		@endif

		@if (session('error'))
			<div class="alert alert-danger">{{ session('error') }}</div>
		@endif
	</div>

	<!-- Main Wrapper -->
	<div class="main-wrapper">
		<div class="container-fuild">
			<div class="w-100 vh-100 d-flex align-items-center justify-content-center">
				<div class="col-md-4">
					<form action="{{ route('login') }}" method="POST">
						@csrf
						<div class="d-flex flex-column justify-content-between p-4 border rounded bg-white shadow">

							<!-- Logo -->
							<div class="text-center mb-4">
								<img src="{{ asset('assets/img/logo.svg') }}" class="img-fluid" alt="Logo">
							</div>

							<!-- Heading -->
							<div class="text-center mb-4">
								<h2 class="mb-2">Sign In</h2>
								<p>Please enter your details to sign in</p>
							</div>

							<!-- Email Field -->
							<div class="mb-3">
								<label class="form-label">Email Address</label>
								<input type="email" name="email" value="{{ old('email') }}"
									class="form-control @error('email') is-invalid @enderror" required>
								@error('email')
									<span class="text-danger small">{{ $message }}</span>
								@enderror
							</div>

							<!-- Password Field -->
							<div class="mb-3">
								<label class="form-label">Password</label>
								<input type="password" name="password"
									class="form-control @error('password') is-invalid @enderror" required>
								@error('password')
									<span class="text-danger small">{{ $message }}</span>
								@enderror
							</div>

							<!-- Remember Me & Forgot -->
							<div class="d-flex justify-content-between align-items-center mb-3">
								<div class="form-check">
									<input type="checkbox" class="form-check-input" name="remember" id="remember_me">
									<label class="form-check-label" for="remember_me">Remember Me</label>
								</div>
								
							</div>

							<!-- Submit -->
							<div class="mb-3">
								<button type="submit" class="btn btn-primary w-100">Sign In</button>
							</div>

							<!-- Signup Link -->
							<div class="text-center">
							
							</div>

						</div>
					</form>
				</div>
			</div>
		</div>
	</div>

	<!-- JS -->
	<script src="{{ asset('assets/js/jquery-3.7.1.min.js') }}"></script>
	<script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
</body>

</html>
