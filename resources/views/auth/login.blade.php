<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login - Volta Game Center</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="/css/styles.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
  <style>
    .auth-container {
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      background: linear-gradient(135deg, #000510 0%, #001123 40%, #001a33 100%);
      padding: 20px;
    }
    .auth-card {
      background: rgba(0, 17, 35, 0.9);
      border: 2px solid var(--secondary);
      border-radius: 15px;
      padding: 40px;
      max-width: 450px;
      width: 100%;
      box-shadow: 0 10px 40px rgba(0, 195, 222, 0.2);
    }
    .auth-card h2 {
      color: var(--main);
      margin-bottom: 10px;
    }
    .auth-card h2 span {
      color: var(--secondary);
    }
    .auth-card p {
      color: rgba(255, 255, 255, 0.7);
      margin-bottom: 30px;
    }
    .form-label {
      color: var(--main);
      margin-bottom: 8px;
    }
    .form-control {
      background: rgba(0, 17, 35, 0.8);
      border: 1px solid rgba(0, 195, 222, 0.3);
      color: var(--main);
      padding: 12px 15px;
    }
    .form-control:focus {
      background: rgba(0, 17, 35, 0.9);
      border-color: var(--secondary);
      box-shadow: 0 0 0 0.2rem rgba(0, 195, 222, 0.25);
      color: var(--main);
    }
    .btn-primary {
      background: var(--secondary);
      border: none;
      padding: 12px;
      font-weight: 500;
      transition: all 0.3s;
    }
    .btn-primary:hover {
      background: #00a8c0;
      transform: translateY(-2px);
      box-shadow: 0 5px 15px rgba(0, 195, 222, 0.4);
    }
    .alert {
      border-radius: 8px;
      margin-bottom: 20px;
    }
    .text-secondary {
      color: var(--secondary) !important;
    }
    .is-invalid {
      border-color: #dc3545 !important;
    }
    .text-danger {
      color: #ff6b6b !important;
    }
  </style>
</head>
<body>
  <div class="auth-container">
    <div class="auth-card">
      <h2>Login to <span>Volta</span></h2>
      <p>Enter your credentials to access your account</p>

      @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
      @endif

      @if($errors->any())
        <div class="alert alert-danger">
          <ul class="mb-0">
            @foreach($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      <form method="POST" action="{{ route('login') }}" novalidate autocomplete="off">
        @csrf
        <div class="mb-3">
          <label for="email" class="form-label">Email Address</label>
          <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" required placeholder="your.email@gmail.com" autocomplete="username">
          @error('email')
            <div class="text-danger small mt-1"><i class="bi bi-exclamation-circle"></i> {{ $message }}</div>
          @enderror
        </div>

        <div class="mb-3">
          <label for="password" class="form-label">Password</label>
          <div class="input-group">
            <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" required placeholder="Enter your password" style="border-right: none;" autocomplete="current-password">
            <button class="btn btn-outline-secondary" type="button" id="togglePassword" style="border-left: none; border-color: rgba(0, 195, 222, 0.3); color: var(--secondary);">
              <i class="bi bi-eye"></i>
            </button>
          </div>
          @error('password')
            <div class="text-danger small mt-1"><i class="bi bi-exclamation-circle"></i> {{ $message }}</div>
          @enderror
        </div>

        <button type="submit" class="btn btn-primary w-100 mb-3">Login</button>
      </form>

      <div class="text-center mb-2">
        <a href="{{ route('password.forgot') }}" class="text-secondary text-decoration-none">Forgot Password?</a>
      </div>

      <div class="text-center">
        <p class="text-white-50">Don't have an account? <a href="{{ route('signup') }}" class="text-secondary text-decoration-none">Sign up</a></p>
        <a href="{{ route('home') }}" class="text-secondary text-decoration-none"><i class="bi bi-arrow-left"></i> Back to Home</a>
      </div>
    </div>
  </div>

  <script>
    // Toggle Password Visibility
    const togglePassword = document.getElementById('togglePassword');
    const password = document.getElementById('password');

    togglePassword.addEventListener('click', function() {
      const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
      password.setAttribute('type', type);
      this.querySelector('i').classList.toggle('bi-eye');
      this.querySelector('i').classList.toggle('bi-eye-slash');
    });

    // Prevent spaces in password
    password.addEventListener('input', function(e) {
      this.value = this.value.replace(/\s/g, '');
    });
  </script>
</body>
</html>
