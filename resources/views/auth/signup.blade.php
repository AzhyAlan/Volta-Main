<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sign Up - Volta Game Center</title>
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
    .phone-input-group {
      display: flex;
      align-items: center;
    }
    .phone-prefix {
      background: rgba(0, 195, 222, 0.2);
      border: 1px solid rgba(0, 195, 222, 0.3);
      border-right: none;
      color: var(--secondary);
      padding: 12px 15px;
      border-radius: 8px 0 0 8px;
      font-weight: 500;
    }
    .phone-input {
      border-radius: 0 8px 8px 0;
      flex: 1;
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
      <h2>Join <span>Volta</span></h2>
      <p>Create your account with your information</p>

      @if(session('error'))
        <div class="alert alert-danger">
          <i class="bi bi-exclamation-triangle"></i> {{ session('error') }}
        </div>
      @endif

      <form method="POST" action="{{ route('signup') }}">
        @csrf
        <div class="row mb-3">
          <div class="col-md-6">
            <label for="first_name" class="form-label">First Name</label>
            <input type="text" class="form-control @error('first_name') is-invalid @enderror" id="first_name" name="first_name" value="{{ old('first_name') }}" required placeholder="First Name">
            @error('first_name')
                <div class="text-danger small mt-1"><i class="bi bi-exclamation-circle"></i> {{ $message }}</div>
            @enderror
          </div>
          <div class="col-md-6">
             <label for="last_name" class="form-label">Last Name</label>
            <input type="text" class="form-control @error('last_name') is-invalid @enderror" id="last_name" name="last_name" value="{{ old('last_name') }}" required placeholder="Last Name">
            @error('last_name')
                <div class="text-danger small mt-1"><i class="bi bi-exclamation-circle"></i> {{ $message }}</div>
            @enderror
          </div>
        </div>

        <div class="mb-3">
          <label for="email" class="form-label">Email Address</label>
          <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" required placeholder="your.email@gmail.com">
           @error('email')
                <div class="text-danger small mt-1"><i class="bi bi-exclamation-circle"></i> {{ $message }}</div>
            @enderror
          <small class="text-white-50">We'll send a verification code to this email</small>
        </div>

        <div class="mb-3">
          <label for="password" class="form-label">Password</label>
          <div class="input-group">
            <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" required placeholder="Min 8 characters" minlength="8" style="border-right: none;">
            <button class="btn btn-outline-secondary" type="button" id="togglePassword" style="border-left: none; border-color: rgba(0, 195, 222, 0.3); color: var(--secondary);">
              <i class="bi bi-eye"></i>
            </button>
          </div>
          @error('password')
                <div class="text-danger small mt-1"><i class="bi bi-exclamation-circle"></i> {{ $message }}</div>
          @enderror
        </div>

        <div class="mb-3">
          <label for="phone" class="form-label">Phone Number</label>
          <div class="phone-input-group">
            <span class="phone-prefix">+964</span>
            <input type="text" class="form-control phone-input @error('phone') is-invalid @enderror" id="phone" name="phone" value="{{ old('phone') }}" required placeholder="750 123 4567" maxlength="14" pattern="[0-9\s]{10,14}">
          </div>
          @error('phone')
                <div class="text-danger small mt-1"><i class="bi bi-exclamation-circle"></i> {{ $message }}</div>
          @enderror
          <small class="text-white-50">Format: 750 123 4567 (10 digits after +964)</small>
        </div>

        <button type="submit" class="btn btn-primary w-100 mb-3">Sign Up</button>
      </form>

      <div class="text-center">
        <p class="text-white-50">Already have an account? <a href="{{ route('login') }}" class="text-secondary text-decoration-none">Login</a></p>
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

    // Format phone input
    document.getElementById('phone').addEventListener('input', function(e) {
      let value = e.target.value.replace(/\D/g, ''); // Remove non-digits
      
      // Limit to 10 digits
      if (value.length > 10) {
        value = value.substring(0, 10);
      }
      
      // Format as XXX XXX XXXX
      if (value.length > 0) {
        let formatted = value.substring(0, 3);
        if (value.length > 3) {
          formatted += ' ' + value.substring(3, 6);
        }
        if (value.length > 6) {
          formatted += ' ' + value.substring(6, 10);
        }
        e.target.value = formatted;
      } else {
        e.target.value = value;
      }
    });
  </script>
</body>
</html>
