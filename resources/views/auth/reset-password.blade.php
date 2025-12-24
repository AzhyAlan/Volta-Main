<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Reset Password - Volta Game Center</title>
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
  </style>
</head>
<body>
  <div class="auth-container">
    <div class="auth-card">
      <h2>Reset <span>Password</span></h2>
      <p>Enter your new password below</p>

      @if(session('error'))
        <div class="alert alert-danger">
          <i class="bi bi-exclamation-triangle"></i> {{ session('error') }}
        </div>
      @endif

      @if(session('success'))
        <div class="alert alert-success">
          <i class="bi bi-check-circle"></i> {{ session('success') }}
        </div>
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

      <form method="POST" action="{{ route('password.update') }}">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">

        <div class="mb-3">
          <label for="email" class="form-label">Email Address</label>
          <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}" required placeholder="your.email@gmail.com">
        </div>

        <div class="mb-3">
          <label for="password" class="form-label">New Password</label>
          <input type="password" class="form-control" id="password" name="password" required placeholder="Enter new password (min 6 characters)" minlength="6">
        </div>

        <div class="mb-3">
          <label for="password_confirmation" class="form-label">Confirm New Password</label>
          <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" required placeholder="Confirm new password" minlength="6">
        </div>

        <button type="submit" class="btn btn-primary w-100 mb-3">Reset Password</button>
      </form>

      <div class="text-center">
        <a href="{{ route('login') }}" class="text-secondary text-decoration-none"><i class="bi bi-arrow-left"></i> Back to Login</a>
      </div>
    </div>
  </div>
</body>
</html>

