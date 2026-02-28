<?php
require_once '../backend/session.php';
checkSession('CASHIER');
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>SmartBiz — Cashier Dashboard</title>
  <link rel="stylesheet" href="../css/notifications.css">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.3/font/bootstrap-icons.min.css"
    rel="stylesheet" />
  <link
    href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=Plus+Jakarta+Sans:wght@300;400;500;600&display=swap"
    rel="stylesheet" />
  <style>
    :root {
      --sb-bg: var(--card);
      --sb-border: var(--border);
      --sb-text: var(--muted);
      --sb-active-bg: var(--blue-l);
      --sb-active: var(--blue);
      --sb-hover: var(--subtle);
      --sb-w: 240px;
      --sb-w-col: 64px;
      --bg: #f8fafc;
      --card: #ffffff;
      --border: #e2e8f0;
      --text: #0f172a;
      --muted: #64748b;
      --subtle: #f1f5f9;
      --blue: #3b82f6;
      --blue-d: #1d4ed8;
      --blue-l: #dbeafe;
      --green: #10b981;
      --green-d: #059669;
      --green-l: #d1fae5;
      --red: #ef4444;
      --red-l: #fee2e2;
      --amber: #f59e0b;
      --amber-l: #fef3c7;
      --r: 12px;
      --r-sm: 8px;
      --shadow: 0 1px 3px rgba(0, 0, 0, 0.08), 0 1px 2px rgba(0, 0, 0, 0.05);
      --shadow-md: 0 4px 16px rgba(0, 0, 0, 0.08);
    }

    [data-theme="dark"] {
      --bg: #0f172a;
      --card: #1e293b;
      --border: #334155;
      --text: #f8fafc;
      --muted: #94a3b8;
      --subtle: #273548;
      --shadow: 0 1px 3px rgba(0, 0, 0, .5);
      --shadow-md: 0 4px 24px rgba(0, 0, 0, .7);
      --blue-l: rgba(59, 130, 246, 0.15);
      --green-l: rgba(16, 185, 129, 0.15);
      --red-l: rgba(239, 68, 68, 0.15);
      --amber-l: rgba(245, 158, 11, 0.15);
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
      background: var(--bg);
      color: var(--text);
      display: flex;
      min-height: 100vh;
      overflow-x: hidden;
    }

    /* ─── SIDEBAR ─── */
    .sidebar {
      width: var(--sb-w);
      height: 100vh;
      background: var(--sb-bg);
      border-right: 1px solid var(--sb-border);
      display: flex;
      flex-direction: column;
      position: fixed;
      top: 0;
      left: 0;
      z-index: 200;
      transition: width .25s cubic-bezier(.4, 0, .2, 1);
      /* overflow-y: auto; */
      overflow-x: hidden;
    }

    .sidebar::-webkit-scrollbar {
      width: 5px;
    }

    .sidebar::-webkit-scrollbar-thumb {
      background: rgba(0, 0, 0, 0.1);
      border-radius: 10px;
    }

    [data-theme="dark"] .sidebar::-webkit-scrollbar-thumb {
      background: rgba(255, 255, 255, 0.1);
    }

    .sidebar.col {
      width: var(--sb-w-col);
    }

    .sb-brand {
      height: 64px;
      padding: 0 16px;
      display: flex;
      align-items: center;
      gap: 12px;
      border-bottom: 1px solid var(--sb-border);
      flex-shrink: 0;
      position: relative;
    }

    .logo-mark {
      width: 36px;
      height: 36px;
      background: linear-gradient(135deg, var(--blue), #0ea5e9);
      border-radius: 9px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-family: 'Syne', sans-serif;
      font-weight: 800;
      font-size: 14px;
      color: #fff;
      flex-shrink: 0;
    }

    .brand-txt {
      overflow: hidden;
      white-space: nowrap;
      transition: opacity .2s;
    }

    .sidebar.col .brand-txt {
      opacity: 0;
      pointer-events: none;
    }

    .brand-name {
      font-family: 'Syne', sans-serif;
      font-size: 17px;
      font-weight: 700;
      color: var(--text);
      letter-spacing: -.3px;
    }

    .brand-name span {
      color: var(--blue);
    }

    .brand-sub {
      font-size: 10px;
      color: var(--sb-text);
    }

    .sb-toggle {
      position: absolute;
      top: 20px;
      right: -13px;
      width: 26px;
      height: 26px;
      background: var(--card);
      border: 1.5px solid var(--border);
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      color: var(--muted);
      font-size: 11px;
      transition: background .15s, color .15s, transform .25s;
      box-shadow: var(--shadow);
      z-index: 5;
    }

    .sb-toggle:hover {
      background: var(--blue);
      color: #fff;
      border-color: var(--blue);
    }

    .sidebar.col .sb-toggle {
      transform: rotate(180deg);
    }

    .sb-nav {
      flex: 1;
      padding: 12px 8px;
      /* overflow-y: auto; */
      overflow-x: hidden;
    }

    .nav-lbl {
      font-size: 10px;
      font-weight: 600;
      text-transform: uppercase;
      letter-spacing: 1px;
      color: var(--muted);
      padding: 12px 12px 6px;
      white-space: nowrap;
    }

    .sidebar.col .nav-lbl {
      opacity: 0;
    }

    .nav-a {
      display: flex;
      align-items: center;
      gap: 10px;
      padding: 9px 12px;
      border-radius: var(--r-sm);
      color: var(--sb-text);
      text-decoration: none;
      font-size: 13.5px;
      font-weight: 500;
      white-space: nowrap;
      overflow: hidden;
      transition: background .15s, color .15s;
      position: relative;
      margin-bottom: 1px;
    }

    .nav-a i {
      font-size: 17px;
      flex-shrink: 0;
      width: 20px;
      text-align: center;
    }

    .nav-a:hover {
      background: var(--sb-hover);
      color: var(--text);
    }

    .nav-a.active {
      background: var(--sb-active-bg);
      color: var(--blue);
      font-weight: 600;
    }

    .sb-footer {
      padding: 12px 8px;
      border-top: 1px solid var(--sb-border);
      flex-shrink: 0;
    }

    .user-row {
      display: flex;
      align-items: center;
      gap: 10px;
      padding: 8px 10px;
      border-radius: var(--r-sm);
      cursor: pointer;
      transition: background .15s;
      text-decoration: none;
    }

    .avatar {
      width: 34px;
      height: 34px;
      border-radius: 50%;
      background: linear-gradient(135deg, var(--blue), #0ea5e9);
      display: flex;
      align-items: center;
      justify-content: center;
      font-family: 'Syne', sans-serif;
      font-weight: 700;
      font-size: 12px;
      color: #fff;
      flex-shrink: 0;
    }

    .u-name {
      font-size: 13px;
      font-weight: 600;
      color: var(--text);
    }

    .u-role {
      font-size: 10px;
      color: var(--blue);
      font-weight: 600;
    }

    /* ─── MAIN ─── */
    .main {
      margin-left: var(--sb-w);
      flex: 1;
      display: flex;
      flex-direction: column;
      transition: margin-left .25s cubic-bezier(.4, 0, .2, 1);
      min-width: 0;
    }

    body.col-mode .main {
      margin-left: var(--sb-w-col);
    }

    /* ─── TOPBAR ─── */
    .topbar {
      height: 64px;
      background: var(--card);
      border-bottom: 1px solid var(--border);
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 0 28px;
      position: sticky;
      top: 0;
      z-index: 100;
    }

    .topbar h1 {
      font-family: 'Syne', sans-serif;
      font-size: 20px;
      font-weight: 700;
    }

    .top-right {
      display: flex;
      align-items: center;
      gap: 12px;
    }

    .icon-btn {
      width: 38px;
      height: 38px;
      border-radius: var(--r-sm);
      background: var(--subtle);
      border: 1px solid var(--border);
      display: flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      color: var(--muted);
      font-size: 17px;
      transition: all .15s;
    }

    .icon-btn:hover {
      color: var(--blue);
      border-color: var(--blue);
      background: var(--blue-l);
    }

    /* ─── CONTENT ─── */
    .content {
      padding: 24px 28px;
      flex: 1;
    }

    .welcome-row {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 24px;
    }

    .welcome-txt h2 {
      font-family: 'Syne', sans-serif;
      font-size: 24px;
      font-weight: 700;
      margin-bottom: 4px;
    }

    .welcome-txt p {
      font-size: 14px;
      color: var(--muted);
    }

    /* ─── STATS ─── */
    .stats-row {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 20px;
      margin-bottom: 24px;
    }

    .stat-card {
      background: var(--card);
      border: 1px solid var(--border);
      border-radius: var(--r);
      padding: 24px;
      display: flex;
      flex-direction: column;
      position: relative;
      overflow: hidden;
      box-shadow: var(--shadow);
    }

    .stat-card i.bg-icon {
      position: absolute;
      right: -10px;
      bottom: -10px;
      font-size: 90px;
      opacity: 0.05;
      color: var(--blue);
    }

    .stat-top {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 12px;
    }

    .stat-icon {
      width: 44px;
      height: 44px;
      border-radius: 12px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 20px;
    }

    .stat-val {
      font-family: 'Syne', sans-serif;
      font-size: 28px;
      font-weight: 800;
      margin-bottom: 4px;
    }

    .stat-lbl {
      font-size: 13px;
      color: var(--muted);
      font-weight: 500;
    }

    .stat-trend {
      font-size: 11px;
      font-weight: 700;
      padding: 4px 8px;
      border-radius: 100px;
    }

    /* ─── GRID ─── */
    .dashboard-grid {
      display: grid;
      grid-template-columns: 1fr 400px;
      gap: 20px;
    }

    .panel {
      background: var(--card);
      border: 1px solid var(--border);
      border-radius: var(--r);
      box-shadow: var(--shadow);
      display: flex;
      flex-direction: column;
    }

    .panel-head {
      padding: 16px 20px;
      border-bottom: 1px solid var(--border);
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .panel-title {
      font-family: 'Syne', sans-serif;
      font-size: 16px;
      font-weight: 700;
    }

    .panel-link {
      font-size: 12.5px;
      font-weight: 600;
      color: var(--blue);
      text-decoration: none;
    }

    .tbl-wrap {
      overflow-x: auto;
    }

    table {
      width: 100%;
      border-collapse: collapse;
    }

    th {
      text-align: left;
      padding: 12px 20px;
      font-size: 11px;
      text-transform: uppercase;
      color: var(--muted);
      letter-spacing: .5px;
      border-bottom: 1px solid var(--border);
    }

    td {
      padding: 14px 20px;
      font-size: 13.5px;
      border-bottom: 1px solid var(--border);
    }

    tr:last-child td {
      border-bottom: none;
    }

    .badge {
      display: inline-flex;
      padding: 3px 10px;
      border-radius: 100px;
      font-size: 11px;
      font-weight: 700;
    }

    .b-paid {
      background: var(--green-l);
      color: var(--green-d);
    }

    .b-pending {
      background: var(--amber-l);
      color: var(--amber);
    }

    .stock-item {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 14px 20px;
      border-bottom: 1px solid var(--border);
    }

    .stock-item:last-child {
      border-bottom: none;
    }

    .stock-n {
      font-size: 14px;
      font-weight: 500;
    }

    .stock-v {
      font-family: 'Syne', sans-serif;
      font-weight: 700;
      font-size: 14px;
    }

    .v-ok {
      color: var(--green);
    }

    .v-low {
      color: var(--amber);
    }

    .v-out {
      color: var(--red);
    }

    .btn {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      padding: 10px 20px;
      border-radius: var(--r-sm);
      font-family: inherit;
      font-size: 14px;
      font-weight: 700;
      cursor: pointer;
      border: none;
      transition: all .2s;
      text-decoration: none;
    }

    .btn-primary {
      background: var(--blue);
      color: #fff;
      box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
    }

    .btn-primary:hover {
      background: var(--blue-d);
      transform: translateY(-1px);
    }

    @keyframes fadeUp {
      from {
        opacity: 0;
        transform: translateY(10px);
      }

      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    @media(max-width:1100px) {
      .stats-row {
        grid-template-columns: repeat(2, 1fr);
      }

      .dashboard-grid {
        grid-template-columns: 1fr;
      }
    }

    @media(max-width:768px) {
      .sidebar {
        transform: translateX(-100%);
        z-index: 1000;
        box-shadow: 10px 0 30px rgba(0, 0, 0, 0.2);
        transition: transform .3s cubic-bezier(.4, 0, .2, 1);
      }

      .sidebar.mob-open {
        transform: translateX(0);
      }

      .sidebar .sb-toggle {
        display: none;
      }

      .main {
        margin-left: 0 !important;
      }

      .topbar {
        padding: 0 16px;
      }

      .hamburger {
        display: flex !important;
      }

      .sb-backdrop {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0, 0, 0, 0.5);
        backdrop-filter: blur(4px);
        z-index: 900;
      }

      .sb-backdrop.show {
        display: block;
      }

      .stats-row {
        grid-template-columns: 1fr;
      }

      .welcome-row {
        flex-direction: column;
        align-items: flex-start;
        gap: 16px;
      }

      .topbar h1 {
        font-size: 18px;
      }
    }

    .hamburger {
      display: none;
      width: 40px;
      height: 40px;
      border-radius: 8px;
      background: var(--subtle);
      border: 1px solid var(--border);
      align-items: center;
      justify-content: center;
      font-size: 20px;
      cursor: pointer;
      color: var(--text);
      margin-right: 12px;
    }
  </style>
</head>

<body>
  <aside class="sidebar" id="sidebar">
    <div class="sb-brand">
      <div class="logo-mark">SB</div>
      <div class="brand-txt">
        <div class="brand-name">Smart<span>Biz</span></div>
        <div class="brand-sub">Cashier Portal</div>
      </div>
      <div class="sb-toggle" onclick="toggleSidebar()"><i class="bi bi-chevron-left"></i></div>
    </div>
    <nav class="sb-nav">
      <div class="nav-lbl">My Workspace</div>
      <a class="nav-a active" href="cashier-dashboard.php"><i class="bi bi-grid-1x2-fill"></i><span
          class="lbl">Dashboard</span></a>
      <a class="nav-a" href="cashier-record-sale.php"><i class="bi bi-cart-plus-fill"></i><span class="lbl">Record
          Sale</span></a>
      <a class="nav-a" href="cashier-sales.php"><i class="bi bi-receipt"></i><span class="lbl">My Sales</span></a>

      <div class="nav-lbl">Inventory</div>
      <a class="nav-a" href="cashier-products.php"><i class="bi bi-box-seam"></i><span class="lbl">View
          Products</span></a>
      <a class="nav-a" href="cashier-expenses.php"><i class="bi bi-wallet2"></i><span class="lbl">Expenses</span></a>
    </nav>
    <div class="sb-footer">
      <a href="logout.php" class="user-row">
        <div class="avatar">AM</div>
        <div class="user-inf">
          <div class="u-name">Alice Mukamana</div>
          <div class="u-role">Cashier</div>
        </div>
      </a>
    </div>
  </aside>

  <!-- ══ MAIN ══ -->
  <div class="sb-backdrop" id="sbBackdrop" onclick="toggleMobileMenu()"></div>
  <div class="main">
    <div class="topbar">
      <div style="display:flex; align-items:center;">
        <div class="hamburger" onclick="toggleMobileMenu()">
          <i class="bi bi-list"></i>
        </div>
        <h1>Dashboard</h1>
      </div>
      <div class="top-right">
        <div style="position:relative;">
          <div class="icon-btn" onclick="toggleNotifs(event)">
            <i class="bi bi-bell"></i>
            <span class="ndot" id="notifDot"></span>
          </div>
          <div class="notif-dropdown" id="notifDrop" onclick="event.stopPropagation()">
            <div class="notif-head">
              <h4>Notifications</h4>
              <span class="badge b-green">4 New</span>
            </div>
            <div class="notif-list" id="notifList">
              <!-- Rendered by JS -->
            </div>
            <div class="notif-foot">
              <a href="#">Clear All Notifications</a>
            </div>
          </div>
        </div>
        <a href="cashier-settings.php" class="icon-btn" title="Settings"><i class="bi bi-gear"></i></a>
        <div class="icon-btn" onclick="toggleTheme()"><i class="bi bi-moon-stars" id="themeIcon"></i></div>
      </div>
    </div>

    <div class="content">
      <div class="welcome-row">
        <div class="welcome-txt">
          <h2 id="greeting">Good morning, Alice 👋</h2>
          <p>Here's what's happening with your store today.</p>
        </div>
        <a href="cashier-record-sale.php" class="btn btn-primary"><i class="bi bi-plus-lg"></i> New Sale</a>
      </div>

      <div class="stats-row">
        <div class="stat-card">
          <i class="bi bi-cart bg-icon"></i>
          <div class="stat-top">
            <div class="stat-icon" style="background:rgba(59,130,246,0.15); color:var(--blue);"><i
                class="bi bi-cart-check"></i></div>
            <span class="stat-trend v-up" style="background:rgba(16,185,129,0.15); color:var(--green);">—</span>
          </div>
          <div class="stat-val" id="statSalesToday">0</div>
          <div class="stat-lbl">Sales (Live)</div>
        </div>
        <div class="stat-card">
          <i class="bi bi-cash bg-icon"></i>
          <div class="stat-top">
            <div class="stat-icon" style="background:rgba(16,185,129,0.15); color:var(--green);"><i
                class="bi bi-wallet2"></i></div>
            <span class="stat-trend v-up" style="background:rgba(16,185,129,0.15); color:var(--green);">—</span>
          </div>
          <div class="stat-val" id="statRevenue">RWF 0</div>
          <div class="stat-lbl">Revenue (Live)</div>
        </div>
        <div class="stat-card">
          <i class="bi bi-box bg-icon"></i>
          <div class="stat-top">
            <div class="stat-icon" style="background:rgba(245,158,11,0.15); color:var(--amber);"><i
                class="bi bi-box-seam"></i></div>
          </div>
          <div class="stat-val" id="statStock">0</div>
          <div class="stat-lbl">Items Available</div>
        </div>
      </div>

      <div class="dashboard-grid">
        <div class="panel">
          <div class="panel-head">
            <span class="panel-title">My Recent Sales</span>
            <a href="cashier-sales.php" class="panel-link">View all <i class="bi bi-chevron-right"></i></a>
          </div>
          <div class="tbl-wrap">
            <table>
              <thead>
                <tr>
                  <th>Invoice</th>
                  <th>Amount</th>
                  <th>Status</th>
                </tr>
              </thead>
              <tbody>
              <tbody id="recentSalesBody">
                <tr><td colspan="3" style="text-align:center;padding:20px;">Loading...</td></tr>
              </tbody>
              </tbody>
            </table>
          </div>
        </div>

        <div class="panel">
          <div class="panel-head">
            <span class="panel-title">Stock Status</span>
            <a href="cashier-products.php" class="panel-link">Inventory <i class="bi bi-chevron-right"></i></a>
          </div>
          <div>
          <div id="stockBody">
            <div style="text-align:center;padding:20px;color:var(--muted);">Loading stock...</div>
          </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <script src="../js/notifications.js"></script>
  <script>
    function toggleTheme() {
      const isDark = document.documentElement.getAttribute('data-theme') === 'dark';
      const newTheme = isDark ? 'light' : 'dark';
      document.documentElement.setAttribute('data-theme', newTheme);
      localStorage.setItem('theme_pref', newTheme);
      const icon = document.getElementById('themeIcon');
      if (icon) icon.className = isDark ? 'bi bi-moon-stars' : 'bi bi-sun-fill';
    }

    function toggleSidebar() {
      document.getElementById('sidebar').classList.toggle('col');
      document.body.classList.toggle('col-mode');
      localStorage.setItem('sb_col', document.getElementById('sidebar').classList.contains('col') ? '1' : '0');
    }

    window.addEventListener('DOMContentLoaded', () => {
      const t = localStorage.getItem('theme_pref');
      if (t === 'dark' || (t === 'system' && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
        document.documentElement.setAttribute('data-theme', 'dark');
        const icon = document.getElementById('themeIcon');
        if (icon) icon.className = 'bi bi-sun-fill';
      }

      // Update greeting based on time of day
      function updateGreeting() {
        const now = new Date();
        const hour = now.getHours();
        const greetingEl = document.getElementById('greeting');
        
        let greeting;
        if (hour < 12) {
          greeting = 'Good morning';
        } else if (hour < 17) {
          greeting = 'Good afternoon';
        } else {
          greeting = 'Good evening';
        }
        
        if (greetingEl) {
          greetingEl.textContent = `${greeting}, Alice 👋`;
        }
      }

      // Update greeting immediately
      updateGreeting();
      
      // Update greeting every minute
      setInterval(updateGreeting, 60000);
      
      if (localStorage.getItem('sb_col') === '1') {
        document.getElementById('sidebar').classList.add('col');
        document.body.classList.add('col-mode');
      }
      loadDashboard();
    });

    function loadDashboard() {
      fetch('../backend/api.php/dashboard')
        .then(res => res.json())
        .then(data => {
          if (data.success) {
            const d = data.data;
            const stats = d.stats;
            const fmt = n => 'RWF ' + Number(n).toLocaleString();
            
            document.getElementById('statSalesToday').textContent = stats.total_sales;
            document.getElementById('statRevenue').textContent = fmt(stats.total_revenue);
            document.getElementById('statStock').textContent = stats.total_products;

            // Recent Sales
            const rsBody = document.getElementById('recentSalesBody');
            if (d.recent_sales.length === 0) {
              rsBody.innerHTML = '<tr><td colspan="3" style="text-align:center;padding:20px;">No recent sales</td></tr>';
            } else {
              rsBody.innerHTML = d.recent_sales.map(s => `
                <tr>
                  <td>#${s.invoice_no}</td>
                  <td style="font-weight:700;">${fmt(s.final_amount)}</td>
                  <td><span class="badge b-paid">Paid</span></td>
                </tr>
              `).join('');
            }

            // Stock Status
            const sBody = document.getElementById('stockBody');
            if (d.low_stock_products.length === 0) {
              sBody.innerHTML = '<div style="text-align:center;padding:20px;color:var(--muted);">All items in good stock</div>';
            } else {
              sBody.innerHTML = d.low_stock_products.map(p => {
                let cls = 'v-ok';
                let icon = '';
                if (p.stock_quantity === 0) { cls = 'v-out'; icon = ' ✕'; }
                else if (p.stock_quantity <= 3) { cls = 'v-low'; icon = ' ⚠'; }
                
                return `
                  <div class="stock-item">
                    <span class="stock-n">${p.product_name}</span>
                    <span class="stock-v ${cls}">${p.stock_quantity} pcs${icon}</span>
                  </div>
                `;
              }).join('');
            }
          }
        });
    }

    function toggleMobileMenu() {
      const sb = document.getElementById('sidebar');
      const backdrop = document.getElementById('sbBackdrop');
      sb.classList.toggle('mob-open');
      backdrop.classList.toggle('show');
    }
  </script>
</body>

</html>