<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>SmartBiz â€” Settings</title>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.3/font/bootstrap-icons.min.css"
    rel="stylesheet" />
  <link
    href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=Plus+Jakarta+Sans:wght@300;400;500;600&display=swap"
    rel="stylesheet" />
  <link href="../css/notifications.css" rel="stylesheet">
  <style>
    :root {
      --sb-bg: var(--card);
      --sb-border: var(--border);
      --sb-text: var(--muted);
      --sb-active-bg: var(--green-l);
      --sb-hover: var(--subtle);
      --sb-w: 240px;
      --sb-w-col: 64px;
      --bg: #f8fafc;
      --card: #fff;
      --border: #e2e8f0;
      --text: #0f172a;
      --muted: #64748b;
      --subtle: #f1f5f9;
      --green: #10b981;
      --green-d: #059669;
      --green-l: #d1fae5;
      --blue: #3b82f6;
      --blue-l: #dbeafe;
      --red: #ef4444;
      --red-l: #fee2e2;
      --amber: #f59e0b;
      --amber-l: #fef3c7;
      --purple: #8b5cf6;
      --purple-l: #ede9fe;
      --r: 12px;
      --r-sm: 8px;
      --shadow: 0 1px 3px rgba(0, 0, 0, .07), 0 1px 2px rgba(0, 0, 0, .05);
      --shadow-md: 0 4px 24px rgba(0, 0, 0, .09);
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
      --green-l: rgba(16, 185, 129, 0.15);
      --blue-l: rgba(59, 130, 246, 0.15);
      --red-l: rgba(239, 68, 68, 0.15);
      --amber-l: rgba(245, 158, 11, 0.15);
      --purple-l: rgba(139, 92, 246, 0.15);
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
      background: linear-gradient(135deg, var(--green), #0ea5e9);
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
      color: var(--green);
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
      background: var(--green);
      color: #fff;
      border-color: var(--green);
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
      transition: opacity .15s;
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

    .nav-a .lbl {
      transition: opacity .15s;
      flex: 1;
    }

    .sidebar.col .nav-a .lbl {
      opacity: 0;
    }

    .nav-a:hover {
      background: var(--sb-hover);
      color: var(--text);
    }

    .nav-a.active {
      background: var(--sb-active-bg);
      color: var(--green);
      font-weight: 600;
    }

    .nav-a.active::before {
      content: '';
      position: absolute;
      left: 0;
      top: 6px;
      bottom: 6px;
      width: 3px;
      background: var(--green);
      border-radius: 0 3px 3px 0;
    }

    .sidebar.col .nav-a {
      justify-content: center;
    }

    .sidebar.col .nav-a[data-tip]::after {
      content: attr(data-tip);
      position: absolute;
      left: calc(var(--sb-w-col) + 8px);
      background: #1f2937;
      color: #f9fafb;
      font-size: 12px;
      padding: 5px 10px;
      border-radius: 6px;
      white-space: nowrap;
      opacity: 0;
      pointer-events: none;
      transition: opacity .15s;
      box-shadow: var(--shadow-md);
    }

    .sidebar.col .nav-a[data-tip]:hover::after {
      opacity: 1;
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

    .user-row:hover {
      background: var(--sb-hover);
    }

    .av {
      width: 34px;
      height: 34px;
      border-radius: 50%;
      background: linear-gradient(135deg, var(--green), #0ea5e9);
      display: flex;
      align-items: center;
      justify-content: center;
      font-family: 'Syne', sans-serif;
      font-weight: 700;
      font-size: 12px;
      color: #fff;
      flex-shrink: 0;
    }

    .user-inf {
      flex: 1;
      min-width: 0;
      transition: opacity .15s;
    }

    .sidebar.col .user-inf {
      opacity: 0;
    }

    .u-name {
      font-size: 13px;
      font-weight: 600;
      color: var(--text);
    }

    .u-role {
      font-size: 10px;
      color: var(--green);
      font-weight: 600;
      text-transform: uppercase;
      letter-spacing: .5px;
    }

    .u-out {
      color: #4b5563;
      font-size: 15px;
      transition: color .15s, opacity .15s;
    }

    .user-row:hover .u-out {
      color: var(--red);
    }

    .sidebar.col .u-out {
      opacity: 0;
    }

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
      letter-spacing: -.3px;
    }

    .topbar p {
      font-size: 12px;
      color: var(--muted);
    }

    .top-right {
      display: flex;
      align-items: center;
      gap: 10px;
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
      color: var(--text);
      border-color: var(--green);
      background: var(--green-l);
    }

    .content {
      flex: 1;
      padding: 24px 28px;
    }

    .btn {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      padding: 9px 16px;
      border-radius: var(--r-sm);
      font-family: 'Plus Jakarta Sans', sans-serif;
      font-size: 13px;
      font-weight: 600;
      cursor: pointer;
      border: none;
      transition: all .15s;
      text-decoration: none;
      white-space: nowrap;
    }

    .btn-primary {
      background: var(--green);
      color: #fff;
      box-shadow: 0 2px 8px rgba(16, 185, 129, .25);
    }

    .btn-primary:hover {
      background: var(--green-d);
      transform: translateY(-1px);
    }

    .btn-ghost {
      background: var(--subtle);
      color: var(--muted);
      border: 1px solid var(--border);
    }

    .btn-ghost:hover {
      border-color: var(--green);
      color: var(--green);
      background: var(--green-l);
    }

    .btn-danger {
      background: var(--red-l);
      color: var(--red);
      border: 1px solid #fecaca;
    }

    .btn-danger:hover {
      background: var(--red);
      color: #fff;
    }

    /* settings layout */
    .settings-layout {
      display: grid;
      grid-template-columns: 220px 1fr;
      gap: 20px;
      align-items: start;
    }

    .settings-nav {
      background: var(--card);
      border: 1px solid var(--border);
      border-radius: var(--r);
      box-shadow: var(--shadow);
      overflow: hidden;
      position: sticky;
      top: 84px;
      animation: fadeUp .4s ease both;
    }

    .snav-item {
      display: flex;
      align-items: center;
      gap: 10px;
      padding: 12px 16px;
      cursor: pointer;
      color: var(--muted);
      font-size: 13.5px;
      font-weight: 500;
      border-left: 3px solid transparent;
      transition: all .15s;
    }

    .snav-item:hover {
      background: var(--subtle);
      color: var(--text);
    }

    .snav-item.active {
      background: var(--green-l);
      color: var(--green-d);
      border-left-color: var(--green);
      font-weight: 600;
    }

    .snav-item i {
      font-size: 16px;
      width: 18px;
      text-align: center;
    }

    .snav-divider {
      height: 1px;
      background: var(--border);
      margin: 6px 0;
    }

    /* settings panels */
    .settings-content {
      display: flex;
      flex-direction: column;
      gap: 20px;
    }

    .settings-panel {
      background: var(--card);
      border: 1px solid var(--border);
      border-radius: var(--r);
      box-shadow: var(--shadow);
      overflow: hidden;
      animation: fadeUp .4s ease both;
      display: none;
    }

    .settings-panel.active {
      display: block;
    }

    .sp-head {
      padding: 18px 22px;
      border-bottom: 1px solid var(--border);
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .sp-head-icon {
      width: 38px;
      height: 38px;
      border-radius: 9px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 17px;
    }

    .sp-head h3 {
      font-family: 'Syne', sans-serif;
      font-size: 16px;
      font-weight: 700;
    }

    .sp-head p {
      font-size: 12px;
      color: var(--muted);
      margin-top: 1px;
    }

    .sp-body {
      padding: 22px;
    }

    .sf {
      margin-bottom: 18px;
    }

    .sf:last-child {
      margin-bottom: 0;
    }

    .sf label {
      display: block;
      font-size: 11px;
      font-weight: 600;
      text-transform: uppercase;
      letter-spacing: .7px;
      color: var(--muted);
      margin-bottom: 6px;
    }

    .sf input,
    .sf select,
    .sf textarea {
      width: 100%;
      background: var(--card);
      border: 1.5px solid var(--border);
      border-radius: var(--r-sm);
      padding: 10px 14px;
      color: var(--text);
      font-family: 'Plus Jakarta Sans', sans-serif;
      font-size: 14px;
      outline: none;
      transition: border-color .2s;
      resize: vertical;
    }

    .sf input:focus,
    .sf select:focus,
    .sf textarea:focus {
      border-color: var(--green);
      box-shadow: 0 0 0 3px rgba(16, 185, 129, .1);
    }

    .srow {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 14px;
    }

    .sp-foot {
      padding: 14px 22px;
      border-top: 1px solid var(--border);
      background: var(--subtle);
      display: flex;
      justify-content: flex-end;
      gap: 8px;
    }

    /* profile card at top */
    .profile-card {
      background: linear-gradient(135deg, var(--sb-bg), #1f2937);
      border: 1px solid var(--sb-border);
      border-radius: var(--r);
      padding: 24px 22px;
      display: flex;
      align-items: center;
      gap: 18px;
      margin-bottom: 0;
      animation: fadeUp .4s ease both;
    }

    .pc-av {
      width: 64px;
      height: 64px;
      border-radius: 50%;
      background: linear-gradient(135deg, var(--green), #0ea5e9);
      display: flex;
      align-items: center;
      justify-content: center;
      font-family: 'Syne', sans-serif;
      font-weight: 800;
      font-size: 22px;
      color: #fff;
      flex-shrink: 0;
      border: 3px solid rgba(255, 255, 255, .1);
    }

    .pc-info {
      flex: 1;
    }

    .pc-name {
      font-family: 'Syne', sans-serif;
      font-size: 20px;
      font-weight: 700;
      color: #f9fafb;
    }

    .pc-detail {
      font-size: 13px;
      color: #9ca3af;
      margin-top: 3px;
    }

    .pc-badge {
      display: inline-flex;
      align-items: center;
      gap: 5px;
      background: var(--green-l);
      color: var(--green-d);
      padding: 3px 10px;
      border-radius: 100px;
      font-size: 11px;
      font-weight: 700;
      margin-top: 8px;
    }

    /* toggle switch */
    .toggle-row {
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 13px 0;
      border-bottom: 1px solid var(--border);
    }

    .toggle-row:last-child {
      border-bottom: none;
    }

    .toggle-info {
      flex: 1;
    }

    .toggle-title {
      font-size: 13.5px;
      font-weight: 600;
    }

    .toggle-desc {
      font-size: 12px;
      color: var(--muted);
      margin-top: 2px;
    }

    .toggle {
      position: relative;
      width: 44px;
      height: 24px;
      flex-shrink: 0;
    }

    .toggle input {
      display: none;
    }

    .toggle-track {
      position: absolute;
      inset: 0;
      background: #d1d5db;
      border-radius: 100px;
      cursor: pointer;
      transition: background .2s;
    }

    .toggle input:checked~.toggle-track {
      background: var(--green);
    }

    .toggle-thumb {
      position: absolute;
      top: 3px;
      left: 3px;
      width: 18px;
      height: 18px;
      background: #fff;
      border-radius: 50%;
      box-shadow: 0 1px 4px rgba(0, 0, 0, .2);
      cursor: pointer;
      transition: left .2s;
    }

    .toggle input:checked~.toggle-thumb {
      left: 23px;
    }

    /* danger zone */
    .danger-zone {
      border: 1px solid #fecaca;
      border-radius: var(--r);
      overflow: hidden;
    }

    .dz-head {
      background: var(--red-l);
      padding: 14px 18px;
      display: flex;
      align-items: center;
      gap: 8px;
    }

    .dz-head i {
      color: var(--red);
      font-size: 17px;
    }

    .dz-head span {
      font-family: 'Syne', sans-serif;
      font-size: 14px;
      font-weight: 700;
      color: var(--red);
    }

    .dz-item {
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 14px 18px;
      border-top: 1px solid #fecaca;
      gap: 16px;
    }

    .dz-item-info {
      flex: 1;
    }

    .dz-item-title {
      font-size: 13.5px;
      font-weight: 600;
    }

    .dz-item-desc {
      font-size: 12px;
      color: var(--muted);
      margin-top: 2px;
    }

    /* success toast */
    .toast {
      position: fixed;
      bottom: 24px;
      right: 24px;
      background: var(--sb-bg);
      color: #f9fafb;
      padding: 12px 18px;
      border-radius: var(--r-sm);
      font-size: 13.5px;
      font-weight: 600;
      display: flex;
      align-items: center;
      gap: 8px;
      box-shadow: var(--shadow-md);
      z-index: 999;
      transform: translateY(80px);
      opacity: 0;
      transition: all .3s cubic-bezier(.4, 0, .2, 1);
    }

    .toast.show {
      transform: translateY(0);
      opacity: 1;
    }

    .toast i {
      color: var(--green);
      font-size: 17px;
    }

    @keyframes fadeUp {
      from {
        opacity: 0;
        transform: translateY(12px);
      }

      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    @media(max-width:1000px) {
      .settings-layout {
        grid-template-columns: 1fr;
      }

      .settings-nav {
        position: static;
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

      .profile-card {
        flex-direction: column;
        align-items: center;
        text-align: center;
        padding: 30px 20px;
      }

      .settings-layout {
        grid-template-columns: 1fr;
      }

      .srow {
        grid-template-columns: 1fr;
        gap: 0;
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
        <div class="brand-sub">Management Platform</div>
      </div>
      <div class="sb-toggle" onclick="toggleSidebar()"><i class="bi bi-chevron-left"></i></div>
    </div>
    <nav class="sb-nav">
      <div class="nav-lbl">Overview</div>
      <a class="nav-a" href="admin-dashboard.php" data-tip="Dashboard"><i class="bi bi-grid-1x2-fill"></i><span
          class="lbl">Dashboard</span></a>
      <div class="nav-lbl">Management</div>
      <a class="nav-a" href="products.php" data-tip="Products"><i class="bi bi-box-seam-fill"></i><span
          class="lbl">Products</span></a>
      <a class="nav-a" href="services.php" data-tip="Services"><i class="bi bi-wrench-adjustable-circle-fill"></i><span
          class="lbl">Services</span></a>
      <a class="nav-a" href="users.php" data-tip="Users"><i class="bi bi-people-fill"></i><span
          class="lbl">Users</span></a>
      <a class="nav-a" href="clients.php" data-tip="Clients"><i class="bi bi-person-lines-fill"></i><span
          class="lbl">Clients</span></a>
      <div class="nav-lbl">Finance</div>
      <a class="nav-a" href="sales.php" data-tip="Sales"><i class="bi bi-cart-fill"></i><span
          class="lbl">Sales</span></a>
      <a class="nav-a" href="expenses.php" data-tip="Expenses"><i class="bi bi-wallet2"></i><span
          class="lbl">Expenses</span></a>
      <a class="nav-a" href="profit-loss.php" data-tip="Profit & Loss"><i class="bi bi-graph-up-arrow"></i><span
          class="lbl">Profit & Loss</span></a>
      <div class="nav-lbl">Reports</div>
      <a class="nav-a" href="reports.php" data-tip="Reports"><i class="bi bi-file-earmark-bar-graph-fill"></i><span
          class="lbl">Reports</span></a>
      <div class="nav-lbl">Account</div>
      <a class="nav-a active" href="settings.php" data-tip="Settings"><i class="bi bi-gear-fill"></i><span
          class="lbl">Settings</span></a>
    </nav>
    <div class="sb-footer">
      <a href="logout.php" class="user-row">
        <div class="av">SK</div>
        <div class="user-inf">
          <div class="u-name">Shalom K.</div>
          <div class="u-role">Admin</div>
        </div>
        <i class="bi bi-box-arrow-right u-out"></i>
      </a>
    </div>
  </aside>

  <div class="sb-backdrop" id="sbBackdrop" onclick="toggleMobileMenu()"></div>
  <div class="main" id="mainWrap">
    <div class="topbar">
      <div style="display:flex; align-items:center;">
        <div class="hamburger" onclick="toggleMobileMenu()">
          <i class="bi bi-list"></i>
        </div>
        <div>
          <h1>Settings</h1>
          <p>Manage your account and business configuration</p>
        </div>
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
        <a href="settings.php" class="icon-btn" title="Settings"><i class="bi bi-gear"></i></a>
        <div class="icon-btn" onclick="toggleTheme()" title="Toggle Theme"><i class="bi bi-moon-stars"
            id="themeIcon"></i></div>
      </div>
    </div>

    <div class="content">

      <!-- Profile summary -->
      <div class="profile-card" style="margin-bottom:20px;">
        <div class="pc-av">SK</div>
        <div class="pc-info">
          <div class="pc-name">Shalom Kubwimbabazi</div>
          <div class="pc-detail">shalom.k Â· shalom@smartbiz.rw Â· 0788000001</div>
          <div class="pc-badge"><i class="bi bi-shield-lock-fill"></i> Administrator</div>
        </div>
        <button class="btn btn-ghost" style="color:#9ca3af;border-color:#374151;" onclick="switchTab('profile')"><i
            class="bi bi-pencil"></i> Edit Profile</button>
      </div>

      <div class="settings-layout">

        <!-- Settings nav -->
        <div class="settings-nav">
          <div class="snav-item active" onclick="switchTab('profile',this)"><i class="bi bi-person-fill"></i>My Profile
          </div>
          <div class="snav-item" onclick="switchTab('business',this)"><i class="bi bi-building"></i>Business Info</div>
          <div class="snav-divider"></div>
          <div class="snav-item" onclick="switchTab('security',this)"><i class="bi bi-shield-lock-fill"></i>Security
          </div>
          <div class="snav-item" onclick="switchTab('notifications',this)"><i class="bi bi-bell-fill"></i>Notifications
          </div>
          <div class="snav-item" onclick="switchTab('appearance',this)"><i class="bi bi-palette-fill"></i>Appearance
          </div>
          <div class="snav-divider"></div>
          <div class="snav-item" onclick="switchTab('danger',this)" style="color:var(--red);"><i
              class="bi bi-exclamation-triangle-fill"></i>Danger Zone</div>
        </div>

        <!-- Content panels -->
        <div class="settings-content">

          <!-- Profile -->
          <div class="settings-panel active" id="panel-profile">
            <div class="sp-head">
              <div class="sp-head-icon" style="background:var(--green-l);color:var(--green);"><i
                  class="bi bi-person-fill"></i></div>
              <div>
                <h3>My Profile</h3>
                <p>Update your personal information</p>
              </div>
            </div>
            <div class="sp-body">
              <div class="srow">
                <div class="sf"><label>First Name</label><input type="text" value="Shalom" /></div>
                <div class="sf"><label>Last Name</label><input type="text" value="Kubwimbabazi" /></div>
              </div>
              <div class="sf"><label>Username</label><input type="text" value="shalom.k" /></div>
              <div class="srow">
                <div class="sf"><label>Email Address</label><input type="email" value="shalom@smartbiz.rw" /></div>
                <div class="sf"><label>Phone Number</label><input type="tel" value="0788000001" /></div>
              </div>
            </div>
            <div class="sp-foot"><button class="btn btn-ghost">Discard</button><button class="btn btn-primary"
                onclick="showToast('Profile updated successfully!')"><i class="bi bi-check-lg"></i> Save
                Profile</button></div>
          </div>

          <!-- Business -->
          <div class="settings-panel" id="panel-business">
            <div class="sp-head">
              <div class="sp-head-icon" style="background:var(--blue-l);color:var(--blue);"><i
                  class="bi bi-building"></i></div>
              <div>
                <h3>Business Information</h3>
                <p>Details that appear on invoices and reports</p>
              </div>
            </div>
            <div class="sp-body">
              <div class="sf"><label>Business Name</label><input type="text" value="SmartBiz Karongi" /></div>
              <div class="srow">
                <div class="sf"><label>Business Type</label><select>
                    <option>Retail Shop</option>
                    <option>Wholesale</option>
                    <option>Service Business</option>
                    <option>Mixed</option>
                  </select></div>
                <div class="sf"><label>Registration No.</label><input type="text" placeholder="e.g. RCA-0001234" />
                </div>
              </div>
              <div class="srow">
                <div class="sf"><label>Province</label><select>
                    <option>Western Province</option>
                    <option>Kigali City</option>
                    <option>Eastern Province</option>
                    <option>Northern Province</option>
                    <option>Southern Province</option>
                  </select></div>
                <div class="sf"><label>District</label><input type="text" value="Karongi" /></div>
              </div>
              <div class="sf"><label>Address / Sector</label><input type="text"
                  placeholder="e.g. Bwishyura Sector, Rubengera" /></div>
              <div class="srow">
                <div class="sf"><label>Business Phone</label><input type="tel" value="0788000001" /></div>
                <div class="sf"><label>Business Email</label><input type="email" value="info@smartbiz.rw" /></div>
              </div>
              <div class="sf"><label>Currency</label>
                <select>
                  <option>RWF â€” Rwandan Franc</option>
                  <option>USD â€” US Dollar</option>
                  <option>EUR â€” Euro</option>
                </select>
              </div>
            </div>
            <div class="sp-foot"><button class="btn btn-ghost">Discard</button><button class="btn btn-primary"
                onclick="showToast('Business info saved!')"><i class="bi bi-check-lg"></i> Save Changes</button></div>
          </div>

          <!-- Security -->
          <div class="settings-panel" id="panel-security">
            <div class="sp-head">
              <div class="sp-head-icon" style="background:var(--purple-l);color:var(--purple);"><i
                  class="bi bi-shield-lock-fill"></i></div>
              <div>
                <h3>Security</h3>
                <p>Manage your password and access settings</p>
              </div>
            </div>
            <div class="sp-body">
              <div style="margin-bottom:22px;">
                <div style="font-family:'Syne',sans-serif;font-size:14px;font-weight:700;margin-bottom:14px;">Change
                  Password</div>
                <div class="sf"><label>Current Password</label><input type="password"
                    placeholder="Enter current password" /></div>
                <div class="srow">
                  <div class="sf"><label>New Password</label><input type="password" placeholder="Min. 8 characters" />
                  </div>
                  <div class="sf"><label>Confirm New Password</label><input type="password"
                      placeholder="Repeat new password" /></div>
                </div>
              </div>
              <div>
                <div style="font-family:'Syne',sans-serif;font-size:14px;font-weight:700;margin-bottom:4px;">Session
                  Management</div>
                <div style="font-size:12.5px;color:var(--muted);margin-bottom:14px;">Active sessions on this account
                </div>
                <div
                  style="background:var(--subtle);border-radius:var(--r-sm);padding:12px 16px;display:flex;align-items:center;justify-content:space-between;border:1px solid var(--border);">
                  <div style="display:flex;align-items:center;gap:10px;">
                    <div
                      style="width:36px;height:36px;background:var(--green-l);border-radius:8px;display:flex;align-items:center;justify-content:center;color:var(--green);font-size:16px;">
                      <i class="bi bi-laptop"></i>
                    </div>
                    <div>
                      <div style="font-size:13.5px;font-weight:600;">This device Â· Chrome on Windows</div>
                      <div style="font-size:12px;color:var(--muted);">Karongi, Rwanda Â· Active now</div>
                    </div>
                  </div>
                  <span
                    style="font-size:11px;font-weight:700;background:var(--green-l);color:var(--green-d);padding:3px 9px;border-radius:100px;">Current</span>
                </div>
              </div>
            </div>
            <div class="sp-foot"><button class="btn btn-ghost">Cancel</button><button class="btn btn-primary"
                onclick="showToast('Password changed successfully!')"><i class="bi bi-check-lg"></i> Update
                Password</button></div>
          </div>

          <!-- Notifications -->
          <div class="settings-panel" id="panel-notifications">
            <div class="sp-head">
              <div class="sp-head-icon" style="background:var(--amber-l);color:var(--amber);"><i
                  class="bi bi-bell-fill"></i></div>
              <div>
                <h3>Notifications</h3>
                <p>Choose what alerts you receive</p>
              </div>
            </div>
            <div class="sp-body">
              <div class="toggle-row">
                <div class="toggle-info">
                  <div class="toggle-title">New Sale Recorded</div>
                  <div class="toggle-desc">Get notified every time a sale is completed</div>
                </div>
                <label class="toggle">
                  <input type="checkbox" checked />
                  <span class="toggle-track"></span>
                  <span class="toggle-thumb"></span>
                </label>
              </div>
              <div class="toggle-row">
                <div class="toggle-info">
                  <div class="toggle-title">Low Stock Alert</div>
                  <div class="toggle-desc">Alert when product stock drops to 3 or below</div>
                </div>
                <label class="toggle">
                  <input type="checkbox" checked />
                  <span class="toggle-track"></span>
                  <span class="toggle-thumb"></span>
                </label>
              </div>
              <div class="toggle-row">
                <div class="toggle-info">
                  <div class="toggle-title">Daily Sales Summary</div>
                  <div class="toggle-desc">Receive a daily digest of sales activity</div>
                </div>
                <label class="toggle">
                  <input type="checkbox" checked />
                  <span class="toggle-track"></span>
                  <span class="toggle-thumb"></span>
                </label>
              </div>
              <div class="toggle-row">
                <div class="toggle-info">
                  <div class="toggle-title">New Expense Added</div>
                  <div class="toggle-desc">Notify when a new expense is recorded</div>
                </div>
                <label class="toggle">
                  <input type="checkbox" />
                  <span class="toggle-track"></span>
                  <span class="toggle-thumb"></span>
                </label>
              </div>
              <div class="toggle-row">
                <div class="toggle-info">
                  <div class="toggle-title">Monthly Report Ready</div>
                  <div class="toggle-desc">Alert when the monthly report is generated</div>
                </div>
                <label class="toggle">
                  <input type="checkbox" checked />
                  <span class="toggle-track"></span>
                  <span class="toggle-thumb"></span>
                </label>
              </div>
              <div class="toggle-row">
                <div class="toggle-info">
                  <div class="toggle-title">User Login Activity</div>
                  <div class="toggle-desc">Get notified of new logins to the system</div>
                </div>
                <label class="toggle">
                  <input type="checkbox" />
                  <span class="toggle-track"></span>
                  <span class="toggle-thumb"></span>
                </label>
              </div>
            </div>
            <div class="sp-foot"><button class="btn btn-primary"
                onclick="showToast('Notification preferences saved!')"><i class="bi bi-check-lg"></i> Save
                Preferences</button></div>
          </div>

          <!-- Appearance -->
          <div class="settings-panel" id="panel-appearance">
            <div class="sp-head">
              <div class="sp-head-icon" style="background:var(--blue-l);color:var(--blue);"><i
                  class="bi bi-palette-fill"></i></div>
              <div>
                <h3>Appearance</h3>
                <p>Customize how SmartBiz looks for you</p>
              </div>
            </div>
            <div class="sp-body">
              <div class="sf" style="margin-bottom:22px;">
                <label>Theme</label>
                <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:10px;margin-top:4px;">
                  <div onclick="selectTheme(this, 'light')"
                    style="border:2px solid var(--green);border-radius:var(--r-sm);padding:14px;cursor:pointer;text-align:center;background:var(--green-l);transition:all .2s;">
                    <div
                      style="width:40px;height:28px;border-radius:6px;background:#f8fafc;border:1px solid var(--border);margin:0 auto 8px;display:flex;align-items:center;justify-content:center;font-size:13px;color:#111827;">
                      <i class="bi bi-sun-fill"></i>
                    </div>
                    <div style="font-size:12px;font-weight:700;color:var(--green-d);">Light (Current)</div>
                  </div>
                  <div onclick="selectTheme(this, 'dark')"
                    style="border:2px solid var(--border);border-radius:var(--r-sm);padding:14px;cursor:pointer;text-align:center;background:var(--card);transition:all .2s;">
                    <div
                      style="width:40px;height:28px;border-radius:6px;background:#111827;border:1px solid var(--border);margin:0 auto 8px;display:flex;align-items:center;justify-content:center;font-size:13px;color:#f9fafb;">
                      <i class="bi bi-moon-fill"></i>
                    </div>
                    <div style="font-size:12px;font-weight:700;color:var(--muted);">Dark Mode</div>
                  </div>
                  <div onclick="selectTheme(this, 'system')"
                    style="border:2px solid var(--border);border-radius:var(--r-sm);padding:14px;cursor:pointer;text-align:center;background:var(--card);transition:all .2s;">
                    <div
                      style="width:40px;height:28px;border-radius:6px;background:#e2e8f0;border:1px solid var(--border);margin:0 auto 8px;display:flex;align-items:center;justify-content:center;font-size:13px;color:#334155;">
                      <i class="bi bi-circle-half"></i>
                    </div>
                    <div style="font-size:12px;font-weight:700;color:var(--muted);">System Default</div>
                  </div>
                </div>
              </div>
              <div class="sf">
                <label>Language</label>
                <select>
                  <option>English</option>
                  <option>Kinyarwanda</option>
                  <option>French</option>
                </select>
              </div>
              <div class="sf">
                <label>Date Format</label>
                <select>
                  <option>YYYY-MM-DD</option>
                  <option>DD/MM/YYYY</option>
                  <option>MM/DD/YYYY</option>
                </select>
              </div>
            </div>
            <div class="sp-foot"><button class="btn btn-primary" onclick="showToast('Appearance settings saved!')"><i
                  class="bi bi-check-lg"></i> Save</button></div>
          </div>

          <!-- Danger Zone -->
          <div class="settings-panel" id="panel-danger">
            <div class="sp-head">
              <div class="sp-head-icon" style="background:var(--red-l);color:var(--red);"><i
                  class="bi bi-exclamation-triangle-fill"></i></div>
              <div>
                <h3>Danger Zone</h3>
                <p>Irreversible actions â€” proceed with caution</p>
              </div>
            </div>
            <div class="sp-body" style="padding:0;">
              <div class="danger-zone">
                <div class="dz-head"><i class="bi bi-exclamation-triangle-fill"></i><span>Dangerous Actions</span></div>
                <div class="dz-item">
                  <div class="dz-item-info">
                    <div class="dz-item-title">Reset All Sales Data</div>
                    <div class="dz-item-desc">Permanently delete all sales records. This cannot be undone.</div>
                  </div>
                  <button class="btn btn-danger btn-sm"
                    onclick="if(confirm('Are you sure? This cannot be undone.'))showToast('Action cancelled â€” demo only.')"><i
                      class="bi bi-trash3"></i> Reset</button>
                </div>
                <div class="dz-item">
                  <div class="dz-item-info">
                    <div class="dz-item-title">Export All Data</div>
                    <div class="dz-item-desc">Download a full backup of all business data as a ZIP file.</div>
                  </div>
                  <button class="btn btn-ghost btn-sm" onclick="showToast('Backup export started!')"><i
                      class="bi bi-download"></i> Export</button>
                </div>
                <div class="dz-item">
                  <div class="dz-item-info">
                    <div class="dz-item-title">Delete Account</div>
                    <div class="dz-item-desc">Permanently remove this account and all associated data.</div>
                  </div>
                  <button class="btn btn-danger btn-sm"
                    onclick="if(confirm('This will permanently delete everything. Are you absolutely sure?'))alert('Protected â€” demo only.')"><i
                      class="bi bi-person-dash"></i> Delete</button>
                </div>
              </div>
            </div>
          </div>

        </div>
      </div>
    </div>
  </div>

  <!-- Toast -->
  <div class="toast" id="toast"><i class="bi bi-check-circle-fill"></i><span id="toastMsg">Saved!</span></div>

  <script>
    function switchTab(tab, el) {
      document.querySelectorAll('.settings-panel').forEach(p => p.classList.remove('active'));
      document.querySelectorAll('.snav-item').forEach(i => i.classList.remove('active'));
      document.getElementById('panel-' + tab).classList.add('active');
      if (el) el.classList.add('active');
      else { document.querySelectorAll('.snav-item').forEach(i => { if (i.onclick && i.onclick.toString().includes(`'${tab}'`)) i.classList.add('active'); }); }
    }

    function showToast(msg) {
      const t = document.getElementById('toast');
      document.getElementById('toastMsg').textContent = msg;
      t.classList.add('show');
      setTimeout(() => t.classList.remove('show'), 3000);
    }

    function toggleTheme() {
      const isDark = document.documentElement.getAttribute('data-theme') === 'dark';
      selectTheme(null, isDark ? 'light' : 'dark');
      const icon = document.getElementById('themeIcon');
      if (icon) icon.className = isDark ? 'bi bi-moon-stars' : 'bi bi-sun-fill';
    }

    function selectTheme(el, mode) {
      if (el) {
        Array.from(el.parentElement.children).forEach(d => { if (d.tagName === 'DIV') { d.style.borderColor = 'var(--border)'; d.style.background = 'var(--card)'; let textDiv = d.querySelector('div:last-child'); if (textDiv) textDiv.style.color = 'var(--muted)'; } });
        el.style.borderColor = 'var(--green)'; el.style.background = 'var(--green-l)'; let activeText = el.querySelector('div:last-child'); if (activeText) activeText.style.color = 'var(--green-d)';
      }

      if (mode === 'dark') {
        document.documentElement.setAttribute('data-theme', 'dark');
      } else if (mode === 'light') {
        document.documentElement.setAttribute('data-theme', 'light');
      } else {
        if (window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches) document.documentElement.setAttribute('data-theme', 'dark');
        else document.documentElement.setAttribute('data-theme', 'light');
      }
      localStorage.setItem('theme_pref', mode);
    }

    function toggleMobileMenu() {
      const sb = document.getElementById('sidebar');
      const backdrop = document.getElementById('sbBackdrop');
      sb.classList.toggle('mob-open');
      backdrop.classList.toggle('show');
    }

    window.addEventListener('DOMContentLoaded', () => {
      // Restore theme
      const t = localStorage.getItem('theme_pref');
      if (t === 'dark' || (t === 'system' && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
        document.documentElement.setAttribute('data-theme', 'dark');
        const icon = document.getElementById('themeIcon');
        if (icon) icon.className = 'bi bi-sun-fill';
      }

      if (localStorage.getItem('sb_col') === '1') {
        document.getElementById('sidebar').classList.add('col');
        document.body.classList.add('col-mode');
      }
    });
  </script>
  <script src="../js/notifications.js"></script>
</body>

</html>
