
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

      <h2>Create an account</h2>
      <p class="auth-subtitle">
        Join our community and start sharing your experiences
      </p>
@if ($errors->any())
    <div style="color:red; margin-bottom:15px;">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

      <form method="POST" action="{{ route('register') }}">
    @csrf

    <label>Name</label>
    <input type="text" name="name" required>

    <label>Email</label>
    <input type="email" name="email" required>

    <label>Password</label>
    <input type="password" name="password" required>

    <label>Confirm Password</label>
    <input type="password" name="password_confirmation" required>

    <button type="submit" class="auth-btn">
        Create Account
    </button>
</form>

      <!-- ⭐ الجملة العكسية -->
      <p class="auth-switch">
        Already have an account?
        <a href="/login">Sign in</a>
      </p>

    </div>
  </div>
</body>
