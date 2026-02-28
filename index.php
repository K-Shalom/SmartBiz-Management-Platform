<?php
session_start();
if (isset($_SESSION['user_id'])) {
  $redirect = (strtoupper($_SESSION['role']) === 'ADMIN') ? 'frontend/admin-dashboard.php' : 'frontend/cashier-dashboard.php';
  header("Location: $redirect");
  exit;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>SmartBiz — Sign In</title>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.3/font/bootstrap-icons.min.css"
    rel="stylesheet" />
  <link
    href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=Plus+Jakarta+Sans:wght@300;400;500;600&display=swap"
    rel="stylesheet" />
  <link href="css/notifications.css" rel="stylesheet">
  <script src="js/notifications.js"></script>
  <style>
    :root {
      --sb-bg: #111827;
      --green: #10b981;
      --green-d: #059669;
      --green-l: #d1fae5;
      --blue: #3b82f6;
      --red: #ef4444;
      --bg: #f8fafc;
      --card: #ffffff;
      --border: #e2e8f0;
      --text: #0f172a;
      --muted: #64748b;
      --subtle: #f1f5f9;
      --r-sm: 8px;
      --shadow: 0 1px 3px rgba(0, 0, 0, .08), 0 1px 2px rgba(0, 0, 0, .05);
    }

    *,
    *::before,
    *::after {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    body {
      font-family: 'Plus Jakarta Sans', sans-serif;
      min-height: 100vh;
      display: flex;
      background: var(--bg);
    }

    /* ── LEFT BRANDING PANEL ── */
    .left {
      width: 46%;
      background: var(--sb-bg);
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      padding: 48px 52px;
      position: relative;
      overflow: hidden;
      flex-shrink: 0;
    }

    .left::before {
      content: '';
      position: absolute;
      inset: 0;
      background-image:
        linear-gradient(rgba(255, 255, 255, .025) 1px, transparent 1px),
        linear-gradient(90deg, rgba(255, 255, 255, .025) 1px, transparent 1px);
      background-size: 48px 48px;
      pointer-events: none;
    }

    .blob {
      position: absolute;
      border-radius: 50%;
      pointer-events: none;
    }

    .blob-1 {
      width: 380px;
      height: 380px;
      background: radial-gradient(circle, rgba(16, 185, 129, .15) 0%, transparent 65%);
      bottom: -100px;
      left: -80px;
    }

    .blob-2 {
      width: 280px;
      height: 280px;
      background: radial-gradient(circle, rgba(59, 130, 246, .12) 0%, transparent 65%);
      top: -60px;
      right: -50px;
    }

    .brand {
      position: relative;
      z-index: 2;
      display: flex;
      align-items: center;
      gap: 12px;
    }

    .logo-mark {
      width: 40px;
      height: 40px;
      background: linear-gradient(135deg, var(--green), var(--blue));
      border-radius: 10px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-family: 'Syne', sans-serif;
      font-weight: 800;
      font-size: 15px;
      color: #fff;
    }

    .brand-name {
      font-family: 'Syne', sans-serif;
      font-size: 20px;
      font-weight: 700;
      color: #f9fafb;
      letter-spacing: -.3px;
    }

    .brand-name span {
      color: var(--green);
    }

    .hero {
      position: relative;
      z-index: 2;
    }

    .hero-tag {
      display: inline-flex;
      align-items: center;
      gap: 7px;
      background: rgba(16, 185, 129, .1);
      border: 1px solid rgba(16, 185, 129, .22);
      border-radius: 100px;
      padding: 5px 13px;
      font-size: 11.5px;
      font-weight: 600;
      color: var(--green);
      margin-bottom: 20px;
      letter-spacing: .3px;
    }

    .dot-pulse {
      width: 6px;
      height: 6px;
      background: var(--green);
      border-radius: 50%;
      animation: pulse 2s ease infinite;
    }

    @keyframes pulse {

      0%,
      100% {
        opacity: 1;
        transform: scale(1);
      }

      50% {
        opacity: .45;
        transform: scale(1.6);
      }
    }

    .hero h1 {
      font-family: 'Syne', sans-serif;
      font-size: clamp(28px, 3vw, 42px);
      font-weight: 800;
      color: #f9fafb;
      line-height: 1.1;
      letter-spacing: -1px;
      margin-bottom: 16px;
    }

    .hero h1 em {
      font-style: normal;
      background: linear-gradient(90deg, var(--green) 0%, #34d399 50%, var(--blue) 100%);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
    }

    .hero p {
      font-size: 14px;
      color: #6b7280;
      line-height: 1.75;
      max-width: 360px;
    }

    .features {
      position: relative;
      z-index: 2;
      display: flex;
      flex-direction: column;
      gap: 12px;
    }

    .feat {
      display: flex;
      align-items: center;
      gap: 12px;
    }

    .feat-icon {
      width: 34px;
      height: 34px;
      border-radius: 8px;
      background: rgba(255, 255, 255, .05);
      border: 1px solid rgba(255, 255, 255, .08);
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 15px;
      color: var(--green);
      flex-shrink: 0;
    }

    .feat-text {
      font-size: 13px;
      color: #9ca3af;
      font-weight: 500;
    }

    .feat-text strong {
      color: #e5e7eb;
      font-weight: 600;
    }

    /* ── RIGHT FORM PANEL ── */
    .right {
      flex: 1;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 48px 56px;
      background: var(--bg);
    }

    .form-card {
      width: 100%;
      max-width: 400px;
      animation: fadeUp .5s .1s ease both;
    }

    .form-head {
      margin-bottom: 32px;
    }

    .form-head h2 {
      font-family: 'Syne', sans-serif;
      font-size: 26px;
      font-weight: 700;
      color: var(--text);
      letter-spacing: -.4px;
      margin-bottom: 6px;
    }

    .form-head p {
      font-size: 14px;
      color: var(--muted);
    }

    .field {
      margin-bottom: 18px;
    }

    .field label {
      display: block;
      font-size: 12px;
      font-weight: 600;
      text-transform: uppercase;
      letter-spacing: .7px;
      color: var(--muted);
      margin-bottom: 7px;
    }

    .input-wrap {
      position: relative;
    }

    .input-icon {
      position: absolute;
      left: 13px;
      top: 50%;
      transform: translateY(-50%);
      color: #94a3b8;
      font-size: 16px;
      pointer-events: none;
      transition: color .2s;
    }

    .field input {
      width: 100%;
      background: var(--card);
      border: 1.5px solid var(--border);
      border-radius: var(--r-sm);
      padding: 12px 14px 12px 42px;
      color: var(--text);
      font-family: 'Plus Jakarta Sans', sans-serif;
      font-size: 14px;
      outline: none;
      transition: border-color .2s, box-shadow .2s;
    }

    .field input:focus {
      border-color: var(--green);
      box-shadow: 0 0 0 3px rgba(16, 185, 129, .1);
    }

    .field input:focus~.input-icon {
      color: var(--green);
    }

    .field input::placeholder {
      color: #cbd5e1;
    }

    .pw-toggle {
      position: absolute;
      right: 12px;
      top: 50%;
      transform: translateY(-50%);
      background: none;
      border: none;
      color: #94a3b8;
      cursor: pointer;
      font-size: 16px;
      padding: 4px;
      transition: color .15s;
      line-height: 1;
    }

    .pw-toggle:hover {
      color: var(--text);
    }

    .options-row {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 24px;
    }

    .remember {
      display: flex;
      align-items: center;
      gap: 7px;
      font-size: 13px;
      color: var(--muted);
      cursor: pointer;
      user-select: none;
    }

    .remember input[type="checkbox"] {
      accent-color: var(--green);
      width: 14px;
      height: 14px;
      cursor: pointer;
    }

    .forgot {
      font-size: 13px;
      color: var(--green);
      text-decoration: none;
      font-weight: 600;
    }

    .forgot:hover {
      text-decoration: underline;
    }

    /* error box */
    .error-box {
      display: none;
      align-items: center;
      gap: 8px;
      background: #fef2f2;
      border: 1px solid #fecaca;
      border-radius: var(--r-sm);
      padding: 10px 14px;
      font-size: 13px;
      color: var(--red);
      margin-bottom: 18px;
    }

    .error-box.show {
      display: flex;
      animation: shake .35s ease;
    }

    @keyframes shake {

      0%,
      100% {
        transform: translateX(0);
      }

      20%,
      60% {
        transform: translateX(-5px);
      }

      40%,
      80% {
        transform: translateX(5px);
      }
    }

    /* submit button */
    .btn-signin {
      width: 100%;
      background: var(--sb-bg);
      color: #fff;
      border: none;
      border-radius: var(--r-sm);
      padding: 13px 20px;
      font-family: 'Syne', sans-serif;
      font-size: 15px;
      font-weight: 700;
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
      transition: background .2s, transform .15s, box-shadow .15s;
      position: relative;
      overflow: hidden;
    }

    .btn-signin:hover {
      background: #1f2937;
      transform: translateY(-1px);
      box-shadow: 0 6px 20px rgba(17, 24, 39, .22);
    }

    .btn-signin:active {
      transform: translateY(0);
      box-shadow: none;
    }

    /* loading */
    .btn-text {
      transition: opacity .15s;
    }

    .btn-signin.loading .btn-text {
      opacity: 0;
    }

    .btn-signin.loading .spinner {
      display: block;
    }

    .spinner {
      display: none;
      position: absolute;
      width: 18px;
      height: 18px;
      border: 2.5px solid rgba(255, 255, 255, .3);
      border-top-color: #fff;
      border-radius: 50%;
      animation: spin .7s linear infinite;
    }

    @keyframes spin {
      to {
        transform: rotate(360deg);
      }
    }

    /* divider */
    .divider {
      display: flex;
      align-items: center;
      gap: 12px;
      margin: 22px 0 0;
      color: #cbd5e1;
      font-size: 11.5px;
      letter-spacing: .5px;
      text-transform: uppercase;
    }

    .divider::before,
    .divider::after {
      content: '';
      flex: 1;
      height: 1px;
      background: var(--border);
    }

    .signin-note {
      text-align: center;
      font-size: 12.5px;
      color: var(--muted);
      margin-top: 14px;
      line-height: 1.6;
    }

    .signin-note a {
      color: var(--green);
      font-weight: 600;
      text-decoration: none;
    }

    .signin-note a:hover {
      text-decoration: underline;
    }

    @keyframes fadeUp {
      from {
        opacity: 0;
        transform: translateY(14px);
      }

      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    @media (max-width: 820px) {
      .left {
        display: none;
      }

      .right {
        padding: 32px 24px;
      }
    }
  </style>
</head>

<body>

  <!-- ── LEFT PANEL ── -->
  <div class="left">
    <div class="blob blob-1"></div>
    <div class="blob blob-2"></div>

    <div class="brand">
      <div class="logo-mark">SB</div>
      <div class="brand-name">Smart<span>Biz</span></div>
    </div>

    <div class="hero">
      <div class="hero-tag">
        <span class="dot-pulse"></span>
        Business Management Platform
      </div>
      <h1>The smarter way to<br /><em>run your business.</em></h1>
      <p>Track sales, manage stock, monitor expenses and generate financial reports — all in one secure platform built
        for small enterprises in Rwanda.</p>
    </div>

    <div class="features">
      <div class="feat">
        <div class="feat-icon"><i class="bi bi-graph-up-arrow"></i></div>
        <span class="feat-text"><strong>Real-time profit tracking</strong> across all transactions</span>
      </div>
      <div class="feat">
        <div class="feat-icon"><i class="bi bi-shield-lock-fill"></i></div>
        <span class="feat-text"><strong>Role-based access control</strong> for every team member</span>
      </div>
      <div class="feat">
        <div class="feat-icon"><i class="bi bi-file-earmark-bar-graph-fill"></i></div>
        <span class="feat-text"><strong>Automated reports</strong> — daily, weekly and monthly</span>
      </div>
    </div>
  </div>

  <!-- ── RIGHT PANEL ── -->
  <div class="right">
    <div class="form-card">

      <div class="form-head">
        <h2>Sign in to SmartBiz</h2>
        <p>Enter your credentials to access your dashboard.</p>
      </div>

      <form onsubmit="handleLogin(event)">

        <div class="error-box" id="errorBox">
          <i class="bi bi-exclamation-circle-fill"></i>
          <span>Invalid username or password. Please try again.</span>
        </div>

        <div class="field">
          <label for="username">Username</label>
          <div class="input-wrap">
            <input type="text" id="username" name="username" placeholder="Enter your username" required
              autocomplete="username" />
            <i class="bi bi-person input-icon"></i>
          </div>
        </div>

        <div class="field">
          <label for="password">Password</label>
          <div class="input-wrap">
            <input type="password" id="password" name="password" placeholder="Enter your password" required
              autocomplete="current-password" />
            <i class="bi bi-lock input-icon"></i>
            <button type="button" class="pw-toggle" onclick="togglePw()" tabindex="-1">
              <i class="bi bi-eye" id="eyeIcon"></i>
            </button>
          </div>
        </div>

        <div class="options-row">
          <label class="remember">
            <input type="checkbox" name="remember" /> Keep me signed in
          </label>
          <a href="#" class="forgot">Forgot password?</a>
        </div>

        <button type="submit" class="btn-signin" id="signInBtn">
          <span class="btn-text">Sign In</span>
          <i class="bi bi-arrow-right btn-text"></i>
          <span class="spinner"></span>
        </button>

      </form>

      <div class="divider">secure access</div>

      <p class="signin-note">
        Having trouble signing in? Contact your administrator<br />
        or email <a href="mailto:support@smartbiz.rw">support@smartbiz.rw</a>
      </p>

    </div>
  </div>

  <script>
    function togglePw() {
      const f = document.getElementById('password');
      const i = document.getElementById('eyeIcon');
      f.type = f.type === 'password' ? 'text' : 'password';
      i.className = f.type === 'password' ? 'bi bi-eye' : 'bi bi-eye-slash';
    }

    function handleLogin(e) {
      e.preventDefault();
      const btn = document.getElementById('signInBtn');
      const errB = document.getElementById('errorBox');
      const errMsg = errB.querySelector('span');
      const username = document.getElementById('username').value.trim();
      const password = document.getElementById('password').value;

      errB.classList.remove('show');
      btn.classList.add('loading');
      btn.disabled = true;

      // Prepare form data
      const formData = new FormData();
      formData.append('username', username);
      formData.append('password', password);

      fetch('backend/login.php', {
        method: 'POST',
        body: formData
      })
        .then(res => res.json())
        .then(data => {
          if (data.success) {
            window.location.href = 'frontend/' + data.redirect;
          } else {
            btn.classList.remove('loading');
            btn.disabled = false;
            errMsg.textContent = data.message || 'Invalid username or password.';
            errB.classList.add('show');
            document.getElementById('password').value = '';
            document.getElementById('password').focus();
          }
        })
        .catch(err => {
          btn.classList.remove('loading');
          btn.disabled = false;
          errMsg.textContent = 'Connection error. Please try again.';
          errB.classList.add('show');
          console.error('Login error:', err);
        });
    }
  </script>

  <script src="js/notifications.js"></script>
</body>

</html>