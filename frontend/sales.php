<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>SmartBiz — Sales</title>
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

    /* ── SIDEBAR ── */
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

    /* ── MAIN ── */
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

    /* ── TOPBAR ── */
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
      background: var(--green);
      border-radius: 50%;
      border: 1.5px solid var(--card);
    }

    /* ── CONTENT ── */
    .content {
      flex: 1;
      padding: 24px 28px;
    }

    /* ── BUTTONS ── */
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

    .btn-sm {
      padding: 6px 12px;
      font-size: 12px;
    }

    .btn-view {
      background: var(--blue-l);
      color: var(--blue);
      border: 1px solid #bfdbfe;
    }

    .btn-view:hover {
      background: var(--blue);
      color: #fff;
    }

    .btn-del {
      background: var(--red-l);
      color: var(--red);
      border: 1px solid #fecaca;
    }

    .btn-del:hover {
      background: var(--red);
      color: #fff;
    }

    /* ── PAGE HEAD ── */
    .page-head {
      display: flex;
      justify-content: space-between;
      align-items: flex-start;
      margin-bottom: 20px;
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

    /* ── STAT STRIP ── */
    .stat-strip {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 14px;
      margin-bottom: 22px;
    }

    .ss {
      background: var(--card);
      border: 1px solid var(--border);
      border-radius: var(--r);
      padding: 18px 20px;
      box-shadow: var(--shadow);
      position: relative;
      overflow: hidden;
      animation: fadeUp .4s ease both;
      transition: transform .15s, box-shadow .15s;
    }

    .ss:hover {
      transform: translateY(-2px);
      box-shadow: var(--shadow-md);
    }

    .ss::after {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      height: 3px;
    }

    .ss-g::after {
      background: linear-gradient(90deg, var(--green), transparent);
    }

    .ss-b::after {
      background: linear-gradient(90deg, var(--blue), transparent);
    }

    .ss-a::after {
      background: linear-gradient(90deg, var(--amber), transparent);
    }

    .ss-p::after {
      background: linear-gradient(90deg, var(--purple), transparent);
    }

    .ss-top {
      display: flex;
      justify-content: space-between;
      align-items: flex-start;
      margin-bottom: 12px;
    }

    .ss-icon {
      width: 40px;
      height: 40px;
      border-radius: 10px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 17px;
    }

    .si-g {
      background: var(--green-l);
      color: var(--green);
    }

    .si-b {
      background: var(--blue-l);
      color: var(--blue);
    }

    .si-a {
      background: var(--amber-l);
      color: var(--amber);
    }

    .si-p {
      background: var(--purple-l);
      color: var(--purple);
    }

    .trend {
      font-size: 11px;
      font-weight: 700;
      padding: 3px 7px;
      border-radius: 100px;
      display: flex;
      align-items: center;
      gap: 2px;
    }

    .t-up {
      background: var(--green-l);
      color: var(--green-d);
    }

    .t-dn {
      background: var(--red-l);
      color: var(--red);
    }

    .ss-val {
      font-family: 'Syne', sans-serif;
      font-size: 22px;
      font-weight: 700;
      letter-spacing: -.4px;
      margin-bottom: 3px;
    }

    .ss-lbl {
      font-size: 12px;
      color: var(--muted);
    }

    /* ── FILTER BAR ── */
    .filter-bar {
      display: flex;
      gap: 10px;
      align-items: center;
      margin-bottom: 18px;
      flex-wrap: wrap;
    }

    .srch-wrap {
      position: relative;
      flex: 1;
      min-width: 200px;
    }

    .srch-wrap i {
      position: absolute;
      left: 12px;
      top: 50%;
      transform: translateY(-50%);
      color: var(--muted);
      font-size: 15px;
      pointer-events: none;
    }

    .srch {
      width: 100%;
      background: var(--card);
      border: 1.5px solid var(--border);
      border-radius: var(--r-sm);
      padding: 9px 14px 9px 38px;
      font-family: 'Plus Jakarta Sans', sans-serif;
      font-size: 13.5px;
      color: var(--text);
      outline: none;
      transition: border-color .2s, box-shadow .2s;
    }

    .srch:focus {
      border-color: var(--green);
      box-shadow: 0 0 0 3px rgba(16, 185, 129, .1);
    }

    .fsel {
      background: var(--card);
      border: 1.5px solid var(--border);
      border-radius: var(--r-sm);
      padding: 9px 14px;
      font-family: 'Plus Jakarta Sans', sans-serif;
      font-size: 13px;
      color: var(--text);
      outline: none;
      cursor: pointer;
      transition: border-color .2s;
    }

    .fsel:focus {
      border-color: var(--green);
    }

    .date-range {
      display: flex;
      align-items: center;
      gap: 6px;
      background: var(--card);
      border: 1.5px solid var(--border);
      border-radius: var(--r-sm);
      padding: 7px 12px;
    }

    .date-range input {
      border: none;
      outline: none;
      font-family: 'Plus Jakarta Sans', sans-serif;
      font-size: 13px;
      color: var(--text);
      background: transparent;
      cursor: pointer;
    }

    .date-range span {
      color: var(--muted);
      font-size: 12px;
    }

    /* ── TABLE PANEL ── */
    .panel {
      background: var(--card);
      border: 1px solid var(--border);
      border-radius: var(--r);
      box-shadow: var(--shadow);
      overflow: hidden;
      animation: fadeUp .4s .18s ease both;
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
      white-space: nowrap;
      cursor: pointer;
      user-select: none;
    }

    thead th:hover {
      color: var(--text);
    }

    thead th .sort-icon {
      font-size: 10px;
      margin-left: 4px;
      opacity: .4;
    }

    thead th.sorted .sort-icon {
      opacity: 1;
      color: var(--green);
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
      padding: 13px 16px;
      font-size: 13.5px;
      vertical-align: middle;
    }

    .td-inv {
      font-family: 'Syne', sans-serif;
      font-weight: 700;
      font-size: 13px;
    }

    .td-client {
      display: flex;
      align-items: center;
      gap: 9px;
    }

    .client-av {
      width: 30px;
      height: 30px;
      border-radius: 50%;
      background: linear-gradient(135deg, var(--green), #0ea5e9);
      display: flex;
      align-items: center;
      justify-content: center;
      font-family: 'Syne', sans-serif;
      font-weight: 700;
      font-size: 11px;
      color: #fff;
      flex-shrink: 0;
    }

    .client-name {
      font-size: 13.5px;
      font-weight: 500;
    }

    .client-ph {
      font-size: 11.5px;
      color: var(--muted);
    }

    /* badges */
    .badge {
      display: inline-flex;
      align-items: center;
      gap: 4px;
      padding: 3px 9px;
      border-radius: 100px;
      font-size: 11px;
      font-weight: 600;
    }

    .b-g {
      background: var(--green-l);
      color: var(--green-d);
    }

    .b-a {
      background: var(--amber-l);
      color: #b45309;
    }

    .b-r {
      background: var(--red-l);
      color: var(--red);
    }

    .b-b {
      background: var(--blue-l);
      color: #1d4ed8;
    }

    .b-p {
      background: var(--purple-l);
      color: #6d28d9;
    }

    /* action btns in table */
    .td-acts {
      display: flex;
      gap: 6px;
    }

    /* pager */
    .pager {
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 13px 20px;
      border-top: 1px solid var(--border);
      flex-wrap: wrap;
      gap: 10px;
    }

    .pager-info {
      font-size: 12.5px;
      color: var(--muted);
    }

    .pager-btns {
      display: flex;
      gap: 4px;
    }

    .pg {
      width: 32px;
      height: 32px;
      border-radius: 6px;
      border: 1px solid var(--border);
      background: var(--card);
      display: flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      font-size: 13px;
      color: var(--muted);
      transition: all .15s;
      font-family: 'Plus Jakarta Sans', sans-serif;
    }

    .pg:hover,
    .pg.active {
      background: var(--green);
      color: #fff;
      border-color: var(--green);
    }

    .pg:disabled {
      opacity: .4;
      cursor: not-allowed;
    }

    /* ── INVOICE MODAL ── */
    .overlay {
      position: fixed;
      inset: 0;
      background: rgba(0, 0, 0, .45);
      z-index: 500;
      display: none;
      align-items: center;
      justify-content: center;
      padding: 20px;
      backdrop-filter: blur(2px);
    }

    .overlay.open {
      display: flex;
    }

    .modal {
      background: var(--card);
      border-radius: var(--r);
      width: 100%;
      max-width: 560px;
      box-shadow: var(--shadow-md);
      animation: modalIn .22s ease;
      max-height: 90vh;
      /* overflow-y: auto; */
    }

    @keyframes modalIn {
      from {
        opacity: 0;
        transform: scale(.96) translateY(-8px);
      }

      to {
        opacity: 1;
        transform: scale(1) translateY(0);
      }
    }

    .modal-head {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 18px 22px;
      border-bottom: 1px solid var(--border);
      position: sticky;
      top: 0;
      background: var(--card);
      z-index: 2;
    }

    .modal-head h3 {
      font-family: 'Syne', sans-serif;
      font-size: 17px;
      font-weight: 700;
    }

    .close-btn {
      width: 32px;
      height: 32px;
      border-radius: 6px;
      border: none;
      background: var(--subtle);
      color: var(--muted);
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 16px;
      transition: all .15s;
    }

    .close-btn:hover {
      background: var(--red-l);
      color: var(--red);
    }

    /* Invoice receipt style */
    .invoice-body {
      padding: 22px;
    }

    .inv-header {
      display: flex;
      justify-content: space-between;
      align-items: flex-start;
      margin-bottom: 22px;
    }

    .inv-logo {
      font-family: 'Syne', sans-serif;
      font-size: 20px;
      font-weight: 800;
      color: var(--text);
    }

    .inv-logo span {
      color: var(--green);
    }

    .inv-meta {
      text-align: right;
    }

    .inv-no {
      font-family: 'Syne', sans-serif;
      font-size: 15px;
      font-weight: 700;
      color: var(--green);
    }

    .inv-date {
      font-size: 12px;
      color: var(--muted);
      margin-top: 2px;
    }

    .inv-divider {
      height: 1px;
      background: var(--border);
      margin: 16px 0;
    }

    .inv-parties {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 16px;
      margin-bottom: 18px;
    }

    .inv-party-label {
      font-size: 10px;
      font-weight: 600;
      text-transform: uppercase;
      letter-spacing: .7px;
      color: var(--muted);
      margin-bottom: 5px;
    }

    .inv-party-name {
      font-size: 14px;
      font-weight: 700;
      margin-bottom: 2px;
    }

    .inv-party-detail {
      font-size: 12.5px;
      color: var(--muted);
    }

    .inv-table {
      width: 100%;
      border-collapse: collapse;
      margin-bottom: 16px;
    }

    .inv-table th {
      padding: 8px 12px;
      font-size: 11px;
      text-transform: uppercase;
      letter-spacing: .7px;
      color: var(--muted);
      font-weight: 600;
      text-align: left;
      background: var(--subtle);
      border-bottom: 1px solid var(--border);
    }

    .inv-table td {
      padding: 10px 12px;
      font-size: 13px;
      border-bottom: 1px solid var(--border);
    }

    .inv-table tr:last-child td {
      border-bottom: none;
    }

    .inv-totals {
      background: var(--subtle);
      border-radius: var(--r-sm);
      padding: 14px 16px;
    }

    .inv-total-row {
      display: flex;
      justify-content: space-between;
      font-size: 13px;
      color: var(--muted);
      margin-bottom: 6px;
    }

    .inv-total-row.final {
      font-size: 15px;
      font-weight: 700;
      color: var(--text);
      padding-top: 8px;
      border-top: 1px solid var(--border);
      margin-top: 4px;
      margin-bottom: 0;
    }

    .inv-total-row.final span:last-child {
      color: var(--green);
    }

    .inv-status-bar {
      display: flex;
      align-items: center;
      justify-content: space-between;
      margin-top: 18px;
      padding: 12px 16px;
      border-radius: var(--r-sm);
      border: 1px solid var(--border);
    }

    .modal-foot {
      display: flex;
      justify-content: flex-end;
      gap: 8px;
      padding: 14px 22px;
      border-top: 1px solid var(--border);
      background: var(--subtle);
    }

    /* delete confirm */
    .confirm-overlay {
      position: fixed;
      inset: 0;
      background: rgba(0, 0, 0, .5);
      z-index: 600;
      display: none;
      align-items: center;
      justify-content: center;
      padding: 20px;
      backdrop-filter: blur(2px);
    }

    .confirm-overlay.open {
      display: flex;
    }

    .confirm-box {
      background: var(--card);
      border-radius: var(--r);
      width: 100%;
      max-width: 360px;
      box-shadow: var(--shadow-md);
      padding: 28px;
      text-align: center;
      animation: modalIn .2s ease;
    }

    .confirm-icon {
      width: 54px;
      height: 54px;
      border-radius: 50%;
      background: var(--red-l);
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 24px;
      color: var(--red);
      margin: 0 auto 14px;
    }

    .confirm-box h3 {
      font-family: 'Syne', sans-serif;
      font-size: 17px;
      font-weight: 700;
      margin-bottom: 7px;
    }

    .confirm-box p {
      font-size: 13px;
      color: var(--muted);
      margin-bottom: 20px;
    }

    .confirm-btns {
      display: flex;
      gap: 10px;
      justify-content: center;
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
      .stat-strip {
        grid-template-columns: repeat(2, 1fr);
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

      .stat-strip {
        grid-template-columns: repeat(2, 1fr) !important;
      }

      .filter-row {
        flex-direction: column;
        align-items: stretch !important;
        gap: 12px !important;
      }

      .search-box {
        width: 100% !important;
      }

      .page-head {
        flex-direction: column;
        align-items: flex-start;
        gap: 12px;
      }

      .page-head .btn {
        width: 100%;
        justify-content: center;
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
      <a class="nav-a active" href="sales.php" data-tip="Sales"><i class="bi bi-cart-fill"></i><span
          class="lbl">Sales</span></a>
      <a class="nav-a" href="expenses.php" data-tip="Expenses"><i class="bi bi-wallet2"></i><span
          class="lbl">Expenses</span></a>
      <a class="nav-a" href="profit-loss.php" data-tip="Profit & Loss"><i class="bi bi-graph-up-arrow"></i><span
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

  <!-- ══ MAIN ══ -->
  <div class="sb-backdrop" id="sbBackdrop" onclick="toggleMobileMenu()"></div>
  <div class="main" id="mainWrap">
    <div class="topbar">
      <div style="display:flex; align-items:center;">
        <div class="hamburger" onclick="toggleMobileMenu()">
          <i class="bi bi-list"></i>
        </div>
        <div>
          <h1>Sales</h1>
          <p>Monitor and manage all transactions</p>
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

      <!-- Page head -->
      <div class="page-head">
        <div>
          <h2>Sales Management</h2>
          <p>All transactions recorded by Admin and Cashiers</p>
        </div>
        <div style="display:flex;gap:8px;">
          <button class="btn btn-ghost"><i class="bi bi-download"></i> Export CSV</button>
          <button class="btn btn-primary" onclick="openNewSale()"><i class="bi bi-plus-lg"></i> New Sale</button>
        </div>
      </div>

      <!-- Stats -->
      <div class="stat-strip">
        <div class="ss ss-g" style="animation-delay:.04s">
          <div class="ss-top">
            <div class="ss-icon si-g"><i class="bi bi-cart-check-fill"></i></div><span class="trend t-up" id="statSalesTrend"><i
                class="bi bi-arrow-up"></i>0%</span>
          </div>
          <div class="ss-val" id="statTotalSales">RWF 0</div>
          <div class="ss-lbl" id="statSalesLabel">Total Sales — Loading...</div>
        </div>
        <div class="ss ss-b" style="animation-delay:.08s">
          <div class="ss-top">
            <div class="ss-icon si-b"><i class="bi bi-receipt"></i></div><span class="trend t-up" id="statInvoiceTrend"><i
                class="bi bi-arrow-up"></i>0</span>
          </div>
          <div class="ss-val" id="statInvoiceCount">0</div>
          <div class="ss-lbl">Total Invoices</div>
        </div>
        <div class="ss ss-a" style="animation-delay:.12s">
          <div class="ss-top">
            <div class="ss-icon si-a"><i class="bi bi-hourglass-split"></i></div><span class="trend t-dn" id="statPendingTrend">0
              pending</span>
          </div>
          <div class="ss-val" id="statPendingPayments">RWF 0</div>
          <div class="ss-lbl">Pending Payments</div>
        </div>
        <div class="ss ss-p" style="animation-delay:.16s">
          <div class="ss-top">
            <div class="ss-icon si-p"><i class="bi bi-cash-stack"></i></div><span class="trend t-up">Live</span>
          </div>
          <div class="ss-val" id="statAvgSale">RWF 0</div>
          <div class="ss-lbl">Avg. Sale Value</div>
        </div>
      </div>

      <!-- Filter bar -->
      <div class="filter-bar">
        <div class="srch-wrap"><i class="bi bi-search"></i><input class="srch" type="text"
            placeholder="Search by invoice, client..." oninput="filterSales()" /></div>
        <select class="fsel" onchange="filterSales()" id="statusFilter">
          <option value="">All Statuses</option>
          <option value="Paid">Paid</option>
          <option value="Pending">Pending</option>
          <option value="Failed">Failed</option>
        </select>
        <select class="fsel" onchange="filterSales()" id="methodFilter">
          <option value="">All Methods</option>
          <option value="CASH">Cash</option>
          <option value="MOMO">MoMo</option>
          <option value="BANK">Bank</option>
        </select>
        <div class="date-range">
          <i class="bi bi-calendar3" style="color:var(--muted);font-size:13px;"></i>
          <input type="date" value="2026-02-01" />
          <span>→</span>
          <input type="date" value="2026-02-23" />
        </div>
      </div>

      <!-- Table -->
      <div class="panel">
        <div class="panel-head">
          <span class="panel-title">All Sales Transactions</span>
          <span style="font-size:12px;color:var(--muted);" id="rowCount">Showing 10 records</span>
        </div>
        <div class="tbl-wrap">
          <table>
            <thead>
              <tr>
                <th onclick="sortTable('invoice')">Invoice <i class="bi bi-arrow-down-up sort-icon"></i></th>
                <th>Client</th>
                <th onclick="sortTable('amount')">Amount <i class="bi bi-arrow-down-up sort-icon"></i></th>
                <th>Discount</th>
                <th>Final</th>
                <th>Method</th>
                <th onclick="sortTable('date')">Date <i class="bi bi-arrow-down-up sort-icon"></i></th>
                <th>Status</th>
                <th>Cashier</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody id="salesBody"></tbody>
          </table>
        </div>
        <div class="pager">
          <span class="pager-info" id="pagerInfo">Showing 1–10 of 10 records</span>
          <div class="pager-btns">
            <button class="pg" disabled><i class="bi bi-chevron-left"></i></button>
            <button class="pg active">1</button>
            <button class="pg">2</button>
            <button class="pg"><i class="bi bi-chevron-right"></i></button>
          </div>
        </div>
      </div>


    </div>
  </div>

  <!-- ══ INVOICE MODAL ══ -->
  <div class="overlay" id="invoiceModal">
    <div class="modal">
      <div class="modal-head">
        <h3 id="invModalTitle">Invoice #INV-0041</h3>
        <button class="close-btn" onclick="closeInvoice()"><i class="bi bi-x-lg"></i></button>
      </div>
      <div class="invoice-body" id="invoiceContent"></div>
      <div class="modal-foot">
        <button class="btn btn-ghost" onclick="closeInvoice()">Close</button>
        <button class="btn btn-ghost"><i class="bi bi-printer"></i> Print</button>
        <button class="btn btn-primary"><i class="bi bi-download"></i> Download PDF</button>
      </div>
    </div>
  </div>

  <!-- ══ DELETE CONFIRM ══ -->
  <div class="confirm-overlay" id="confirmDel">
    <div class="confirm-box">
      <div class="confirm-icon"><i class="bi bi-trash3-fill"></i></div>
      <h3>Delete this sale?</h3>
      <p>Invoice <strong id="delInvNo"></strong> will be permanently removed. This affects your financial records.</p>
      <div class="confirm-btns">
        <button class="btn btn-ghost" onclick="closeConfirm()">Cancel</button>
        <button class="btn btn-del" onclick="doDelete()"><i class="bi bi-trash3"></i> Delete</button>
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
    window.addEventListener('DOMContentLoaded', () => {
      const t = localStorage.getItem('theme_pref');
      if (t === 'dark' || (t === 'system' && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
        document.documentElement.setAttribute('data-theme', 'dark');
        const icon = document.getElementById('themeIcon');
        if (icon) icon.className = 'bi bi-sun-fill';
      }
    });
    /* ── DATA ── */
    let sales = [];
    let deleteId = null;

    function loadSales() {
      fetch('../backend/api.php/sales')
        .then(res => res.json())
        .then(data => {
          if (data.success) {
            sales = data.sales.map(s => ({
              id: s.sale_id,
              inv: s.invoice_no,
              client: s.client_name || 'Guest',
              phone: s.phone_number || '',
              amount: parseFloat(s.total_amount),
              disc: parseFloat(s.discount),
              final: parseFloat(s.final_amount),
              method: s.payment_method,
              date: s.sale_date.slice(0, 10),
              status: s.payment_status || 'Paid',
              cashier: s.user_name || 'System',
              items: []
            }));
            
            // Update stats
            const totalSales = sales.reduce((acc, s) => acc + s.final, 0);
            const pendingSales = sales.filter(s => s.status === 'Pending');
            const pendingTotal = pendingSales.reduce((acc, s) => acc + s.final, 0);
            const avgSale = sales.length ? (totalSales / sales.length) : 0;

            document.getElementById('statTotalSales').textContent = fmtRWF(totalSales);
            document.getElementById('statInvoiceCount').textContent = sales.length;
            document.getElementById('statPendingPayments').textContent = fmtRWF(pendingTotal);
            document.getElementById('statAvgSale').textContent = fmtRWF(avgSale);
            document.getElementById('statPendingTrend').textContent = `${pendingSales.length} pending`;
            
            const monthNames = ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"];
            const now = new Date();
            document.getElementById('statSalesLabel').textContent = `Total Sales — ${monthNames[now.getMonth()]} ${now.getFullYear()}`;
            
            renderSales(sales);
          }
        });
    }

    const initials = n => n.split(' ').map(w => w[0]).join('').slice(0, 2).toUpperCase();
    const fmtRWF = n => 'RWF ' + Number(n).toLocaleString();

    function statusBadge(s) {
      const map = { Paid: 'b-g', Pending: 'b-a', Failed: 'b-r' };
      const icons = { Paid: 'check-circle-fill', Pending: 'hourglass-split', Failed: 'x-circle-fill' };
      return `<span class="badge ${map[s] || 'b-b'}"><i class="bi bi-${icons[s] || 'circle'}"></i> ${s}</span>`;
    }

    function methodBadge(m) {
      const map = { CASH: 'b-g', MOMO: 'b-b', BANK: 'b-p' };
      return `<span class="badge ${map[m] || 'b-b'}">${m}</span>`;
    }

    function renderSales(data) {
      const tbody = document.getElementById('salesBody');
      if (!data.length) {
        tbody.innerHTML = `<tr><td colspan="10" style="text-align:center;padding:36px;color:var(--muted);"><i class="bi bi-inbox" style="font-size:30px;display:block;margin-bottom:8px;"></i>No sales found.</td></tr>`;
        return;
      }
      tbody.innerHTML = data.map(s => `
      <tr>
        <td class="td-inv">#${s.inv}</td>
        <td>
          <div class="td-client">
            <div class="client-av">${initials(s.client)}</div>
            <div><div class="client-name">${s.client}</div><div class="client-ph">${s.phone}</div></div>
          </div>
        </td>
        <td style="color:var(--muted);">${fmtRWF(s.amount)}</td>
        <td style="color:var(--red);font-size:12.5px;">${s.disc > 0 ? '-' + fmtRWF(s.disc) : '—'}</td>
        <td style="font-weight:700;color:var(--green);">${fmtRWF(s.final)}</td>
        <td>${methodBadge(s.method)}</td>
        <td style="font-size:12.5px;color:var(--muted);">${s.date}</td>
        <td>${statusBadge(s.status)}</td>
        <td style="font-size:12.5px;">${s.cashier}</td>
        <td><div class="td-acts">
          <button class="btn btn-sm btn-view" onclick="viewInvoice(${s.id})"><i class="bi bi-eye"></i> View</button>
          <button class="btn btn-sm btn-del" onclick="openConfirm(${s.id})"><i class="bi bi-trash3"></i></button>
        </div></td>
      </tr>`).join('');
      document.getElementById('rowCount').textContent = `Showing ${data.length} record${data.length !== 1 ? 's' : ''}`;
      document.getElementById('pagerInfo').textContent = `Showing 1–${data.length} of ${data.length} records`;
    }

    function filterSales() {
      const q = document.querySelector('.srch').value.toLowerCase();
      const st = document.getElementById('statusFilter').value;
      const mt = document.getElementById('methodFilter').value;
      renderSales(sales.filter(s =>
        (s.inv.toLowerCase().includes(q) || s.client.toLowerCase().includes(q)) &&
        (!st || s.status === st) &&
        (!mt || s.method === mt)
      ));
    }

    /* ── Invoice modal ── */
    function viewInvoice(id) {
      fetch(`../backend/api.php/sales?id=${id}`)
        .then(res => res.json())
        .then(data => {
          if (data.success) {
            const s = {
              id: data.sale.sale_id,
              inv: data.sale.invoice_no,
              client: data.sale.client_name || 'Guest',
              phone: data.sale.phone_number || '',
              amount: parseFloat(data.sale.total_amount),
              disc: parseFloat(data.sale.discount),
              final: parseFloat(data.sale.final_amount),
              method: data.sale.payment_method,
              date: data.sale.sale_date.slice(0, 10),
              status: data.sale.payment_status || 'Paid',
              cashier: data.sale.user_name || 'System',
              items: data.sale.details.map(d => ({
                name: d.product_name || d.service_name,
                qty: d.quantity,
                price: d.unit_price
              }))
            };
            
            document.getElementById('invModalTitle').textContent = `Invoice #${s.inv}`;
            const statusColor = { Paid: 'var(--green)', Pending: 'var(--amber)', Failed: 'var(--red)' };
            document.getElementById('invoiceContent').innerHTML = `
            <div class="inv-header">
              <div>
                <div class="inv-logo">Smart<span>Biz</span></div>
                <div style="font-size:12px;color:var(--muted);margin-top:3px;">Karongi, Western Province, Rwanda</div>
              </div>
              <div class="inv-meta">
                <div class="inv-no">#${s.inv}</div>
                <div class="inv-date">Issued: ${s.date}</div>
                <div style="margin-top:6px;">${statusBadge(s.status)}</div>
              </div>
            </div>
            <div class="inv-divider"></div>
            <div class="inv-parties">
              <div>
                <div class="inv-party-label">Bill To</div>
                <div class="inv-party-name">${s.client}</div>
                <div class="inv-party-detail">${s.phone}</div>
              </div>
              <div>
                <div class="inv-party-label">Handled By</div>
                <div class="inv-party-name">${s.cashier}</div>
                <div class="inv-party-detail">Payment: ${methodBadge(s.method)}</div>
              </div>
            </div>
            <table class="inv-table">
              <thead><tr><th>Item</th><th>Qty</th><th>Unit Price</th><th style="text-align:right;">Subtotal</th></tr></thead>
              <tbody>
                ${s.items.map(i => `<tr>
                  <td>${i.name}</td>
                  <td>${i.qty}</td>
                  <td>${fmtRWF(i.price)}</td>
                  <td style="text-align:right;font-weight:600;">${fmtRWF(i.qty * i.price)}</td>
                </tr>`).join('')}
              </tbody>
            </table>
            <div class="inv-totals">
              <div class="inv-total-row"><span>Subtotal</span><span>${fmtRWF(s.amount)}</span></div>
              <div class="inv-total-row"><span>Discount</span><span style="color:var(--red);">- ${fmtRWF(s.disc)}</span></div>
              <div class="inv-total-row final"><span>Total Due</span><span>${fmtRWF(s.final)}</span></div>
            </div>
            <div class="inv-status-bar">
              <span style="font-size:13px;color:var(--muted);">Payment Status</span>
              <span style="font-weight:700;color:${statusColor[s.status] || 'var(--text)'};">${s.status}</span>
            </div>`;
            document.getElementById('invoiceModal').classList.add('open');
          }
        });
    }

    function closeInvoice() { document.getElementById('invoiceModal').classList.remove('open'); }

    /* ── Delete ── */
    function openConfirm(id) {
      deleteId = id;
      document.getElementById('delInvNo').textContent = '#' + sales.find(x => x.id === id).inv;
      document.getElementById('confirmDel').classList.add('open');
    }
    function closeConfirm() { document.getElementById('confirmDel').classList.remove('open'); deleteId = null; }
    function doDelete() { 
      fetch(`../backend/api.php/sales?id=${deleteId}`, { method: 'DELETE' })
        .then(res => res.json())
        .then(data => {
          if (data.success) {
            showNotification('Success', 'Sale deleted', 'success');
            closeConfirm();
            loadSales();
          } else {
            showNotification('Error', data.message, 'error');
          }
        });
    }

    function openNewSale() { window.location.href = 'admin-record-sale.php'; }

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
      loadSales();
    });
  </script>
</body>

</html>