<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Verify Phone - Volta Game Center</title>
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
      text-align: center;
      font-size: 1.5rem;
      letter-spacing: 5px;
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
    .verification-code {
      font-size: 1.2rem;
      color: var(--secondary);
      font-weight: 600;
      text-align: center;
      padding: 15px;
      background: rgba(0, 195, 222, 0.1);
      border-radius: 8px;
      margin-bottom: 20px;
    }
    .btn-outline-secondary {
      border: 2px solid rgba(0, 195, 222, 0.3);
      color: var(--secondary);
      background: transparent;
    }
    .btn-outline-secondary:hover:not(:disabled) {
      background: var(--secondary);
      color: #000;
      border-color: var(--secondary);
    }
    .btn-outline-secondary:disabled {
      opacity: 0.6;
      cursor: not-allowed;
    }
  </style>
</head>
<body>
  <div class="auth-container">
    <div class="auth-card">
      <h2>Verify Your <span>Email</span></h2>
      <p>Enter the 6-digit code sent to <strong>{{ $email ?? session('email', 'your email') }}</strong></p>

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

      <form method="POST" action="{{ route('verify.email') }}">
        @csrf
        <div class="mb-3">
          <label for="code" class="form-label">Verification Code</label>
          <input type="text" class="form-control" id="code" name="code" maxlength="6" required placeholder="000000" pattern="[0-9]{6}">
          <small class="text-white-50">Enter the 6-digit code</small>
        </div>



        <button type="submit" class="btn btn-primary w-100 mb-3">Verify & Complete Signup</button>
      </form>

      <div class="text-center mb-3">
        <form method="POST" action="{{ route('resend.code') }}" id="resendForm">
          @csrf
          <button type="submit" class="btn btn-outline-secondary w-100" id="resendBtn" {{ !$canResend ? 'disabled' : '' }}>
            <i class="bi bi-arrow-clockwise"></i> 
            <span id="resendText">Resend Code</span>
            <span id="resendTimer" style="display: none;"></span>
          </button>
        </form>
      </div>

      <div class="text-center">
        <a href="{{ route('signup') }}" class="text-secondary text-decoration-none"><i class="bi bi-arrow-left"></i> Back to Sign Up</a>
      </div>
    </div>
  </div>

  <script>
    // Auto-focus and format input
    document.getElementById('code').addEventListener('input', function(e) {
      e.target.value = e.target.value.replace(/\D/g, '');
    });

    // Resend code countdown timer
    let remainingSeconds = {{ $remainingSeconds }};
    const resendBtn = document.getElementById('resendBtn');
    const resendText = document.getElementById('resendText');
    const resendTimer = document.getElementById('resendTimer');

    if (remainingSeconds > 0) {
      resendBtn.disabled = true;
      resendText.style.display = 'none';
      resendTimer.style.display = 'inline';
      updateTimer();

      const timerInterval = setInterval(function() {
        remainingSeconds--;
        if (remainingSeconds <= 0) {
          clearInterval(timerInterval);
          resendBtn.disabled = false;
          resendText.style.display = 'inline';
          resendTimer.style.display = 'none';
        } else {
          updateTimer();
        }
      }, 1000);
    }

    function updateTimer() {
      resendTimer.textContent = `Resend in ${remainingSeconds}s`;
    }
  </script>
</body>
</html>

