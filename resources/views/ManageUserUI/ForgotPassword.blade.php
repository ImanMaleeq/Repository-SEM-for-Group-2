<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Forgot Password - MySebenarnya</title>
  <link rel="stylesheet" href="{{ asset('css/Module1/login.css') }}" />
</head>
<body>
  <div class="login-container">
    <h2>Reset Password</h2>
    <p>Enter your email address and we will send you a link to reset your password.</p>

    @if(session('status'))
      <div class="alert alert-success" style="color: green; margin-bottom: 15px;">
          {{ session('status') }}
      </div>
    @endif

    @if($errors->has('email'))
      <div class="alert alert-danger" style="color: red; margin-bottom: 15px;">
          {{ $errors->first('email') }}
      </div>
    @endif

    <form method="POST" action="{{ route('password.email') }}">
      @csrf
      <input type="email" name="email" placeholder="Enter your registered email" required />
      <button type="submit">Send Reset Link</button>
    </form>
    
    <br>
    <p><a href="{{ route('login') }}" style="text-decoration: none; color: #007bff;">Back to Login</a></p>
  </div>
</body>
</html>