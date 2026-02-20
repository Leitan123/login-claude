<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login — AuthSystem</title>
  <link rel="stylesheet" href="/css/auth.css">
  <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body class="auth-page">
  <div class="bg-gradient"></div>
  <div class="bg-orb bg-orb-1"></div>
  <div class="bg-orb bg-orb-2"></div>

  <div class="auth-wrapper">
    <div class="auth-card">

      <!-- Logo -->
      <div class="auth-logo">
        <div class="auth-logo-icon">🔐</div>
        <span class="auth-logo-text">Auth<span>System</span></span>
      </div>

      <h1 class="auth-title">Welcome back</h1>
      <p class="auth-subtitle">Sign in to your account to continue</p>

      <!-- Alert -->
      <div id="alert" class="alert" style="display:none;">
        <span class="alert-icon" id="alert-icon">⚠️</span>
        <span id="alert-message"></span>
      </div>

      <!-- Form -->
      <form id="login-form" novalidate>

        <!-- Email -->
        <div class="form-group">
          <label class="form-label" for="email">Email Address</label>
          <div class="input-wrapper">
            <input id="email" name="email" type="email" class="form-input" placeholder="you@example.com" autocomplete="email">
            <span class="input-icon">✉️</span>
          </div>
          <div class="field-error" id="err-email" style="display:none;"></div>
        </div>

        <!-- Password -->
        <div class="form-group">
          <label class="form-label" for="password">Password</label>
          <div class="input-wrapper">
            <input id="password" name="password" type="password" class="form-input" placeholder="Your password" autocomplete="current-password">
            <span class="input-icon">🔑</span>
          </div>
          <div class="field-error" id="err-password" style="display:none;"></div>
        </div>

        <button type="submit" class="btn-primary" id="submit-btn">
          Sign In
        </button>
      </form>

      <div class="divider">or</div>

      <p class="auth-footer">
        Don't have an account? <a href="/register">Create one</a>
      </p>
    </div>
  </div>

  <script>
    // Redirect to dashboard if already logged in
    if (localStorage.getItem('auth_token')) {
      window.location.href = '/dashboard';
    }

    const form      = document.getElementById('login-form');
    const submitBtn = document.getElementById('submit-btn');
    const alertBox  = document.getElementById('alert');
    const alertMsg  = document.getElementById('alert-message');
    const alertIcon = document.getElementById('alert-icon');

    function showAlert(type, msg) {
      alertBox.className = `alert alert-${type}`;
      alertIcon.textContent = type === 'error' ? '⚠️' : '✅';
      alertMsg.textContent = msg;
      alertBox.style.display = 'flex';
    }

    function clearErrors() {
      document.querySelectorAll('.field-error').forEach(el => { el.style.display = 'none'; el.textContent = ''; });
      document.querySelectorAll('.form-input').forEach(el => el.classList.remove('is-error'));
      alertBox.style.display = 'none';
    }

    function showFieldErrors(errors) {
      for (const [field, messages] of Object.entries(errors)) {
        const el    = document.getElementById(`err-${field}`);
        const input = document.getElementById(field);
        if (el)    { el.innerHTML = '⚠ ' + messages[0]; el.style.display = 'flex'; }
        if (input) { input.classList.add('is-error'); }
      }
    }

    form.addEventListener('submit', async (e) => {
      e.preventDefault();
      clearErrors();
      submitBtn.disabled = true;
      submitBtn.innerHTML = '<span class="spinner"></span> Signing In…';

      const payload = {
        email:    document.getElementById('email').value,
        password: document.getElementById('password').value,
      };

      try {
        const res = await fetch('/api/login', {
          method:  'POST',
          headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
          body:    JSON.stringify(payload),
        });

        const data = await res.json();

        if (res.ok) {
          localStorage.setItem('auth_token', data.token);
          localStorage.setItem('auth_user',  JSON.stringify(data.user));
          showAlert('success', 'Login successful! Redirecting…');
          setTimeout(() => window.location.href = '/dashboard', 1000);
        } else if (res.status === 422 && data.errors) {
          showFieldErrors(data.errors);
          showAlert('error', data.message || 'Please fix the errors below.');
        } else {
          showAlert('error', data.message || 'Invalid credentials. Please try again.');
        }
      } catch (err) {
        showAlert('error', 'Network error — please check your connection.');
      } finally {
        submitBtn.disabled = false;
        submitBtn.innerHTML = 'Sign In';
      }
    });
  </script>
</body>
</html>
