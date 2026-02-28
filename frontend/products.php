<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>SmartBiz â€” Products</title>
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
      --r: 12px;
      --r-sm: 8px;
      --shadow: 0 1px 3px rgba(0, 0, 0, .08), 0 1px 2px rgba(0, 0, 0, .05);
      --shadow-md: 0 4px 24px rgba(0, 0, 0, .1);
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

    /* â”€â”€ SIDEBAR (reused) â”€â”€ */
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

    /* â”€â”€ MAIN â”€â”€ */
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

    /* â”€â”€ BUTTONS â”€â”€ */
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

    .btn-edit {
      background: var(--blue-l);
      color: var(--blue);
      border: 1px solid #bfdbfe;
    }

    .btn-edit:hover {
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

    /* â”€â”€ PAGE HEAD â”€â”€ */
    .page-head {
      display: flex;
      justify-content: space-between;
      align-items: center;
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

    .head-actions {
      display: flex;
      gap: 8px;
      align-items: center;
    }

    /* â”€â”€ FILTER BAR â”€â”€ */
    .filter-bar {
      display: flex;
      gap: 10px;
      align-items: center;
      margin-bottom: 20px;
      flex-wrap: wrap;
    }

    .search-wrap {
      position: relative;
      flex: 1;
      min-width: 220px;
    }

    .search-wrap i {
      position: absolute;
      left: 12px;
      top: 50%;
      transform: translateY(-50%);
      color: var(--muted);
      font-size: 15px;
    }

    .search-input {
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

    .search-input:focus {
      border-color: var(--green);
      box-shadow: 0 0 0 3px rgba(16, 185, 129, .1);
    }

    .filter-select {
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

    .filter-select:focus {
      border-color: var(--green);
    }

    /* â”€â”€ STAT STRIP â”€â”€ */
    .stat-strip {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 12px;
      margin-bottom: 20px;
    }

    .ss-card {
      background: var(--card);
      border: 1px solid var(--border);
      border-radius: var(--r);
      padding: 14px 16px;
      display: flex;
      align-items: center;
      gap: 12px;
      box-shadow: var(--shadow);
      animation: fadeUp .4s ease both;
    }

    .ss-icon {
      width: 38px;
      height: 38px;
      border-radius: 9px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 17px;
      flex-shrink: 0;
    }

    .ss-i-green {
      background: var(--green-l);
      color: var(--green);
    }

    .ss-i-blue {
      background: var(--blue-l);
      color: var(--blue);
    }

    .ss-i-amber {
      background: var(--amber-l);
      color: var(--amber);
    }

    .ss-i-red {
      background: var(--red-l);
      color: var(--red);
    }

    .ss-val {
      font-family: 'Syne', sans-serif;
      font-size: 20px;
      font-weight: 700;
    }

    .ss-lbl {
      font-size: 11.5px;
      color: var(--muted);
    }

    /* â”€â”€ TABLE PANEL â”€â”€ */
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
      padding: 14px 20px;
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
      padding: 11px 16px;
      font-size: 11px;
      text-transform: uppercase;
      letter-spacing: .8px;
      color: var(--muted);
      font-weight: 600;
      text-align: left;
      background: var(--subtle);
      border-bottom: 1px solid var(--border);
      white-space: nowrap;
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

    .td-name {
      font-weight: 600;
      color: var(--text);
    }

    .td-desc {
      font-size: 12.5px;
      color: var(--muted);
      max-width: 200px;
      overflow: hidden;
      text-overflow: ellipsis;
      white-space: nowrap;
    }

    .td-price {
      font-family: 'Syne', sans-serif;
      font-weight: 700;
      color: var(--green);
    }

    .td-actions {
      display: flex;
      gap: 6px;
    }

    /* stock badge */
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

    /* product thumbnail */
    .prod-thumb {
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .thumb-icon {
      width: 36px;
      height: 36px;
      border-radius: 8px;
      background: var(--subtle);
      border: 1px solid var(--border);
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 17px;
      color: var(--muted);
      flex-shrink: 0;
    }

    /* pagination */
    .pager {
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 14px 20px;
      border-top: 1px solid var(--border);
    }

    .pager-info {
      font-size: 13px;
      color: var(--muted);
    }

    .pager-btns {
      display: flex;
      gap: 4px;
    }

    .pg-btn {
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
    }

    .pg-btn:hover,
    .pg-btn.active {
      background: var(--green);
      color: #fff;
      border-color: var(--green);
    }

    .pg-btn:disabled {
      opacity: .4;
      cursor: not-allowed;
    }

    /* â”€â”€ MODAL â”€â”€ */
    .overlay {
      position: fixed;
      inset: 0;
      background: rgba(0, 0, 0, .45);
      z-index: 500;
      display: none;
      align-items: center;
      justify-content: center;
      padding: 20px;
    }

    .overlay.open {
      display: flex;
    }

    .modal {
      background: var(--card);
      border-radius: var(--r);
      width: 100%;
      max-width: 520px;
      box-shadow: var(--shadow-md);
      animation: modalIn .25s ease;
    }

    .modal-head {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 18px 22px;
      border-bottom: 1px solid var(--border);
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

    .modal-body {
      padding: 22px;
    }

    .mfield {
      margin-bottom: 16px;
    }

    .mfield label {
      display: block;
      font-size: 11px;
      font-weight: 600;
      text-transform: uppercase;
      letter-spacing: .7px;
      color: var(--muted);
      margin-bottom: 6px;
    }

    .mfield input,
    .mfield select,
    .mfield textarea {
      width: 100%;
      background: var(--card);
      border: 1.5px solid var(--border);
      border-radius: var(--r-sm);
      padding: 10px 14px;
      color: var(--text);
      font-family: 'Plus Jakarta Sans', sans-serif;
      font-size: 14px;
      outline: none;
      transition: border-color .2s, box-shadow .2s;
      resize: vertical;
    }

    .mfield input:focus,
    .mfield select:focus,
    .mfield textarea:focus {
      border-color: var(--green);
      box-shadow: 0 0 0 3px rgba(16, 185, 129, .1);
    }

    .mrow {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 12px;
    }

    .modal-foot {
      display: flex;
      justify-content: flex-end;
      gap: 8px;
      padding: 14px 22px;
      border-top: 1px solid var(--border);
      background: var(--subtle);
    }

    @keyframes modalIn {
      from {
        opacity: 0;
        transform: scale(.95) translateY(-10px);
      }

      to {
        opacity: 1;
        transform: scale(1) translateY(0);
      }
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
    }

    .confirm-overlay.open {
      display: flex;
    }

    .confirm-box {
      background: var(--card);
      border-radius: var(--r);
      width: 100%;
      max-width: 380px;
      box-shadow: var(--shadow-md);
      padding: 28px;
      text-align: center;
      animation: modalIn .2s ease;
    }

    .confirm-icon {
      width: 56px;
      height: 56px;
      border-radius: 50%;
      background: var(--red-l);
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 26px;
      color: var(--red);
      margin: 0 auto 16px;
    }

    .confirm-box h3 {
      font-family: 'Syne', sans-serif;
      font-size: 17px;
      font-weight: 700;
      margin-bottom: 8px;
    }

    .confirm-box p {
      font-size: 13.5px;
      color: var(--muted);
      margin-bottom: 22px;
    }

    .confirm-btns {
      display: flex;
      gap: 10px;
      justify-content: center;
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

      .filter-bar {
        flex-direction: column;
        align-items: stretch !important;
        gap: 12px !important;
      }

      .search-wrap {
        width: 100% !important;
      }

      .page-head {
        flex-direction: column;
        align-items: flex-start;
        gap: 12px;
      }

      .page-head .btn,
      .page-head .head-actions .btn {
        width: 100%;
        justify-content: center;
      }

      .head-actions {
        width: 100%;
        display: flex;
        flex-direction: column;
        gap: 8px;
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

  <!-- â•â• SIDEBAR â•â• -->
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
      <a class="nav-a active" href="products.php" data-tip="Products"><i class="bi bi-box-seam-fill"></i><span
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
      <a class="nav-a" href="profit-loss.php" data-tip="Profit &amp; Loss"><i class="bi bi-graph-up-arrow"></i><span
          class="lbl">Profit &amp; Loss</span></a>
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
        <i class="bi bi-box-arrow-right u-logout"></i>
      </a>
    </div>
  </aside>

  <!-- â•â• MAIN â•â• -->
  <div class="sb-backdrop" id="sbBackdrop" onclick="toggleMobileMenu()"></div>
  <div class="main" id="mainWrap">
    <div class="topbar">
      <div style="display:flex; align-items:center;">
        <div class="hamburger" onclick="toggleMobileMenu()">
          <i class="bi bi-list"></i>
        </div>
        <div>
          <h1>Products</h1>
          <p>Manage your inventory and pricing</p>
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
          <h2>Product Inventory</h2>
          <p><span id="headCount">0</span> products registered · Last updated today</p>
        </div>
        <div class="head-actions">
          <button class="btn btn-ghost"><i class="bi bi-download"></i> Export CSV</button>
          <button class="btn btn-primary" onclick="openModal()"><i class="bi bi-plus-lg"></i> Add Product</button>
        </div>
      </div>

      <!-- Stat strip -->
      <div class="stat-strip">
        <div class="ss-card" style="animation-delay:.04s">
          <div class="ss-icon ss-i-green"><i class="bi bi-box-seam-fill"></i></div>
          <div>
            <div class="ss-val" id="statTotalProds">0</div>
            <div class="ss-lbl">Total Products</div>
          </div>
        </div>
        <div class="ss-card" style="animation-delay:.08s">
          <div class="ss-icon ss-i-blue"><i class="bi bi-check-circle-fill"></i></div>
          <div>
            <div class="ss-val" id="statTotalStock">0</div>
            <div class="ss-lbl">Items in Stock</div>
          </div>
        </div>
        <div class="ss-card" style="animation-delay:.12s">
          <div class="ss-icon ss-i-amber"><i class="bi bi-exclamation-triangle-fill"></i></div>
          <div>
            <div class="ss-val" id="statLowStock">0</div>
            <div class="ss-lbl">Low Stock</div>
          </div>
        </div>
        <div class="ss-card" style="animation-delay:.16s">
          <div class="ss-icon ss-i-red"><i class="bi bi-x-circle-fill"></i></div>
          <div>
            <div class="ss-val" id="statOutStock">0</div>
            <div class="ss-lbl">Out of Stock</div>
          </div>
        </div>
      </div>

      <!-- Filter bar -->
      <div class="filter-bar">
        <div class="search-wrap">
          <i class="bi bi-search"></i>
          <input class="search-input" type="text" placeholder="Search products..." id="searchInput"
            oninput="filterTable()" />
        </div>
        <select class="filter-select" onchange="filterTable()" id="stockFilter">
          <option value="">All Stock</option>
          <option value="ok">In Stock</option>
          <option value="low">Low Stock</option>
          <option value="out">Out of Stock</option>
        </select>
        <select class="filter-select">
          <option>All Categories</option>
          <option>Electronics</option>
          <option>Accessories</option>
          <option>Storage</option>
        </select>
      </div>

      <!-- Products table -->
      <div class="panel">
        <div class="panel-head">
          <span class="panel-title">All Products</span>
          <span style="font-size:12.5px;color:var(--muted);" id="rowCount">Showing 12 products</span>
        </div>
        <div class="tbl-wrap">
          <table id="productTable">
            <thead>
              <tr>
                <th>#</th>
                <th>Product Name</th>
                <th>Description</th>
                <th>Unit Price</th>
                <th>Stock Qty</th>
                <th>Status</th>
                <th>Created By</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody id="tableBody">
              <!-- JS rendered -->
            </tbody>
          </table>
        </div>
        <div class="pager">
          <span class="pager-info">Showing 1â€“12 of 12 products</span>
          <div class="pager-btns">
            <button class="pg-btn" disabled><i class="bi bi-chevron-left"></i></button>
            <button class="pg-btn active">1</button>
            <button class="pg-btn">2</button>
            <button class="pg-btn"><i class="bi bi-chevron-right"></i></button>
          </div>
        </div>
      </div>

    </div>
  </div>

  <!-- â•â• ADD / EDIT MODAL â•â• -->
  <div class="overlay" id="productModal">
    <div class="modal">
      <div class="modal-head">
        <h3 id="modalTitle">Add New Product</h3>
        <button class="close-btn" onclick="closeModal()"><i class="bi bi-x-lg"></i></button>
      </div>
      <div class="modal-body">
        <div class="mfield">
          <label>Product Name *</label>
          <input type="text" id="mName" placeholder="e.g. Laptop HP 15" />
        </div>
        <div class="mfield">
          <label>Description</label>
          <textarea id="mDesc" rows="2" placeholder="Brief product description..."></textarea>
        </div>
        <div class="mrow">
          <div class="mfield">
            <label>Unit Price (RWF) *</label>
            <input type="number" id="mPrice" placeholder="0" />
          </div>
          <div class="mfield">
            <label>Stock Quantity *</label>
            <input type="number" id="mQty" placeholder="0" />
          </div>
        </div>
        <div class="mfield">
          <label>Category</label>
          <select id="mCat">
            <option>Electronics</option>
            <option>Accessories</option>
            <option>Storage</option>
            <option>Peripherals</option>
            <option>Other</option>
          </select>
        </div>
      </div>
      <div class="modal-foot">
        <button class="btn btn-ghost" onclick="closeModal()">Cancel</button>
        <button class="btn btn-primary" onclick="saveProduct()"><i class="bi bi-check-lg"></i> Save Product</button>
      </div>
    </div>
  </div>

  <!-- â•â• DELETE CONFIRM â•â• -->
  <div class="confirm-overlay" id="confirmModal">
    <div class="confirm-box">
      <div class="confirm-icon"><i class="bi bi-trash3-fill"></i></div>
      <h3>Delete Product?</h3>
      <p>This will permanently remove <strong id="deleteName"></strong> from your inventory. This action cannot be
        undone.</p>
      <div class="confirm-btns">
        <button class="btn btn-ghost" onclick="closeConfirm()">Cancel</button>
        <button class="btn btn-del" onclick="confirmDelete()"><i class="bi bi-trash3"></i> Delete</button>
      </div>
    </div>
  </div>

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
    /* â”€â”€ Data â”€â”€ */
    let products = [];
    let deleteId = null, editId = null;
    let categories = ['Electronics', 'Accessories', 'Storage', 'Peripherals', 'Other'];

    const icons = { Electronics: 'bi-laptop', Accessories: 'bi-headphones', Storage: 'bi-device-hdd', Peripherals: 'bi-mouse' };

    function loadProducts() {
      fetch('../backend/api.php/products')
        .then(res => res.json())
        .then(data => {
          if (data.success) {
            products = data.products.map(p => ({
              id: p.product_id,
              name: p.product_name,
              desc: p.description || '--',
              price: parseFloat(p.unit_price),
              qty: parseInt(p.stock_quantity),
              cat: p.category || 'Other',
              by: p.created_by_name || 'System'
            }));
            filterTable();
          }
        });
    }

    function stockStatus(qty) {
      if (qty === 0) return '<span class="badge b-red"><i class="bi bi-x-circle-fill"></i> Out of Stock</span>';
      if (qty <= 3) return '<span class="badge b-amber"><i class="bi bi-exclamation-triangle-fill"></i> Low Stock</span>';
      return '<span class="badge b-green"><i class="bi bi-check-circle-fill"></i> In Stock</span>';
    }

    function renderTable(data) {
      const tbody = document.getElementById('tableBody');
      if (data.length === 0) {
        tbody.innerHTML = `<tr><td colspan="8" style="text-align:center;padding:32px;color:var(--muted);">
          <i class="bi bi-inbox" style="font-size:32px;display:block;margin-bottom:8px;"></i>No products found.</td></tr>`;
        return;
      }
      tbody.innerHTML = data.map((p, i) => `
        <tr>
          <td style="color:var(--muted);font-size:12px;">${String(i + 1).padStart(2, '0')}</td>
          <td>
            <div class="prod-thumb">
              <div class="thumb-icon"><i class="bi ${icons[p.cat] || 'bi-box-seam'}"></i></div>
              <div>
                <div class="td-name">${p.name}</div>
                <div style="font-size:11px;color:var(--muted);">${p.cat}</div>
              </div>
            </div>
          </td>
          <td class="td-desc">${p.desc}</td>
          <td class="td-price">RWF ${p.price.toLocaleString()}</td>
          <td style="font-family:'Syne',sans-serif;font-weight:700;">${p.qty}</td>
          <td>${stockStatus(p.qty)}</td>
          <td style="font-size:12.5px;color:var(--muted);">${p.by}</td>
          <td>
            <div class="td-actions">
              <button class="btn btn-sm btn-edit" onclick="editProduct(${p.id})"><i class="bi bi-pencil"></i> Edit</button>
              <button class="btn btn-sm btn-del" onclick="openConfirm(${p.id},'${p.name}')"><i class="bi bi-trash3"></i></button>
            </div>
          </td>
        </tr>`).join('');
      document.getElementById('rowCount').textContent = `Showing ${data.length} product${data.length !== 1 ? 's' : ''}`;
      
      // Update stats based on full products array
      document.getElementById('headCount').textContent = products.length;
      document.getElementById('statTotalProds').textContent = products.length;
      document.getElementById('statTotalStock').textContent = products.reduce((acc, p) => acc + p.qty, 0);
      document.getElementById('statLowStock').textContent = products.filter(p => p.qty > 0 && p.qty <= 3).length;
      document.getElementById('statOutStock').textContent = products.filter(p => p.qty === 0).length;
    }

    function filterTable() {
      const q = document.getElementById('searchInput').value.toLowerCase();
      const sf = document.getElementById('stockFilter').value;
      let filtered = products.filter(p => {
        const match = p.name.toLowerCase().includes(q) || p.desc.toLowerCase().includes(q) || p.cat.toLowerCase().includes(q);
        const stockOk = !sf || (sf === 'ok' && p.qty > 3) || (sf === 'low' && p.qty > 0 && p.qty <= 3) || (sf === 'out' && p.qty === 0);
        return match && stockOk;
      });
      renderTable(filtered);
    }

    /* â”€â”€ Modal â”€â”€ */
    function openModal(id = null) {
      editId = id;
      document.getElementById('modalTitle').textContent = id ? 'Edit Product' : 'Add New Product';
      if (id) {
        const p = products.find(x => x.id === id);
        document.getElementById('mName').value = p.name;
        document.getElementById('mDesc').value = p.desc;
        document.getElementById('mPrice').value = p.price;
        document.getElementById('mQty').value = p.qty;
        document.getElementById('mCat').value = p.cat;
      } else {
        ['mName', 'mDesc', 'mPrice', 'mQty'].forEach(id => document.getElementById(id).value = '');
      }
      document.getElementById('productModal').classList.add('open');
    }

    function closeModal() { document.getElementById('productModal').classList.remove('open'); editId = null; }

    function saveProduct() {
      const name = document.getElementById('mName').value.trim();
      const price = document.getElementById('mPrice').value;
      const qty = document.getElementById('mQty').value;
      const desc = document.getElementById('mDesc').value;
      const cat = document.getElementById('mCat').value;

      if (!name || !price) { showNotification('Error', 'Please fill in required fields.', 'error'); return; }

      const formData = new FormData();
      if (editId) formData.append('product_id', editId);
      formData.append('product_name', name);
      formData.append('description', desc);
      formData.append('unit_price', price);
      formData.append('stock_quantity', qty);
      formData.append('category', cat);

      const method = editId ? 'POST' : 'POST'; // Assuming POST handles both if ID is present or use separate logic if API requires PUT
      
      fetch('../backend/api.php/products' + (editId ? `?id=${editId}` : ''), {
        method: 'POST', // Adjust based on product_actions.php logic
        body: formData
      })
      .then(res => res.json())
      .then(data => {
        if (data.success) {
          showNotification('Success', data.message, 'success');
          closeModal();
          loadProducts();
        } else {
          showNotification('Error', data.message, 'error');
        }
      });
    }

    /* â”€â”€ Delete â”€â”€ */
    function openConfirm(id, name) {
      deleteId = id;
      document.getElementById('deleteName').textContent = name;
      document.getElementById('confirmModal').classList.add('open');
    }
    function closeConfirm() { document.getElementById('confirmModal').classList.remove('open'); deleteId = null; }
    function confirmDelete() {
      fetch(`../backend/api.php/products?id=${deleteId}`, { method: 'DELETE' })
        .then(res => res.json())
        .then(data => {
          if (data.success) {
            showNotification('Success', 'Product deleted', 'success');
            closeConfirm();
            loadProducts();
          } else {
            showNotification('Error', data.message, 'error');
          }
        });
    }

    function editProduct(id) { openModal(id); }

    /* â”€â”€ Sidebar â”€â”€ */
    function toggleSidebar() {
      document.getElementById('sidebar').classList.toggle('col');
      document.body.classList.toggle('col-mode');
      localStorage.setItem('sb_col', document.getElementById('sidebar').classList.contains('col') ? '1' : '0');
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
      loadProducts();
    });

    // close modal on overlay click
    document.getElementById('productModal').addEventListener('click', e => { if (e.target === e.currentTarget) closeModal(); });
    document.getElementById('confirmModal').addEventListener('click', e => { if (e.target === e.currentTarget) closeConfirm(); });
  </script>
  <script src="../js/notifications.js"></script>
</body>

</html>
