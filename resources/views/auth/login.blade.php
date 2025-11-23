<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link href="{{asset('asset/dist/img/icontitle.png')}}" rel="icon">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('asset/dist/css/loginpage.css') }}">
</head>
<body>

<div class="login-container">
    <img src="{{asset('asset/dist/img/AdminLTELogo.png')}}" alt=" Logo" class="img-fluid rounded-circle logo">
    <div class="title">
        DreamACH
    </div>
    <div class="subtitle">
        Login Panel
    </div>
    
    @if(session('success'))
    <p>{{ session('success') }}</p>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf
        <div class="mb-3">
            <input type="email" name="email" class="form-control" placeholder="Email" required>
        </div>
        <div class="mb-3">
            <input type="password" name="password" class="form-control" placeholder="Password" required>
        </div>
        <!-- Remember Me -->
        <div class="mb-3">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" name="remember">
                <span class="ms-2">{{ __('Remember me') }}</span>
            </label>
        </div>
        <button type="submit" class="btn btn-primary">Login</button>
    </form>
    <a href="{{ route('password.request') }}" class="btn btn-success">Forgot Password?</a>
    <a href="{{ route('register') }}" class="register-link btn btn-primary">Register</a>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
