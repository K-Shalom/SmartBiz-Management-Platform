<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>SmartBiz — Profit & Loss</title>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.3/font/bootstrap-icons.min.css"
    rel="stylesheet" />
  <link rel="stylesheet" />
  <link rel="stylesheet" href="../css/notifications.css">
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

    /* sidebar */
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

    .nav-a .nbadge {
      background: var(--green);
      color: #fff;
      font-size: 10px;
      font-weight: 700;
      padding: 1px 6px;
      border-radius: 100px;
      transition: opacity .15s;
    }

    .sidebar.col .nav-a .nbadge {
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

    .avatar {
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
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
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

    .btn-sm {
      padding: 6px 12px;
      font-size: 12px;
    }

    /* page head */
    .page-head {
      display: flex;
      justify-content: space-between;
      align-items: flex-start;
      margin-bottom: 22px;
    }

    .page-head h2 {
      font-family: 'Syne', sans-serif;
      font-size: 22px;
      font-weight: 700;
      letter-spacing: -.3px;
    }

    .page-head p {
      font-size: 13px;
      color: var(--muted);
      margin-top: 2px;
    }

    /* period selector */
    .period-tabs {
      display: flex;
      gap: 4px;
      background: var(--card);
      border: 1px solid var(--border);
      border-radius: var(--r-sm);
      padding: 4px;
    }

    .ptab {
      padding: 7px 14px;
      border-radius: 6px;
      font-size: 13px;
      font-weight: 600;
      cursor: pointer;
      color: var(--muted);
      border: none;
      background: transparent;
      transition: all .15s;
      font-family: 'Plus Jakarta Sans', sans-serif;
    }

    .ptab.active {
      background: var(--text);
      color: var(--bg);
    }

    /* KPI cards */
    .kpi-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 16px;
      margin-bottom: 22px;
    }

    .kpi {
      background: var(--card);
      border: 1px solid var(--border);
      border-radius: var(--r);
      padding: 22px 20px;
      box-shadow: var(--shadow);
      position: relative;
      overflow: hidden;
      animation: fadeUp .4s ease both;
      transition: transform .15s;
    }

    .kpi:hover {
      transform: translateY(-2px);
      box-shadow: var(--shadow-md);
    }

    .kpi-top {
      display: flex;
      justify-content: space-between;
      align-items: flex-start;
      margin-bottom: 16px;
    }

    .kpi-icon {
      width: 44px;
      height: 44px;
      border-radius: 11px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 20px;
    }

    .ki-g {
      background: var(--green-l);
      color: var(--green);
    }

    .ki-r {
      background: var(--red-l);
      color: var(--red);
    }

    .ki-b {
      background: var(--blue-l);
      color: var(--blue);
    }

    .kpi-badge {
      display: flex;
      align-items: center;
      gap: 4px;
      font-size: 12px;
      font-weight: 700;
      padding: 4px 10px;
      border-radius: 100px;
    }

    .kb-up {
      background: var(--green-l);
      color: var(--green-d);
    }

    .kb-dn {
      background: var(--red-l);
      color: var(--red);
    }

    .kpi-val {
      font-family: 'Syne', sans-serif;
      font-size: 28px;
      font-weight: 800;
      letter-spacing: -.8px;
      margin-bottom: 4px;
    }

    .kpi-lbl {
      font-size: 13px;
      color: var(--muted);
    }

    .kpi-sub {
      font-size: 11.5px;
      color: var(--muted);
      margin-top: 3px;
    }

    .kpi-bar {
      height: 3px;
      border-radius: 100px;
      margin-top: 16px;
    }

    /* profit margin ring */
    .margin-ring-wrap {
      display: flex;
      align-items: center;
      justify-content: center;
      flex-direction: column;
      padding: 20px;
    }

    .ring-svg {
      width: 120px;
      height: 120px;
    }

    .ring-center {
      font-family: 'Syne', sans-serif;
      font-size: 22px;
      font-weight: 800;
    }

    /* chart section */
    .chart-grid {
      display: grid;
      grid-template-columns: 2fr 1fr;
      gap: 16px;
      margin-bottom: 20px;
    }

    .panel {
      background: var(--card);
      border: 1px solid var(--border);
      border-radius: var(--r);
      box-shadow: var(--shadow);
      overflow: hidden;
      animation: fadeUp .4s .2s ease both;
    }

    .panel-head {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 15px 20px;
      border-bottom: 1px solid var(--border);
    }

    .panel-title {
      font-family: 'Syne', sans-serif;
      font-size: 15px;
      font-weight: 700;
    }

    /* bar chart (CSS) */
    .bar-chart {
      padding: 20px 20px 10px;
      display: flex;
      flex-direction: column;
      gap: 0;
    }

    .chart-wrap {
      display: flex;
      align-items: flex-end;
      gap: 8px;
      height: 160px;
      margin-bottom: 8px;
    }

    .chart-col {
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 4px;
      flex: 1;
    }

    .chart-bar-group {
      display: flex;
      gap: 3px;
      align-items: flex-end;
      height: 140px;
    }

    .chart-bar {
      border-radius: 4px 4px 0 0;
      transition: opacity .2s;
      cursor: pointer;
      min-width: 12px;
    }

    .chart-bar:hover {
      opacity: .8;
    }

    .bar-s {
      background: var(--green);
    }

    .bar-e {
      background: var(--red-l);
    }

    .bar-p {
      background: var(--blue);
    }

    .chart-lbl {
      font-size: 10px;
      color: var(--muted);
      font-weight: 600;
      text-align: center;
    }

    .chart-legend {
      display: flex;
      gap: 14px;
      padding: 0 20px 14px;
      justify-content: center;
    }

    .leg-item {
      display: flex;
      align-items: center;
      gap: 5px;
      font-size: 11.5px;
      color: var(--muted);
    }

    .leg-dot {
      width: 10px;
      height: 10px;
      border-radius: 3px;
    }

    /* monthly table */
    .mtable {
      width: 100%;
      border-collapse: collapse;
    }

    .mtable th {
      padding: 9px 14px;
      font-size: 11px;
      text-transform: uppercase;
      letter-spacing: .8px;
      color: var(--muted);
      font-weight: 600;
      text-align: left;
      background: var(--subtle);
      border-bottom: 1px solid var(--border);
    }

    .mtable td {
      padding: 11px 14px;
      font-size: 13px;
      border-bottom: 1px solid var(--border);
      vertical-align: middle;
    }

    .mtable tr:last-child td {
      border-bottom: none;
    }

    .mtable tr:hover td {
      background: #f8fafc;
    }

    .profit-pct {
      display: inline-flex;
      align-items: center;
      gap: 4px;
      padding: 2px 8px;
      border-radius: 100px;
      font-size: 11px;
      font-weight: 700;
    }

    .pp-pos {
      background: var(--green-l);
      color: var(--green-d);
    }

    .pp-neg {
      background: var(--red-l);
      color: var(--red);
    }

    /* summary statement */
    .statement {
      background: var(--card);
      border: 1px solid var(--border);
      border-radius: var(--r);
      box-shadow: var(--shadow);
      overflow: hidden;
      margin-bottom: 20px;
      animation: fadeUp .4s .25s ease both;
    }

    .stmt-row {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 12px 20px;
      border-bottom: 1px solid var(--border);
    }

    .stmt-row:last-child {
      border-bottom: none;
    }

    .stmt-row.total {
      background: var(--subtle);
      padding: 14px 20px;
    }

    .stmt-label {
      font-size: 13.5px;
      color: var(--text);
    }

    .stmt-label.cat {
      color: var(--muted);
      font-size: 12.5px;
      padding-left: 12px;
    }

    .stmt-val {
      font-family: 'Syne', sans-serif;
      font-size: 14px;
      font-weight: 700;
    }

    .sv-g {
      color: var(--green);
    }

    .sv-r {
      color: var(--red);
    }

    .sv-b {
      color: var(--blue);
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

    @media(max-width:1100px) {
      .kpi-grid {
        grid-template-columns: 1fr 1fr;
      }

      .chart-grid {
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

      .content {
        padding: 16px;
      }

      .topbar {
        padding: 0 16px;
      }

      .topbar h1 {
        font-size: 18px;
      }

      .topbar p {
        display: none;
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

      .kpi-grid {
        grid-template-columns: 1fr !important;
      }

      .page-head {
        flex-direction: column;
        align-items: flex-start;
        gap: 12px;
      }

      .page-head>div:nth-child(2) {
        flex-direction: column !important;
        align-items: stretch !important;
        width: 100%;
        gap: 10px !important;
      }

      .page-head .btn {
        width: 100%;
        justify-content: center;
      }

      .period-tabs {
        width: 100%;
        display: flex;
        flex-wrap: wrap;
      }

      .period-tabs .ptab {
        flex: 1;
        padding: 8px 4px;
        text-align: center;
        font-size: 12px;
      }

      .chart-grid {
        grid-template-columns: 1fr;
      }

      .bar-chart {
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
      }

      .chart-wrap {
        min-width: 380px;
      }

      .chart-legend {
        flex-wrap: wrap;
        gap: 10px;
      }

      .stmt-row {
        gap: 8px;
        padding: 12px 16px;
        flex-wrap: wrap;
      }

      .stmt-val {
        font-size: 13.5px;
        width: auto;
      }

      .kpi-val {
        font-size: 24px;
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

  <!-- SIDEBAR -->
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
          class="lbl">Products</span><span class="nbadge">12</span></a>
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
      <a class="nav-a active" href="profit-loss.php" data-tip="Profit & Loss"><i class="bi bi-graph-up-arrow"></i><span
          class="lbl">Profit & Loss</span></a>
      <div class="nav-lbl">Reports</div>
      <a class="nav-a" href="reports.php" data-tip="Reports"><i class="bi bi-file-earmark-bar-graph-fill"></i><span
          class="lbl">Reports</span></a>
    </nav>
    <div class="sb-footer">
      <a href="logout.php" class="user-row">
        <div class="avatar">SK</div>
        <div class="user-inf">
          <div class="u-name">Shalom K.</div>
          <div class="u-role">Admin</div>
        </div>
        <i class="bi bi-box-arrow-right u-out"></i>
      </a>
    </div>
  </aside>

  <!-- MAIN -->
  <div class="sb-backdrop" id="sbBackdrop" onclick="toggleMobileMenu()"></div>
  <div class="main" id="mainWrap">
    <div class="topbar">
      <div style="display:flex; align-items:center;">
        <div class="hamburger" onclick="toggleMobileMenu()">
          <i class="bi bi-list"></i>
        </div>
        <div>
          <h1>Profit & Loss</h1>
          <p>Financial performance overview</p>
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
      <div class="page-head">
        <div>
          <h2>Profit & Loss Statement</h2>
          <p>Year 2026 · Karongi Business</p>
        </div>
        <div style="display:flex;gap:8px;align-items:center;">
          <div class="period-tabs">
            <button class="ptab" onclick="setPeriod('monthly',this)">Monthly</button>
            <button class="ptab active" onclick="setPeriod('quarterly',this)">Quarterly</button>
            <button class="ptab" onclick="setPeriod('yearly',this)">Yearly</button>
          </div>
          <button class="btn btn-ghost"><i class="bi bi-download"></i> Export</button>
          <a href="reports.php" class="btn btn-primary"><i class="bi bi-file-earmark-bar-graph-fill"></i> Generate
            Report</a>
        </div>
      </div>

      <!-- KPI Cards -->
      <div class="kpi-grid">
        <div class="kpi" style="animation-delay:.04s">
          <div class="kpi-top">
            <div class="kpi-icon ki-g"><i class="bi bi-graph-up-arrow"></i></div>
            <span class="kpi-badge kb-up"><i class="bi bi-arrow-up"></i> 14%</span>
          </div>
          <div class="kpi-val" style="color:var(--green);">RWF 0</div>
          <div class="kpi-lbl">Total Revenue</div>
          <div class="kpi-sub">vs RWF 1,088,000 last period</div>
          <div class="kpi-bar" style="background:linear-gradient(90deg,var(--green),var(--green-l));"></div>
        </div>
        <div class="kpi" style="animation-delay:.08s">
          <div class="kpi-top">
            <div class="kpi-icon ki-r"><i class="bi bi-wallet2"></i></div>
            <span class="kpi-badge kb-dn"><i class="bi bi-arrow-up"></i> 8%</span>
          </div>
          <div class="kpi-val" style="color:var(--red);">RWF 0</div>
          <div class="kpi-lbl">Total Expenses</div>
          <div class="kpi-sub">vs RWF 352,000 last period</div>
          <div class="kpi-bar" style="background:linear-gradient(90deg,var(--red),var(--red-l));"></div>
        </div>
        <div class="kpi" style="animation-delay:.12s">
          <div class="kpi-top">
            <div class="kpi-icon ki-b"><i class="bi bi-cash-stack"></i></div>
            <span class="kpi-badge kb-up"><i class="bi bi-arrow-up"></i> 18%</span>
          </div>
          <div class="kpi-val" style="color:var(--blue);">RWF 0</div>
          <div class="kpi-lbl">Net Profit</div>
          <div class="kpi-sub">Profit margin: <strong style="color:var(--blue);">0%</strong></div>
          <div class="kpi-bar" style="background:linear-gradient(90deg,var(--blue),var(--blue-l));"></div>
        </div>
      </div>

      <!-- Chart + Margin -->
      <div class="chart-grid">

        <!-- Bar chart -->
        <div class="panel">
          <div class="panel-head">
            <span class="panel-title">Revenue vs Expenses vs Profit</span>
            <span style="font-size:12px;color:var(--muted);">Feb 2026 — by week</span>
          </div>
          <div class="bar-chart" id="barChart"></div>
          <div class="chart-legend">
            <div class="leg-item">
              <div class="leg-dot" style="background:var(--green);"></div>Revenue
            </div>
            <div class="leg-item">
              <div class="leg-dot" style="background:var(--red-l);border:1px solid var(--red);"></div>Expenses
            </div>
            <div class="leg-item">
              <div class="leg-dot" style="background:var(--blue);"></div>Profit
            </div>
          </div>
        </div>

        <!-- Profit margin ring -->
        <div class="panel">
          <div class="panel-head"><span class="panel-title">Profit Margin</span></div>
          <div class="margin-ring-wrap">
            <svg class="ring-svg" viewBox="0 0 120 120">
              <circle cx="60" cy="60" r="50" fill="none" stroke="var(--subtle)" stroke-width="12" />
              <circle cx="60" cy="60" r="50" fill="none" stroke="var(--blue)" stroke-width="12" stroke-dasharray="314"
                stroke-dashoffset="96" stroke-linecap="round" transform="rotate(-90 60 60)"
                style="transition:stroke-dashoffset 1s ease;" />
              <text x="60" y="56" text-anchor="middle" font-family="Syne,sans-serif" font-weight="800" font-size="18"
                fill="var(--text)">0%</text>
              <text x="60" y="72" text-anchor="middle" font-family="Plus Jakarta Sans,sans-serif" font-size="9"
                fill="var(--muted)">Net Margin</text>
            </svg>
            <div style="margin-top:8px;text-align:center;">
              <div style="font-size:12px;color:var(--muted);">For every RWF 100 earned</div>
              <div style="font-size:14px;font-weight:700;color:var(--blue);margin-top:3px;">RWF 0 is profit</div>
            </div>
            <div style="margin-top:16px;width:100%;display:flex;flex-direction:column;gap:8px;padding:0 8px;">
              <div style="display:flex;justify-content:space-between;font-size:12.5px;">
                <span style="color:var(--muted);">Gross Profit Rate</span><strong
                  style="color:var(--green);">0%</strong>
              </div>
              <div style="display:flex;justify-content:space-between;font-size:12.5px;">
                <span style="color:var(--muted);">Expense Ratio</span><strong style="color:var(--red);">0%</strong>
              </div>
              <div style="display:flex;justify-content:space-between;font-size:12.5px;">
                <span style="color:var(--muted);">YTD Growth</span><strong style="color:var(--blue);">0%</strong>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- P&L Statement -->
      <div class="page-head" style="margin-bottom:12px;">
        <div>
          <h2 style="font-size:18px;">Income Statement</h2>
          <p>February 2026</p>
        </div>
      </div>
      <div class="statement">
        <div class="stmt-row" style="background:var(--green-l);">
          <span class="stmt-label" style="font-weight:700;color:var(--green-d);">REVENUE</span>
          <span class="stmt-val sv-g">RWF 0</span>
        </div>
        <div class="stmt-row"><span class="stmt-label cat">Product Sales</span><span class="stmt-val sv-g">RWF 0</span></div>
        <div class="stmt-row"><span class="stmt-label cat">Service Revenue</span><span class="stmt-val sv-g">RWF 0</span></div>
        <div class="stmt-row" style="background:var(--red-l);">
          <span class="stmt-label" style="font-weight:700;color:var(--red);">EXPENSES</span>
          <span class="stmt-val sv-r">RWF 0</span>
        </div>
        <div class="stmt-row"><span class="stmt-label cat">Rent</span><span class="stmt-val sv-r">RWF 0</span></div>
        <div class="stmt-row"><span class="stmt-label cat">Salaries</span><span class="stmt-val sv-r">RWF 0</span></div>
        <div class="stmt-row"><span class="stmt-label cat">Utilities</span><span class="stmt-val sv-r">RWF 0</span></div>
        <div class="stmt-row"><span class="stmt-label cat">Supplies</span><span class="stmt-val sv-r">RWF 0</span></div>
        <div class="stmt-row"><span class="stmt-label cat">Transport</span><span class="stmt-val sv-r">RWF 0</span></div>
        <div class="stmt-row"><span class="stmt-label cat">Other</span><span class="stmt-val sv-r">RWF 0</span></div>
        <div class="stmt-row total">
          <span class="stmt-label" style="font-weight:700;font-size:15px;">NET PROFIT</span>
          <span class="stmt-val sv-b" style="font-size:18px;">RWF 0</span>
        </div>
      </div>

      <!-- Monthly breakdown table -->
      <div class="panel">
        <div class="panel-head">
          <span class="panel-title">Monthly Breakdown — 2026</span>
          <a href="reports.php" class="btn btn-sm btn-ghost">Full Report →</a>
        </div>
        <div style="overflow-x:auto;">
          <table class="mtable" id="monthTable"></table>
        </div>
      </div>

    </div>
  </div>

  <script src="../js/notifications.js"></script>
  <script>
    // API endpoint for fetching profit & loss data
    const API_BASE = '../backend/api.php';
    
    // Current data state
    let profitLossData = {
      kpi: {
        revenue: { value: 0, previous: 0, change: 0 },
        expenses: { value: 0, previous: 0, change: 0 },
        profit: { value: 0, previous: 0, change: 0, margin: 0 }
      },
      chart_data: [],
      monthly_data: [],
      period: 'quarterly'
    };
    
    // Fetch profit & loss data from database
    async function fetchProfitLossData(period = 'quarterly') {
      try {
        const response = await fetch(`${API_BASE}/profit_loss?period=${period}`);
        const result = await response.json();
        
        if (result.success) {
          profitLossData = result.data;
          profitLossData.period = period;
          updateUI();
        } else {
          console.error('Failed to fetch data:', result.message);
          // Fallback to static data if API fails
          useStaticData();
        }
      } catch (error) {
        console.error('Error fetching profit & loss data:', error);
        // Fallback to static data if API fails
        useStaticData();
      }
    }
    
    // Show empty state when no data available
    function useStaticData() {
      profitLossData = {
        kpi: {
          revenue: { value: 0, previous: 0, change: 0 },
          expenses: { value: 0, previous: 0, change: 0 },
          profit: { value: 0, previous: 0, change: 0, margin: 0 }
        },
        chart_data: [],
        monthly_data: [],
        period: 'quarterly'
      };
      updateUI();
    }
    
    // Update UI with fetched data
    function updateUI() {
      updateKPICards();
      updateChart();
      updateMonthlyTable();
      updateStatement();
      updateProfitMargin();
    }
    
    // Update KPI cards
    function updateKPICards() {
      const kpi = profitLossData.kpi;
      
      // Revenue KPI
      const revenueEl = document.querySelector('.kpi:nth-child(1) .kpi-val');
      const revenueChangeEl = document.querySelector('.kpi:nth-child(1) .kpi-badge');
      const revenueSubEl = document.querySelector('.kpi:nth-child(1) .kpi-sub');
      
      if (revenueEl) revenueEl.textContent = `RWF ${kpi.revenue.value.toLocaleString()}`;
      if (revenueChangeEl) {
        const isPositive = kpi.revenue.change >= 0;
        revenueChangeEl.className = `kpi-badge ${isPositive ? 'kb-up' : 'kb-dn'}`;
        revenueChangeEl.innerHTML = `<i class="bi bi-arrow-${isPositive ? 'up' : 'down'}"></i> ${Math.abs(kpi.revenue.change)}%`;
      }
      if (revenueSubEl) revenueSubEl.textContent = `vs RWF ${kpi.revenue.previous.toLocaleString()} last period`;
      
      // Expenses KPI
      const expensesEl = document.querySelector('.kpi:nth-child(2) .kpi-val');
      const expensesChangeEl = document.querySelector('.kpi:nth-child(2) .kpi-badge');
      const expensesSubEl = document.querySelector('.kpi:nth-child(2) .kpi-sub');
      
      if (expensesEl) expensesEl.textContent = `RWF ${kpi.expenses.value.toLocaleString()}`;
      if (expensesChangeEl) {
        expensesChangeEl.innerHTML = `<i class="bi bi-arrow-up"></i> ${Math.abs(kpi.expenses.change)}%`;
      }
      if (expensesSubEl) expensesSubEl.textContent = `vs RWF ${kpi.expenses.previous.toLocaleString()} last period`;
      
      // Profit KPI
      const profitEl = document.querySelector('.kpi:nth-child(3) .kpi-val');
      const profitChangeEl = document.querySelector('.kpi:nth-child(3) .kpi-badge');
      const profitSubEl = document.querySelector('.kpi:nth-child(3) .kpi-sub');
      
      if (profitEl) profitEl.textContent = `RWF ${kpi.profit.value.toLocaleString()}`;
      if (profitChangeEl) {
        const isPositive = kpi.profit.change >= 0;
        profitChangeEl.className = `kpi-badge ${isPositive ? 'kb-up' : 'kb-dn'}`;
        profitChangeEl.innerHTML = `<i class="bi bi-arrow-${isPositive ? 'up' : 'down'}"></i> ${Math.abs(kpi.profit.change)}%`;
      }
      if (profitSubEl) profitSubEl.innerHTML = `Profit margin: <strong style="color:var(--blue);">${kpi.profit.margin}%</strong>`;
    }
    
    // Update chart
    function updateChart() {
      const chartData = profitLossData.chart_data;
      if (chartData.length === 0) return;
      
      const maxVal = Math.max(...chartData.map(w => w.revenue));
      const barH = 130;
      const chart = document.getElementById('barChart');
      
      chart.innerHTML = `<div class="chart-wrap">${chartData.map((w, i) => {
        const sH = Math.round(w.revenue / maxVal * barH);
        const eH = Math.round(w.expenses / maxVal * barH);
        const pH = Math.round(w.profit / maxVal * barH);
        return `<div class="chart-col">
          <div class="chart-bar-group">
            <div class="chart-bar bar-s" style="height:${sH}px;" title="Sales: RWF ${w.revenue.toLocaleString()}"></div>
            <div class="chart-bar bar-e" style="height:${eH}px;border:1px solid var(--red);" title="Expenses: RWF ${w.expenses.toLocaleString()}"></div>
            <div class="chart-bar bar-p" style="height:${pH}px;" title="Profit: RWF ${w.profit.toLocaleString()}"></div>
          </div>
          <div class="chart-lbl">Wk ${i + 1}</div>
        </div>`;
      }).join('')
        }</div>`;
    }
    
    // Update monthly table
    function updateMonthlyTable() {
      const monthlyData = profitLossData.monthly_data;
      if (monthlyData.length === 0) return;
      
      const fmtRWF = n => n > 0 ? 'RWF ' + n.toLocaleString() : '—';
      const tbl = document.getElementById('monthTable');
      
      tbl.innerHTML = `<thead><tr>
      <th>Month</th><th>Revenue</th><th>Expenses</th><th>Net Profit</th><th>Margin</th><th>vs Prior</th>
    </tr></thead><tbody>${monthlyData.map((m, i) => {
        const profit = m.profit;
        const margin = m.margin;
        const prev = monthlyData[i - 1];
        const growth = prev && prev.revenue > 0 && m.revenue > 0 ? (((m.revenue - prev.revenue) / prev.revenue) * 100).toFixed(1) : null;
        
        const monthName = new Date(m.month + '-01').toLocaleDateString('en-US', { year: 'numeric', month: 'long' });
        
        return `<tr>
          <td style="font-weight:600;">${monthName}</td>
          <td style="color:var(--green);font-weight:700;">${fmtRWF(m.revenue)}</td>
          <td style="color:var(--red);font-weight:600;">${fmtRWF(m.expenses)}</td>
          <td style="color:var(--blue);font-weight:700;">${m.revenue > 0 ? fmtRWF(profit) : '—'}</td>
          <td>${margin !== null ? `<span class="profit-pct ${parseFloat(margin) >= 0 ? 'pp-pos' : 'pp-neg'}">${margin}%</span>` : '—'}</td>
          <td>${growth !== null ? `<span style="font-size:12.5px;font-weight:700;color:${parseFloat(growth) >= 0 ? 'var(--green)' : 'var(--red)'};">${parseFloat(growth) >= 0 ? '+' : ''}${growth}%</span>` : '—'}</td>
        </tr>`;
      }).join('')
        }</tbody>`;
    }
    
    // Update statement section
    function updateStatement() {
      const kpi = profitLossData.kpi;
      
      // Update revenue total
      const revenueTotalEl = document.querySelector('.stmt-row:nth-child(1) .stmt-val');
      if (revenueTotalEl) revenueTotalEl.textContent = `RWF ${kpi.revenue.value.toLocaleString()}`;
      
      // Update expenses total
      const expensesTotalEl = document.querySelector('.stmt-row:nth-child(6) .stmt-val');
      if (expensesTotalEl) expensesTotalEl.textContent = `RWF ${kpi.expenses.value.toLocaleString()}`;
      
      // Update net profit
      const netProfitEl = document.querySelector('.stmt-row.total .stmt-val');
      if (netProfitEl) netProfitEl.textContent = `RWF ${kpi.profit.value.toLocaleString()}`;
    }
    
    // Update profit margin ring
    function updateProfitMargin() {
      const margin = profitLossData.kpi.profit.margin;
      
      // Update percentage text
      const marginTextEl = document.querySelector('.ring-svg text');
      if (marginTextEl) marginTextEl.textContent = `${margin}%`;
      
      // Update ring progress
      const ringCircle = document.querySelector('.ring-svg circle:last-child');
      if (ringCircle) {
        const circumference = 2 * Math.PI * 50;
        const offset = circumference - (margin / 100) * circumference;
        ringCircle.style.strokeDashoffset = offset;
      }
      
      // Update description text
      const descEl = document.querySelector('.margin-ring-wrap div:last-child div:last-child');
      if (descEl) descEl.textContent = `RWF ${margin} is profit`;
    }
    
    // Period selector
    function setPeriod(p, btn) {
      document.querySelectorAll('.ptab').forEach(t => t.classList.remove('active'));
      btn.classList.add('active');
      fetchProfitLossData(p);
    }
    
    // Theme toggle
    function toggleTheme() {
      const isDark = document.documentElement.getAttribute('data-theme') === 'dark';
      const newTheme = isDark ? 'light' : 'dark';
      document.documentElement.setAttribute('data-theme', newTheme);
      localStorage.setItem('theme_pref', newTheme);
      const icon = document.getElementById('themeIcon');
      if (icon) icon.className = isDark ? 'bi bi-moon-stars' : 'bi bi-sun-fill';
    }
    
    // Mobile menu toggle
    function toggleMobileMenu() {
      const sb = document.getElementById('sidebar');
      const backdrop = document.getElementById('sbBackdrop');
      sb.classList.toggle('mob-open');
      backdrop.classList.toggle('show');
    }
    
    // Initialize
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
      
      // Fetch data from database
      fetchProfitLossData('quarterly');
    });
  </script>
</body>

</html>