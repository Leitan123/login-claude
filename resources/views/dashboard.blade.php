<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard — AuthSystem</title>
  <link rel="stylesheet" href="/css/auth.css">
</head>
<body>
  <div class="bg-gradient"></div>
  <div class="bg-orb bg-orb-1"></div>
  <div class="bg-orb bg-orb-2"></div>

  <!-- Loading Screen -->
  <div id="loading-screen" style="
    position:fixed;inset:0;display:flex;flex-direction:column;
    align-items:center;justify-content:center;z-index:50;
    background:var(--bg-primary);">
    <div class="big-spinner"></div>
    <p style="color:var(--text-secondary);margin-top:12px;">Authenticating…</p>
  </div>

  <!-- Page wrapper (hidden until auth completes) -->
  <div id="page" style="display:none; min-height:100vh; position:relative; z-index:1;">

    <!-- Topbar -->
    <nav class="topbar">
      <div class="topbar-brand">
        <div class="logo-icon">🔐</div>
        <span>Auth<strong>System</strong></span>
      </div>
      <div class="topbar-actions">
        <div class="user-pill">
          <div class="user-avatar" id="user-avatar">?</div>
          <span id="user-name-pill">Loading…</span>
        </div>
        <button class="btn-logout" id="logout-btn">🚪 Logout</button>
      </div>
    </nav>

    <!-- Main Content -->
    <main class="dashboard-main">

      <!-- Welcome -->
      <div class="dashboard-welcome">
        <h1>Hello, <span id="user-first-name">there</span> 👋</h1>
        <p>Here's your account overview. Your session is secured with a Sanctum token.</p>
      </div>

      <!-- Stats -->
      <div class="stats-grid">
        <div class="stat-card">
          <div class="stat-icon purple">🛡️</div>
          <div class="stat-value">Active</div>
          <div class="stat-label">Session Status</div>
        </div>
        <div class="stat-card">
          <div class="stat-icon green">✅</div>
          <div class="stat-value">Verified</div>
          <div class="stat-label">Authentication</div>
        </div>
        <div class="stat-card">
          <div class="stat-icon blue">🔑</div>
          <div class="stat-value">Sanctum</div>
          <div class="stat-label">Token Type</div>
        </div>
        <div class="stat-card">
          <div class="stat-icon orange">🔒</div>
          <div class="stat-value">Hashed</div>
          <div class="stat-label">Password Security</div>
        </div>
      </div>

      <!-- Profile -->
      <div class="profile-card">
        <h2>👤 Account Information</h2>
        <div class="profile-row">
          <span class="profile-row-label">🪪 Full Name</span>
          <span class="profile-row-value" id="detail-name">—</span>
        </div>
        <div class="profile-row">
          <span class="profile-row-label">✉️ Email</span>
          <span class="profile-row-value" id="detail-email">—</span>
        </div>
        <div class="profile-row">
          <span class="profile-row-label">🆔 User ID</span>
          <span class="profile-row-value" id="detail-id">—</span>
        </div>
        <div class="profile-row">
          <span class="profile-row-label">📅 Member Since</span>
          <span class="profile-row-value" id="detail-created">—</span>
        </div>
        <div class="profile-row">
          <span class="profile-row-label">🔐 Account Status</span>
          <span class="profile-row-value"><span class="badge">Active</span></span>
        </div>
      </div>

      <!-- Token -->
      <div class="token-card">
        <h2>🔑 Current Bearer Token</h2>
        <div class="token-box" id="token-display">Loading…</div>
      </div>

    </main>
  </div>

  <script>
    const token = localStorage.getItem('auth_token');

    if (!token) {
      window.location.href = '/login';
    } else {
      fetch('/api/user', {
        headers: {
          'Authorization': `Bearer ${token}`,
          'Accept': 'application/json',
        },
      })
      .then(res => {
        if (res.status === 401) {
          localStorage.removeItem('auth_token');
          localStorage.removeItem('auth_user');
          window.location.href = '/login';
          return null;
        }
        return res.json();
      })
      .then(data => {
        if (!data) return;
        const user = data.user;

        const firstName = user.name.split(' ')[0];
        const initials  = user.name.split(' ').map(n => n[0]).join('').toUpperCase().slice(0, 2);

        document.getElementById('user-first-name').textContent = firstName;
        document.getElementById('user-name-pill').textContent  = user.name;
        document.getElementById('user-avatar').textContent     = initials;
        document.getElementById('detail-name').textContent     = user.name;
        document.getElementById('detail-email').textContent    = user.email;
        document.getElementById('detail-id').textContent       = '#' + user.id;
        document.getElementById('detail-created').textContent  =
          new Date(user.created_at).toLocaleDateString('en-US', { year: 'numeric', month: 'long', day: 'numeric' });
        document.getElementById('token-display').textContent   = token;

        // Show the page
        document.getElementById('loading-screen').style.display = 'none';
        document.getElementById('page').style.display = 'block';
      })
      .catch(() => {
        document.getElementById('loading-screen').innerHTML = `
          <div style="text-align:center;color:var(--danger);">
            <div style="font-size:2.5rem;">⚠️</div>
            <p style="margin-top:10px;color:var(--text-secondary);">Failed to load user data.</p>
            <a href="/login" style="color:var(--accent);text-decoration:none;margin-top:8px;display:inline-block;">← Back to Login</a>
          </div>`;
      });
    }

    document.getElementById('logout-btn').addEventListener('click', async () => {
      const token = localStorage.getItem('auth_token');
      try {
        await fetch('/api/logout', {
          method:  'POST',
          headers: { 'Authorization': `Bearer ${token}`, 'Accept': 'application/json' },
        });
      } catch (_) {}
      localStorage.removeItem('auth_token');
      localStorage.removeItem('auth_user');
      window.location.href = '/login';
    });
  </script>
</body>
</html>
