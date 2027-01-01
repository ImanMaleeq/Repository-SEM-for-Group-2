<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>MySebenarnya Login</title>

  <link rel="stylesheet" href="{{ asset('css/Module1/login.css') }}">

  <!-- Font Awesome for eye icon -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body>
  <div class="login-container">

    <div class="logo-container">
      <img src="{{ asset('images/logo.png') }}" class="logo" alt="logo">
      <img src="{{ asset('images/brand.png') }}" class="brand" alt="brand">
    </div>

    <br>

    @if(session('success'))
      <div class="alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
      <div class="alert-error">{{ session('error') }}</div>
    @endif

    <form method="POST" action="{{ route('login.submit') }}">
      @csrf

      <input type="email" name="email" placeholder="Email" required>

      <!-- PASSWORD FIELD -->
      <div class="password-wrapper">
        <input type="password" name="password" id="password" placeholder="Password" required>

        <i class="fa-solid fa-eye toggle-eye" id="eyeIcon" onclick="togglePassword()"></i>
      </div>

      <!-- FORGOT PASSWORD -->
      <div class="forgot-password">
        <a href="{{ route('password.request') }}">Forgot Password?</a>
      </div>

      <select name="role" required>
        <option value="" selected>Select Role</option>
        <option value="publicuser">Public User</option>
        <option value="mcmc">MCMC Staff</option>
        <option value="agency">Agency</option>
      </select>

      <button type="submit">Log in</button>

      <p class="register-text">
        Don't have an account?
        <a href="{{ route('public.register') }}">Register here</a>
      </p>
    </form>
  </div>
     
      //toggle password
  <script>
    function togglePassword() {
      const password = document.getElementById("password");
      const icon = document.getElementById("eyeIcon");

      if (password.type === "password") {
        password.type = "text";
        icon.classList.remove("fa-eye");
        icon.classList.add("fa-eye-slash");
      } else {
        password.type = "password";
        icon.classList.remove("fa-eye-slash");
        icon.classList.add("fa-eye");
      }
    }
  </script>

</body>
</html>