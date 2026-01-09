<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ url('css/style.css') }}">
    <title>ExperienceHub</title>

</head>

<body class="login-page">
  <div class="auth-container">
    <div class="auth-card">

      <div class="auth-logo">E</div>

      <h2>Sign in</h2>
      <p class="auth-subtitle">
        Welcome back! Please enter your details
      </p>
      
<form method="POST" action="{{ route('login') }}">
    @csrf

    <label>Email</label>
    <input type="email" name="email" required>

    <label>Password</label>
    <input type="password" name="password" required>

    <button type="submit" class="auth-btn">
        Sign in
    </button>
</form>

      <!-- ⭐ الجملة يلي بدك ياها -->
      <p class="auth-switch">
        Don’t have an account?
        <a href="/register">Sign up</a>
      </p>

    </div>
  </div>
</body>
