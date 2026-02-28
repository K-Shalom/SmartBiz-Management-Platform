<?php
require_once '../backend/session.php';
checkSession('ADMIN');
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>SmartBiz — Admin Dashboard</title>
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
      --sb-active-bg: var(--green-l);
      --sb-active: var(--green-d);
      --sb-hover: var(--subtle);
      --sb-w: 240px;
      --sb-w-col: 64px;
      --bg: #f8fafc;
      --card: #ffffff;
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

    /* Tooltip */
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

    .u-logout {
      color: #4b5563;
      font-size: 15px;
      transition: color .15s, opacity .15s;
    }

    .user-row:hover .u-logout {
      color: var(--red);
    }

    .sidebar.col .u-logout {
      opacity: 0;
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
      position: relative;
      text-decoration: none;
    }

    .icon-btn:hover {
      color: var(--text);
      border-color: var(--green);
      background: var(--green-l);
    }

    .ndot {
      position: absolute;
      top: 7px;
      right: 7px;
      width: 7px;
      height: 7px;
      background: var(--red);
      border-radius: 50%;
      border: 1.5px solid var(--card);
    }

    .notif-foot a {
      font-size: 12px;
      font-weight: 600;
      color: #10b981;
      text-decoration: none;
    }

    /* ─── CONTENT ─── */
    .content {
      flex: 1;
      padding: 24px 28px;
    }

    /* Page header */
    .page-head {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 24px;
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
    }

    .btn-primary {
      background: var(--green);
      color: #fff;
      box-shadow: 0 2px 8px rgba(16, 185, 129, .25);
    }

    .btn-primary:hover {
      background: var(--green-d);
      transform: translateY(-1px);
      box-shadow: 0 4px 12px rgba(16, 185, 129, .35);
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

    /* ─── STAT CARDS ─── */
    .stats-grid {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 16px;
      margin-bottom: 24px;
    }

    .stat-card {
      background: var(--card);
      border: 1px solid var(--border);
      border-radius: var(--r);
      padding: 20px;
      box-shadow: var(--shadow);
      position: relative;
      overflow: hidden;
      transition: transform .15s, box-shadow .15s;
      animation: fadeUp .4s ease both;
    }

    .stat-card:hover {
      transform: translateY(-2px);
      box-shadow: var(--shadow-md);
    }

    .stat-card::after {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      height: 3px;
    }

    .sc-green::after {
      background: linear-gradient(90deg, var(--green), transparent);
    }

    .sc-red::after {
      background: linear-gradient(90deg, var(--red), transparent);
    }

    .sc-blue::after {
      background: linear-gradient(90deg, var(--blue), transparent);
    }

    .sc-amber::after {
      background: linear-gradient(90deg, var(--amber), transparent);
    }

    .stat-top {
      display: flex;
      justify-content: space-between;
      align-items: flex-start;
      margin-bottom: 14px;
    }

    .stat-icon {
      width: 42px;
      height: 42px;
      border-radius: 10px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 18px;
    }

    .si-green {
      background: var(--green-l);
      color: var(--green);
    }

    .si-red {
      background: var(--red-l);
      color: var(--red);
    }

    .si-blue {
      background: var(--blue-l);
      color: var(--blue);
    }

    .si-amber {
      background: var(--amber-l);
      color: var(--amber);
    }

    .trend {
      font-size: 11px;
      font-weight: 700;
      padding: 3px 8px;
      border-radius: 100px;
      display: flex;
      align-items: center;
      gap: 3px;
    }

    .trend-up {
      background: var(--green-l);
      color: var(--green-d);
    }

    .trend-dn {
      background: var(--red-l);
      color: var(--red);
    }

    .stat-val {
      font-family: 'Syne', sans-serif;
      font-size: 24px;
      font-weight: 700;
      letter-spacing: -.5px;
      color: var(--text);
      margin-bottom: 4px;
    }

    .stat-lbl {
      font-size: 12.5px;
      color: var(--muted);
    }

    /* ─── GRID ─── */
    .mid-grid {
      display: grid;
      grid-template-columns: 1fr 320px;
      gap: 16px;
      margin-bottom: 16px;
    }

    .bot-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 16px;
    }

    /* ─── CARD ─── */
    .panel {
      background: var(--card);
      border: 1px solid var(--border);
      border-radius: var(--r);
      box-shadow: var(--shadow);
      overflow: hidden;
      animation: fadeUp .4s .25s ease both;
    }

    .panel-head {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 16px 20px;
      border-bottom: 1px solid var(--border);
    }

    .panel-title {
      font-family: 'Syne', sans-serif;
      font-size: 15px;
      font-weight: 700;
    }

    .panel-link {
      font-size: 12.5px;
      font-weight: 600;
      color: var(--green);
      text-decoration: none;
      display: flex;
      align-items: center;
      gap: 4px;
      transition: gap .15s;
    }

    .panel-link:hover {
      gap: 7px;
    }

    /* ─── TABLE ─── */
    .tbl-wrap {
      overflow-x: auto;
    }

    table {
      width: 100%;
      border-collapse: collapse;
    }

    thead th {
      padding: 10px 16px;
      font-size: 11px;
      text-transform: uppercase;
      letter-spacing: .8px;
      color: var(--muted);
      font-weight: 600;
      text-align: left;
      background: var(--subtle);
      border-bottom: 1px solid var(--border);
    }

    tbody tr {
      border-bottom: 1px solid var(--border);
      transition: background .1s;
    }

    tbody tr:last-child {
      border-bottom: none;
    }

    tbody tr:hover {
      background: var(--subtle);
    }

    td {
      padding: 12px 16px;
      font-size: 13.5px;
      vertical-align: middle;
    }

    .td-inv {
      font-family: 'Syne', sans-serif;
      font-weight: 700;
      font-size: 13px;
      color: var(--text);
    }

    .td-amt-g {
      color: var(--green);
      font-weight: 700;
    }

    .td-amt-a {
      color: var(--amber);
      font-weight: 700;
    }

    .td-amt-r {
      color: var(--red);
      font-weight: 700;
    }

    /* badge */
    .badge {
      display: inline-flex;
      align-items: center;
      gap: 4px;
      padding: 3px 9px;
      border-radius: 100px;
      font-size: 11px;
      font-weight: 600;
    }

    .b-green {
      background: var(--green-l);
      color: var(--green-d);
    }

    .b-amber {
      background: var(--amber-l);
      color: #b45309;
    }

    .b-red {
      background: var(--red-l);
      color: var(--red);
    }

    .b-blue {
      background: var(--blue-l);
      color: #1d4ed8;
    }

    /* ─── ACTIVITY ─── */
    .activity-item {
      display: flex;
      gap: 12px;
      padding: 13px 20px;
      border-bottom: 1px solid var(--border);
      transition: background .1s;
    }

    .activity-item:last-child {
      border-bottom: none;
    }

    .activity-item:hover {
      background: var(--subtle);
    }

    .act-dot {
      width: 36px;
      height: 36px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 15px;
      flex-shrink: 0;
    }

    .ad-green {
      background: var(--green-l);
      color: var(--green);
    }

    .ad-red {
      background: var(--red-l);
      color: var(--red);
    }

    .ad-blue {
      background: var(--blue-l);
      color: var(--blue);
    }

    .ad-amber {
      background: var(--amber-l);
      color: var(--amber);
    }

    .act-body {
      flex: 1;
    }

    .act-text {
      font-size: 13px;
      color: var(--text);
      line-height: 1.4;
    }

    .act-time {
      font-size: 11px;
      color: var(--muted);
      margin-top: 3px;
    }

    /* ─── QUICK ACTIONS ─── */
    .quick-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 10px;
      padding: 16px;
    }

    .qa-btn {
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 8px;
      padding: 16px 10px;
      border-radius: 10px;
      background: var(--subtle);
      border: 1.5px solid var(--border);
      cursor: pointer;
      transition: all .15s;
      text-decoration: none;
    }

    .qa-btn:hover {
      border-color: var(--green);
      background: var(--green-l);
    }

    .qa-btn:hover .qa-icon {
      color: var(--green);
    }

    .qa-icon {
      font-size: 22px;
      color: var(--muted);
      transition: color .15s;
    }

    .qa-lbl {
      font-size: 12px;
      font-weight: 600;
      color: var(--text);
      text-align: center;
    }

    /* profit bar */
    .profit-row {
      padding: 16px 20px;
      display: flex;
      flex-direction: column;
      gap: 12px;
    }

    .profit-item {
      display: flex;
      flex-direction: column;
      gap: 5px;
    }

    .profit-head {
      display: flex;
      justify-content: space-between;
      font-size: 13px;
    }

    .profit-head span:first-child {
      color: var(--muted);
    }

    .profit-head span:last-child {
      font-weight: 700;
    }

    .bar-track {
      height: 6px;
      background: var(--subtle);
      border-radius: 100px;
      overflow: hidden;
    }

    .bar-fill {
      height: 100%;
      border-radius: 100px;
      transition: width 1s cubic-bezier(.4, 0, .2, 1);
    }

    .bf-green {
      background: linear-gradient(90deg, var(--green), #34d399);
    }

    .bf-red {
      background: linear-gradient(90deg, var(--red), #f87171);
    }

    .bf-blue {
      background: linear-gradient(90deg, var(--blue), #60a5fa);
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

    @media(max-width:1200px) {
      .stats-grid {
        grid-template-columns: repeat(2, 1fr);
      }

      .mid-grid,
      .bot-grid {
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

      .content {
        padding: 16px;
      }

      .stats-grid {
        grid-template-columns: 1fr;
      }

      .page-head {
        flex-direction: column;
        align-items: flex-start;
        gap: 16px;
      }

      .page-head .btn {
        width: 100%;
        justify-content: center;
      }

      .topbar h1 {
        font-size: 18px;
      }

      .topbar p {
        display: none;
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

  <!-- ══ SIDEBAR ══ -->
  <aside class="sidebar" id="sidebar">
    <div class="sb-brand">
      <div class="logo-mark">SB</div>
      <div class="brand-txt">
        <div class="brand-name">Smart<span>Biz</span></div>
        <div class="brand-sub">Management Platform</div>
      </div>
      <div class="sb-toggle" onclick="toggleSidebar()" title="Collapse sidebar">
        <i class="bi bi-chevron-left"></i>
      </div>
    </div>

    <nav class="sb-nav">
      <div class="nav-lbl">Overview</div>
      <a class="nav-a active" href="admin-dashboard.php" data-tip="Dashboard">
        <i class="bi bi-grid-1x2-fill"></i><span class="lbl">Dashboard</span>
      </a>

      <div class="nav-lbl">Management</div>
      <a class="nav-a" href="products.php" data-tip="Products">
        <i class="bi bi-box-seam-fill"></i><span class="lbl">Products</span><span class="nbadge">12</span>
      </a>
      <a class="nav-a" href="services.php" data-tip="Services">
        <i class="bi bi-wrench-adjustable-circle-fill"></i><span class="lbl">Services</span>
      </a>
      <a class="nav-a" href="users.php" data-tip="Users">
        <i class="bi bi-people-fill"></i><span class="lbl">Users</span>
      </a>
      <a class="nav-a" href="clients.php" data-tip="Clients">
        <i class="bi bi-person-lines-fill"></i><span class="lbl">Clients</span>
      </a>

      <div class="nav-lbl">Finance</div>
      <a class="nav-a" href="sales.php" data-tip="Sales">
        <i class="bi bi-cart-fill"></i><span class="lbl">Sales</span>
      </a>
      <a class="nav-a" href="expenses.php" data-tip="Expenses">
        <i class="bi bi-wallet2"></i><span class="lbl">Expenses</span>
      </a>
      <a class="nav-a" href="profit-loss.php" data-tip="Profit &amp; Loss">
        <i class="bi bi-graph-up-arrow"></i><span class="lbl">Profit &amp; Loss</span>
      </a>

      <div class="nav-lbl">Reports</div>
      <a class="nav-a" href="reports.php" data-tip="Reports">
        <i class="bi bi-file-earmark-bar-graph-fill"></i><span class="lbl">Reports</span>
      </a>
    </nav>

    <div class="sb-footer">
      <a href="logout.php" class="user-row">
        <div class="avatar">SK</div>
        <div class="user-inf">
          <div class="u-name">Shalom K.</div>
          <div class="u-role">Admin</div>
        </div>
        <i class="bi bi-box-arrow-right u-logout"></i>
      </a>
    </div>
  </aside>

  <!-- ══ MAIN ══ -->
  <div class="sb-backdrop" id="sbBackdrop" onclick="toggleMobileMenu()"></div>
  <div class="main" id="mainWrap">

    <!-- Topbar -->
    <div class="topbar">
      <div style="display:flex; align-items:center;">
        <div class="hamburger" onclick="toggleMobileMenu()">
          <i class="bi bi-list"></i>
        </div>
        <div>
          <h1>Dashboard</h1>
          <p id="currentDate"></p>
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
            id="themeIcon"></i>
        </div>
      </div>
    </div>

    <!-- Content -->
    <div class="content">

      <!-- Page header -->
      <div class="page-head">
        <div>
          <h2 id="greeting">Good morning, Shalom 👋</h2>
          <p>Here's what's happening with your business today.</p>
        </div>
        <div style="display:flex;gap:8px;">
          <button class="btn btn-ghost"><i class="bi bi-download"></i> Export</button>
          <button class="btn btn-primary" onclick="location.href='admin-record-sale.php'"><i class="bi bi-plus-lg"></i>
            New Sale</button>
        </div>
      </div>

      <!-- Stat Cards -->
      <div class="stats-grid">
        <div class="stat-card sc-green" style="animation-delay:.04s">
          <div class="stat-top">
            <div class="stat-icon si-green"><i class="bi bi-cart-check-fill"></i></div>
            <span class="trend trend-up"><i class="bi bi-arrow-up"></i>—</span>
          </div>
          <div class="stat-val" id="statRevenue">RWF 0</div>
          <div class="stat-lbl">Total Sales (Live)</div>
        </div>

        <div class="stat-card sc-red" style="animation-delay:.08s">
          <div class="stat-top">
            <div class="stat-icon si-red"><i class="bi bi-wallet2"></i></div>
            <span class="trend trend-dn"><i class="bi bi-arrow-up"></i>—</span>
          </div>
          <div class="stat-val" id="statExpenses">RWF 0</div>
          <div class="stat-lbl">Total Expenses</div>
        </div>

        <div class="stat-card sc-blue" style="animation-delay:.12s">
          <div class="stat-top">
            <div class="stat-icon si-blue"><i class="bi bi-graph-up-arrow"></i></div>
            <span class="trend trend-up"><i class="bi bi-arrow-up"></i>—</span>
          </div>
          <div class="stat-val" id="statProfit">RWF 0</div>
          <div class="stat-lbl">Net Profit</div>
        </div>

        <div class="stat-card sc-amber" style="animation-delay:.16s">
          <div class="stat-top">
            <div class="stat-icon si-amber"><i class="bi bi-box-seam-fill"></i></div>
            <span class="trend trend-up"><i class="bi bi-arrow-up"></i>—</span>
          </div>
          <div class="stat-val" id="statStock">0</div>
          <div class="stat-lbl">Products in Stock</div>
        </div>
      </div>

      <!-- Mid grid: Table + Activity -->
      <div class="mid-grid">

        <!-- Recent Sales -->
        <div class="panel">
          <div class="panel-head">
            <span class="panel-title">Recent Sales</span>
            <a href="sales.php" class="panel-link">View all <i class="bi bi-arrow-right"></i></a>
          </div>
          <div class="tbl-wrap">
            <table>
              <thead>
                <tr>
                  <th>Invoice</th>
                  <th>Client</th>
                  <th>Amount</th>
                  <th>Method</th>
                  <th>Status</th>
                  <th></th>
                </tr>
              </thead>
              <tbody id="recentSalesBody">
                <tr><td colspan="6" style="text-align:center;padding:20px;">Loading...</td></tr>
              </tbody>
            </table>
          </div>
        </div>

        <!-- Activity + Quick actions -->
        <div style="display:flex;flex-direction:column;gap:16px;">

          <!-- Quick Actions -->
          <div class="panel" style="animation-delay:.3s">
            <div class="panel-head">
              <span class="panel-title">Quick Actions</span>
            </div>
            <div class="quick-grid">
              <a href="admin-record-sale.php" class="qa-btn">
                <i class="bi bi-cart-plus-fill qa-icon"></i>
                <span class="qa-lbl">New Sale</span>
              </a>
              <a href="products.php" class="qa-btn">
                <i class="bi bi-plus-circle-fill qa-icon"></i>
                <span class="qa-lbl">Add Product</span>
              </a>
              <a href="expenses.php" class="qa-btn">
                <i class="bi bi-wallet-fill qa-icon"></i>
                <span class="qa-lbl">Add Expense</span>
              </a>
              <a href="reports.php" class="qa-btn">
                <i class="bi bi-file-earmark-arrow-down-fill qa-icon"></i>
                <span class="qa-lbl">Get Report</span>
              </a>
            </div>
          </div>

          <!-- Profit breakdown -->
          <div class="panel" style="animation-delay:.36s">
            <div class="panel-head">
              <span class="panel-title">This Month</span>
            </div>
            <div class="profit-row">
              <div class="profit-item">
                <div class="profit-head">
                  <span>Sales Revenue</span>
                  <span style="color:var(--green)" id="rowRev">RWF 0</span>
                </div>
                <div class="bar-track">
                  <div class="bar-fill bf-green" id="barRev" style="width:0%"></div>
                </div>
              </div>
              <div class="profit-item">
                <div class="profit-head">
                  <span>Expenses</span>
                  <span style="color:var(--red)" id="rowExp">RWF 0</span>
                </div>
                <div class="bar-track">
                  <div class="bar-fill bf-red" id="barExp" style="width:0%"></div>
                </div>
              </div>
              <div class="profit-item">
                <div class="profit-head">
                  <span>Net Profit</span>
                  <span style="color:var(--blue)" id="rowProfit">RWF 0</span>
                </div>
                <div class="bar-track">
                  <div class="bar-fill bf-blue" id="barProfit" style="width:0%"></div>
                </div>
              </div>
            </div>
          </div>

        </div>
      </div>

      <!-- Activity log -->
      <div class="panel" style="animation-delay:.4s">
        <div class="panel-head">
          <span class="panel-title">Activity Log</span>
          <a href="reports.php" class="panel-link">See all <i class="bi bi-arrow-right"></i></a>
        </div>
        <div id="activityLogBody">
          <div style="text-align:center;padding:20px;color:var(--muted);">Loading activities...</div>
        </div>
      </div>

    </div><!-- /content -->
  </div><!-- /main -->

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

    window.addEventListener('DOMContentLoaded', () => {
      const t = localStorage.getItem('theme_pref');
      if (t === 'dark' || (t === 'system' && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
        document.documentElement.setAttribute('data-theme', 'dark');
        const icon = document.getElementById('themeIcon');
        if (icon) icon.className = 'bi bi-sun-fill';
      }
    });
    function toggleSidebar() {
      const sb = document.getElementById('sidebar');
      const body = document.body;
      sb.classList.toggle('col');
      body.classList.toggle('col-mode');
      // save preference
      localStorage.setItem('sb_col', sb.classList.contains('col') ? '1' : '0');
    }

    // Restore state
    window.addEventListener('DOMContentLoaded', () => {
      if (localStorage.getItem('sb_col') === '1') {
        document.getElementById('sidebar').classList.add('col');
        document.body.classList.add('col-mode');
      }
    });
    function loadDashboard() {
      fetch('../backend/api.php/dashboard')
        .then(res => res.json())
        .then(data => {
          if (data.success) {
            const d = data.data;
            const stats = d.stats;
            const fmt = n => 'RWF ' + Number(n).toLocaleString();
            
            document.getElementById('statRevenue').textContent = fmt(stats.total_revenue);
            document.getElementById('statExpenses').textContent = fmt(stats.total_expenses_amount);
            document.getElementById('statProfit').textContent = fmt(stats.profit);
            document.getElementById('statStock').textContent = stats.total_stock;

            // Breakdown
            document.getElementById('rowRev').textContent = fmt(stats.total_revenue);
            document.getElementById('rowExp').textContent = fmt(stats.total_expenses_amount);
            document.getElementById('rowProfit').textContent = fmt(stats.profit);
            
            const max = Math.max(stats.total_revenue, stats.total_expenses_amount, stats.profit, 1);
            document.getElementById('barRev').style.width = (stats.total_revenue / max * 100) + '%';
            document.getElementById('barExp').style.width = (stats.total_expenses_amount / max * 100) + '%';
            document.getElementById('barProfit').style.width = (stats.profit / max * 100) + '%';

            // Recent Sales
            const rsBody = document.getElementById('recentSalesBody');
            if (d.recent_sales.length === 0) {
              rsBody.innerHTML = '<tr><td colspan="6" style="text-align:center;padding:20px;">No recent sales</td></tr>';
            } else {
              rsBody.innerHTML = d.recent_sales.map(s => `
                <tr>
                  <td class="td-inv">#${s.invoice_no}</td>
                  <td>${s.client_name || 'Guest'}</td>
                  <td class="td-amt-g">${fmt(s.final_amount)}</td>
                  <td><span class="badge b-blue">MOMO</span></td>
                  <td><span class="badge b-green">Paid</span></td>
                  <td><a href="#" style="color:var(--muted);font-size:16px;"><i class="bi bi-three-dots"></i></a></td>
                </tr>
              `).join('');
            }

            // Activity Log (Reuse recent sales and expenses for demo)
            const actBody = document.getElementById('activityLogBody');
            let acts = [];
            d.recent_sales.forEach(s => acts.push({ type: 'Sale', text: `New sale recorded — <strong>${fmt(s.final_amount)}</strong> from ${s.client_name || 'Guest'}`, time: s.sale_date, icon: 'cart-check', color: 'green' }));
            d.recent_expenses.forEach(e => acts.push({ type: 'Expense', text: `Expense recorded — <strong>${e.expense_name} ${fmt(e.amount)}</strong>`, time: e.expense_date, icon: 'wallet2', color: 'red' }));
            
            acts.sort((a,b) => new RegExp(b.time).test(a.time) ? 1 : -1); // Simple sort
            
            if (acts.length === 0) {
              actBody.innerHTML = '<div style="text-align:center;padding:20px;color:var(--muted);">No recent activities</div>';
            } else {
              actBody.innerHTML = acts.slice(0, 5).map(a => `
                <div class="activity-item">
                  <div class="act-dot ad-${a.color}"><i class="bi bi-${a.icon}"></i></div>
                  <div class="act-body">
                    <div class="act-text">${a.text}</div>
                    <div class="act-time">${a.time}</div>
                  </div>
                  <span class="badge b-${a.color}">${a.type}</span>
                </div>
              `).join('');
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
        greetingEl.textContent = `${greeting}, Shalom 👋`;
      }
    }

    // Update current date
    function updateCurrentDate() {
      const now = new Date();
      const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
      const dateStr = now.toLocaleDateString('en-US', options);
      const dateEl = document.getElementById('currentDate');
      
      if (dateEl) {
        dateEl.textContent = dateStr;
      }
    }

    window.addEventListener('DOMContentLoaded', () => {
      // Update greeting and date immediately
      updateGreeting();
      updateCurrentDate();
      
      // Update greeting every minute
      setInterval(updateGreeting, 60000);
      
      // Update date at midnight
      setInterval(updateCurrentDate, 60000);
      
      loadDashboard();
    });
  </script>
</body>

</html>