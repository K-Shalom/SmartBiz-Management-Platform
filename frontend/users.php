<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>SmartBiz â€” Users</title>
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
      display: flex;
      align-items: center;
      justify-content: center;
      font-family: 'Syne', sans-serif;
      font-weight: 700;
      font-size: 12px;
      color: #fff;
      flex-shrink: 0;
    }

    .av-a {
      background: linear-gradient(135deg, var(--green), #0ea5e9);
    }

    .av-c {
      background: linear-gradient(135deg, var(--blue), var(--purple));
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
      padding: 5px 10px;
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

    .btn-rst {
      background: var(--amber-l);
      color: #b45309;
      border: 1px solid #fde68a;
    }

    .btn-rst:hover {
      background: var(--amber);
      color: #fff;
    }

    /* admin banner */
    .admin-banner {
      display: flex;
      align-items: center;
      gap: 10px;
      background: rgba(139, 92, 246, .06);
      border: 1px solid rgba(139, 92, 246, .2);
      border-radius: var(--r-sm);
      padding: 11px 16px;
      margin-bottom: 22px;
      animation: fadeUp .4s ease both;
    }

    .admin-banner i {
      color: var(--purple);
      font-size: 18px;
    }

    .admin-banner p {
      font-size: 13px;
      color: var(--muted);
    }

    .admin-banner strong {
      color: var(--purple);
    }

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

    /* stats */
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
      transition: transform .15s;
    }

    .ss:hover {
      transform: translateY(-2px);
    }

    .ss::after {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      height: 3px;
    }

    .ss-p::after {
      background: linear-gradient(90deg, var(--purple), transparent);
    }

    .ss-b::after {
      background: linear-gradient(90deg, var(--blue), transparent);
    }

    .ss-g::after {
      background: linear-gradient(90deg, var(--green), transparent);
    }

    .ss-a::after {
      background: linear-gradient(90deg, var(--amber), transparent);
    }

    .ss-icon {
      width: 40px;
      height: 40px;
      border-radius: 10px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 17px;
      margin-bottom: 10px;
    }

    .si-p {
      background: var(--purple-l);
      color: var(--purple);
    }

    .si-b {
      background: var(--blue-l);
      color: var(--blue);
    }

    .si-g {
      background: var(--green-l);
      color: var(--green);
    }

    .si-a {
      background: var(--amber-l);
      color: var(--amber);
    }

    .ss-val {
      font-family: 'Syne', sans-serif;
      font-size: 28px;
      font-weight: 800;
      letter-spacing: -.5px;
      margin-bottom: 2px;
    }

    .ss-lbl {
      font-size: 12px;
      color: var(--muted);
    }

    /* filter */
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
      transition: border-color .2s;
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
    }

    .vt {
      display: flex;
      gap: 3px;
      background: var(--subtle);
      border: 1px solid var(--border);
      border-radius: var(--r-sm);
      padding: 3px;
    }

    .vt-btn {
      width: 32px;
      height: 30px;
      border: none;
      background: transparent;
      border-radius: 5px;
      display: flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      color: var(--muted);
      font-size: 14px;
      transition: all .15s;
    }

    .vt-btn.on {
      background: var(--card);
      color: var(--text);
      box-shadow: var(--shadow);
    }

    /* user cards */
    .users-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(290px, 1fr));
      gap: 16px;
    }

    .uc {
      background: var(--card);
      border: 1px solid var(--border);
      border-radius: var(--r);
      box-shadow: var(--shadow);
      padding: 20px;
      animation: fadeUp .4s ease both;
      transition: border-color .15s, box-shadow .15s;
      position: relative;
      overflow: hidden;
    }

    .uc:hover {
      border-color: rgba(16, 185, 129, .3);
      box-shadow: var(--shadow-md);
    }

    .uc::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      height: 3px;
    }

    .uc-adm::before {
      background: linear-gradient(90deg, var(--green), #34d399);
    }

    .uc-cas::before {
      background: linear-gradient(90deg, var(--blue), var(--purple));
    }

    .uc-head {
      display: flex;
      align-items: center;
      gap: 12px;
      margin-bottom: 14px;
    }

    .uc-av {
      width: 46px;
      height: 46px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      font-family: 'Syne', sans-serif;
      font-weight: 800;
      font-size: 15px;
      color: #fff;
      flex-shrink: 0;
    }

    .uc-av-a {
      background: linear-gradient(135deg, var(--green), #34d399);
    }

    .uc-av-c {
      background: linear-gradient(135deg, var(--blue), var(--purple));
    }

    .uc-meta {
      flex: 1;
      min-width: 0;
    }

    .uc-fullname {
      font-family: 'Syne', sans-serif;
      font-size: 14.5px;
      font-weight: 700;
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
    }

    .uc-uname {
      font-size: 12px;
      color: var(--muted);
      margin-top: 1px;
    }

    .role-tag {
      display: inline-flex;
      align-items: center;
      gap: 4px;
      padding: 2px 9px;
      border-radius: 100px;
      font-size: 11px;
      font-weight: 700;
    }

    .rt-a {
      background: var(--green-l);
      color: var(--green-d);
    }

    .rt-c {
      background: var(--blue-l);
      color: #1d4ed8;
    }

    .uc-info {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 7px;
      margin-bottom: 14px;
    }

    .uc-field {
      background: var(--subtle);
      border-radius: var(--r-sm);
      padding: 7px 10px;
    }

    .uc-field-lbl {
      font-size: 10px;
      font-weight: 600;
      text-transform: uppercase;
      letter-spacing: .6px;
      color: var(--muted);
      margin-bottom: 2px;
    }

    .uc-field-val {
      font-size: 12.5px;
      font-weight: 600;
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
    }

    .uc-status-row {
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 9px 11px;
      background: var(--subtle);
      border-radius: var(--r-sm);
      margin-bottom: 12px;
    }

    .status-dot {
      width: 7px;
      height: 7px;
      border-radius: 50%;
    }

    .sd-on {
      background: var(--green);
      box-shadow: 0 0 0 3px rgba(16, 185, 129, .2);
    }

    .sd-off {
      background: #d1d5db;
    }

    .uc-btns {
      display: flex;
      gap: 6px;
    }

    /* list table */
    .panel {
      background: var(--card);
      border: 1px solid var(--border);
      border-radius: var(--r);
      box-shadow: var(--shadow);
      overflow: hidden;
      animation: fadeUp .4s .15s ease both;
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

    /* modal */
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
      max-width: 480px;
      box-shadow: var(--shadow-md);
      animation: modalIn .22s ease;
      max-height: 92vh;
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
      font-size: 15px;
      transition: all .15s;
    }

    .close-btn:hover {
      background: var(--red-l);
      color: var(--red);
    }

    .modal-body {
      padding: 22px;
    }

    .mf {
      margin-bottom: 15px;
    }

    .mf label {
      display: block;
      font-size: 11px;
      font-weight: 600;
      text-transform: uppercase;
      letter-spacing: .7px;
      color: var(--muted);
      margin-bottom: 6px;
    }

    .mf input,
    .mf select {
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
    }

    .mf input:focus,
    .mf select:focus {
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

    .pw-wrap {
      position: relative;
    }

    .pw-wrap input {
      padding-right: 42px;
    }

    .pw-eye {
      position: absolute;
      right: 12px;
      top: 50%;
      transform: translateY(-50%);
      background: none;
      border: none;
      color: var(--muted);
      cursor: pointer;
      font-size: 15px;
      transition: color .15s;
    }

    .role-cards {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 8px;
    }

    .role-card input {
      display: none;
    }

    .role-card-lbl {
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 5px;
      padding: 14px;
      border: 2px solid var(--border);
      border-radius: var(--r-sm);
      cursor: pointer;
      transition: all .2s;
      text-align: center;
    }

    .role-card-lbl i {
      font-size: 22px;
      color: var(--muted);
      transition: color .2s;
    }

    .role-card-lbl b {
      font-size: 13px;
      font-weight: 700;
      color: var(--muted);
    }

    .role-card-lbl small {
      font-size: 11px;
      color: var(--muted);
    }

    .role-card input:checked+.role-card-lbl {
      border-color: var(--green);
      background: var(--green-l);
    }

    .role-card input:checked+.role-card-lbl i,
    .role-card input:checked+.role-card-lbl b {
      color: var(--green-d);
    }

    /* confirms */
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

    .cbox {
      background: var(--card);
      border-radius: var(--r);
      max-width: 360px;
      width: 100%;
      box-shadow: var(--shadow-md);
      padding: 28px;
      text-align: center;
      animation: modalIn .2s ease;
    }

    .cbox-icon {
      width: 54px;
      height: 54px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 24px;
      margin: 0 auto 14px;
    }

    .ci-r {
      background: var(--red-l);
      color: var(--red);
    }

    .ci-a {
      background: var(--amber-l);
      color: var(--amber);
    }

    .cbox h3 {
      font-family: 'Syne', sans-serif;
      font-size: 17px;
      font-weight: 700;
      margin-bottom: 7px;
    }

    .cbox p {
      font-size: 13px;
      color: var(--muted);
      margin-bottom: 20px;
    }

    .cbox-btns {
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

      .stat-strip {
        grid-template-columns: repeat(2, 1fr) !important;
      }

      .filter-bar {
        flex-direction: column;
        align-items: stretch !important;
        gap: 12px !important;
      }

      .srch-wrap {
        width: 100% !important;
      }

      .page-head {
        flex-direction: column;
        align-items: flex-start;
        gap: 12px;
      }

      .users-grid {
        grid-template-columns: 1fr;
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
      <a class="nav-a active" href="users.php" data-tip="Users"><i class="bi bi-people-fill"></i><span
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
    </nav>
    <div class="sb-footer">
      <a href="logout.php" class="user-row">
        <div class="av av-a">SK</div>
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
          <h1>Users</h1>
          <p>Manage accounts and access control</p>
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
      <div class="admin-banner">
        <i class="bi bi-shield-lock-fill"></i>
        <p><strong>Admin Only</strong> â€” Only Administrators can create, edit or deactivate user accounts on this page.
        </p>
      </div>

      <div class="page-head">
        <div>
          <h2>User Management</h2>
          <p>Control who has access to SmartBiz</p>
        </div>
        <div style="display:flex;gap:8px;align-items:center;">
          <div class="vt">
            <button class="vt-btn on" onclick="setView('card',this)"><i class="bi bi-grid-3x2-gap-fill"></i></button>
            <button class="vt-btn" onclick="setView('list',this)"><i class="bi bi-list-ul"></i></button>
          </div>
          <button class="btn btn-primary" onclick="openModal()"><i class="bi bi-person-plus-fill"></i> Add User</button>
        </div>
      </div>

      <div class="stat-strip">
        <div class="ss ss-p" style="animation-delay:.04s">
          <div class="ss-icon si-p"><i class="bi bi-people-fill"></i></div>
          <div class="ss-val" id="cTotal">0</div>
          <div class="ss-lbl">Total Users</div>
        </div>
        <div class="ss ss-b" style="animation-delay:.08s">
          <div class="ss-icon si-b"><i class="bi bi-person-badge-fill"></i></div>
          <div class="ss-val" id="cCash">0</div>
          <div class="ss-lbl">Cashiers</div>
        </div>
        <div class="ss ss-g" style="animation-delay:.12s">
          <div class="ss-icon si-g"><i class="bi bi-person-check-fill"></i></div>
          <div class="ss-val" id="cActive">0</div>
          <div class="ss-lbl">Active</div>
        </div>
        <div class="ss ss-a" style="animation-delay:.16s">
          <div class="ss-icon si-a"><i class="bi bi-person-dash-fill"></i></div>
          <div class="ss-val" id="cInact">0</div>
          <div class="ss-lbl">Inactive</div>
        </div>
      </div>

      <div class="filter-bar">
        <div class="srch-wrap"><i class="bi bi-search"></i><input class="srch" type="text" placeholder="Search users..."
            oninput="filterUsers()" /></div>
        <select class="fsel" id="rfilt" onchange="filterUsers()">
          <option value="">All Roles</option>
          <option>Admin</option>
          <option>Cashier</option>
        </select>
        <select class="fsel" id="sfilt" onchange="filterUsers()">
          <option value="">All Statuses</option>
          <option>Active</option>
          <option>Inactive</option>
        </select>
      </div>

      <div class="users-grid" id="usersGrid"></div>
      <div class="panel" id="usersTable" style="display:none;">
        <div class="panel-head"><span class="panel-title">All Users</span><span id="tblCount"
            style="font-size:12px;color:var(--muted);"></span></div>
        <div style="overflow-x:auto;">
          <table>
            <thead id="tblHead"></thead>
            <tbody id="tblBody"></tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

  <!-- Add/Edit Modal -->
  <div class="overlay" id="userModal">
    <div class="modal">
      <div class="modal-head">
        <h3 id="mTitle">Add New User</h3><button class="close-btn" onclick="closeModal()"><i
            class="bi bi-x-lg"></i></button>
      </div>
      <div class="modal-body">
        <div class="mrow">
          <div class="mf"><label>First Name *</label><input type="text" id="mFirst" placeholder="Alice" /></div>
          <div class="mf"><label>Last Name *</label><input type="text" id="mLast" placeholder="Mukamana" /></div>
        </div>
        <div class="mf"><label>Username *</label><input type="text" id="mUname" placeholder="alice.mukamana" /></div>
        <div class="mrow">
          <div class="mf"><label>Email</label><input type="email" id="mEmail" placeholder="alice@smartbiz.rw" /></div>
          <div class="mf"><label>Phone</label><input type="tel" id="mPhone" placeholder="0788001001" /></div>
        </div>
        <div class="mf"><label>Password *</label>
          <div class="pw-wrap"><input type="password" id="mPw" placeholder="Min. 8 characters" /><button type="button"
              class="pw-eye" onclick="togglePw()"><i class="bi bi-eye" id="eyeI"></i></button></div>
        </div>
        <div class="mf"><label>Role *</label>
          <div class="role-cards">
            <label class="role-card"><input type="radio" name="mRole" value="Admin" /><span class="role-card-lbl"><i
                  class="bi bi-shield-lock-fill"></i><b>Admin</b><small>Full access</small></span></label>
            <label class="role-card"><input type="radio" name="mRole" value="Cashier" checked /><span
                class="role-card-lbl"><i class="bi bi-person-badge-fill"></i><b>Cashier</b><small>Sales &
                  stock</small></span></label>
          </div>
        </div>
        <div class="mf"><label>Status</label><select id="mStat">
            <option>Active</option>
            <option>Inactive</option>
          </select></div>
      </div>
      <div class="modal-foot">
        <button class="btn btn-ghost" onclick="closeModal()">Cancel</button>
        <button class="btn btn-primary" onclick="saveUser()"><i class="bi bi-check-lg"></i> <span id="mSaveTxt">Create
            User</span></button>
      </div>
    </div>
  </div>

  <!-- Delete confirm -->
  <div class="confirm-overlay" id="cdel">
    <div class="cbox">
      <div class="cbox-icon ci-r"><i class="bi bi-person-dash-fill"></i></div>
      <h3>Delete User?</h3>
      <p><strong id="dName"></strong> will be permanently removed. Sales history is kept.</p>
      <div class="cbox-btns">
        <button class="btn btn-ghost" onclick="document.getElementById('cdel').classList.remove('open')">Cancel</button>
        <button class="btn btn-del" onclick="doDelete()"><i class="bi bi-trash3"></i> Delete</button>
      </div>
    </div>
  </div>

  <!-- Reset confirm -->
  <div class="confirm-overlay" id="crst">
    <div class="cbox">
      <div class="cbox-icon ci-a"><i class="bi bi-key-fill"></i></div>
      <h3>Reset Password?</h3>
      <p>A temporary password will be assigned to <strong id="rName"></strong>. They must update it on next login.</p>
      <div class="cbox-btns">
        <button class="btn btn-ghost" onclick="document.getElementById('crst').classList.remove('open')">Cancel</button>
        <button class="btn btn-rst" onclick="doReset()"><i class="bi bi-key"></i> Reset</button>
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
    let users = [];
    let editId = null, deleteId = null, view = 'card';
    const ini = u => (u.first[0] + (u.last[0] || '')).toUpperCase();

    function updateStats(d) {
      document.getElementById('cTotal').textContent = d.length;
      document.getElementById('cCash').textContent = d.filter(u => u.role === 'Cashier').length;
      document.getElementById('cActive').textContent = d.filter(u => u.status === 'Active').length;
      document.getElementById('cInact').textContent = d.filter(u => u.status === 'Inactive').length;
    }

    function renderCards(d) {
      const g = document.getElementById('usersGrid');
      if (!d.length) { g.innerHTML = `<div style="grid-column:1/-1;text-align:center;padding:48px;color:var(--muted);"><i class="bi bi-people" style="font-size:34px;display:block;margin-bottom:10px;"></i>No users found.</div>`; return; }
      g.innerHTML = d.map((u, i) => `
      <div class="uc ${u.role === 'Admin' ? 'uc-adm' : 'uc-cas'}" style="animation-delay:${i * .07}s">
        <div class="uc-head">
          <div class="uc-av ${u.role === 'Admin' ? 'uc-av-a' : 'uc-av-c'}">${ini(u)}</div>
          <div class="uc-meta"><div class="uc-fullname">${u.first} ${u.last}</div><div class="uc-uname">@${u.uname}</div></div>
          <span class="role-tag ${u.role === 'Admin' ? 'rt-a' : 'rt-c'}"><i class="bi bi-${u.role === 'Admin' ? 'shield-lock-fill' : 'person-badge-fill'}"></i>${u.role}</span>
        </div>
        <div class="uc-info">
          <div class="uc-field"><div class="uc-field-lbl">Email</div><div class="uc-field-val">${u.email}</div></div>
          <div class="uc-field"><div class="uc-field-lbl">Phone</div><div class="uc-field-val">${u.phone}</div></div>
          <div class="uc-field"><div class="uc-field-lbl">Joined</div><div class="uc-field-val">${u.joined}</div></div>
          <div class="uc-field"><div class="uc-field-lbl">Sales</div><div class="uc-field-val">${u.sales} transactions</div></div>
        </div>
        <div class="uc-status-row">
          <div style="display:flex;align-items:center;gap:7px;"><div class="status-dot ${u.status === 'Active' ? 'sd-on' : 'sd-off'}"></div><span style="font-size:13px;font-weight:600;color:${u.status === 'Active' ? 'var(--green-d)' : 'var(--muted)'};">${u.status}</span></div>
          <button class="btn btn-sm ${u.status === 'Active' ? 'btn-del' : 'btn-primary'}" style="font-size:11px;" onclick="toggleStatus(${u.id})">${u.status === 'Active' ? 'Deactivate' : 'Activate'}</button>
        </div>
        <div class="uc-btns">
          <button class="btn btn-sm btn-edit" style="flex:1;justify-content:center;" onclick="openEdit(${u.id})"><i class="bi bi-pencil"></i> Edit</button>
          <button class="btn btn-sm btn-rst" onclick="openReset(${u.id})" title="Reset password"><i class="bi bi-key-fill"></i></button>
          ${u.role !== 'Admin' ? `<button class="btn btn-sm btn-del" onclick="openDel(${u.id})" title="Delete"><i class="bi bi-trash3"></i></button>` : ''}
        </div>
      </div>`).join('');
    }

    function renderTable(d) {
      document.getElementById('tblCount').textContent = `${d.length} user${d.length !== 1 ? 's' : ''}`;
      document.getElementById('tblHead').innerHTML = `<tr>${['User', 'Username', 'Role', 'Status', 'Joined', 'Sales', 'Actions'].map(h => `<th style="padding:10px 16px;font-size:11px;text-transform:uppercase;letter-spacing:.8px;color:var(--muted);font-weight:600;background:var(--subtle);border-bottom:1px solid var(--border);">${h}</th>`).join('')}</tr>`;
      document.getElementById('tblBody').innerHTML = d.map(u => `<tr>
      <td style="padding:12px 16px;"><div style="display:flex;align-items:center;gap:9px;"><div class="av ${u.role === 'Admin' ? 'av-a' : 'av-c'}" style="font-size:11px;">${ini(u)}</div><div><div style="font-weight:600;font-size:13.5px;">${u.first} ${u.last}</div><div style="font-size:11.5px;color:var(--muted);">${u.email}</div></div></div></td>
      <td style="padding:12px 16px;font-size:13px;color:var(--muted);">@${u.uname}</td>
      <td style="padding:12px 16px;"><span class="role-tag ${u.role === 'Admin' ? 'rt-a' : 'rt-c'}">${u.role}</span></td>
      <td style="padding:12px 16px;"><span style="display:inline-flex;align-items:center;gap:5px;font-size:13px;font-weight:600;color:${u.status === 'Active' ? 'var(--green-d)' : 'var(--muted)'};">
        <span style="width:7px;height:7px;border-radius:50%;background:${u.status === 'Active' ? 'var(--green)' : '#d1d5db'};display:inline-block;"></span>${u.status}</span></td>
      <td style="padding:12px 16px;font-size:12.5px;color:var(--muted);">${u.joined}</td>
      <td style="padding:12px 16px;font-size:13px;">${u.sales}</td>
      <td style="padding:12px 16px;"><div style="display:flex;gap:5px;">
        <button class="btn btn-sm btn-edit" onclick="openEdit(${u.id})"><i class="bi bi-pencil"></i></button>
        <button class="btn btn-sm btn-rst" onclick="openReset(${u.id})"><i class="bi bi-key-fill"></i></button>
        ${u.role !== 'Admin' ? `<button class="btn btn-sm btn-del" onclick="openDel(${u.id})"><i class="bi bi-trash3"></i></button>` : ''}
      </div></td>
    </tr>`).join('');
    }

    function filterUsers() {
      const q = document.querySelector('.srch').value.toLowerCase();
      const rf = document.getElementById('rfilt').value;
      const sf = document.getElementById('sfilt').value;
      const d = users.filter(u => `${u.first} ${u.last} ${u.uname} ${u.email}`.toLowerCase().includes(q) && (!rf || u.role === rf) && (!sf || u.status === sf));
      updateStats(d);
      if (view === 'card') renderCards(d); else renderTable(d);
    }

    function setView(v, btn) {
      view = v;
      document.querySelectorAll('.vt-btn').forEach(b => b.classList.remove('on'));
      btn.classList.add('on');
      document.getElementById('usersGrid').style.display = v === 'card' ? 'grid' : 'none';
      document.getElementById('usersTable').style.display = v === 'list' ? 'block' : 'none';
      filterUsers();
    }

    function loadUsers() {
      fetch('../backend/api.php/users')
        .then(res => res.json())
        .then(data => {
          if (data.success) {
            users = data.users.map(u => ({
              id: u.user_id,
              first: u.first,
              last: u.last,
              uname: u.username,
              email: u.email,
              phone: u.phone || '--',
              role: u.role.charAt(0).toUpperCase() + u.role.slice(1).toLowerCase(),
              status: u.status,
              joined: u.created_at.slice(0, 10),
              sales: u.sales
            }));
            filterUsers();
          } else {
            showNotification('Error', data.message, 'error');
          }
        })
        .catch(err => {
          console.error('Fetch error:', err);
          showNotification('Error', 'Failed to connect to server', 'error');
        });
    }

    function openModal() {
      editId = null;
      document.getElementById('mTitle').textContent = 'Add New User';
      document.getElementById('mSaveTxt').textContent = 'Create User';
      ['mFirst', 'mLast', 'mUname', 'mEmail', 'mPhone', 'mPw'].forEach(i => document.getElementById(i).value = '');
      document.querySelector('input[name="mRole"][value="Cashier"]').checked = true;
      document.getElementById('mStat').value = 'Active';
      document.getElementById('userModal').classList.add('open');
    }

    function openEdit(id) {
      editId = id;
      const u = users.find(x => x.id === id);
      document.getElementById('mTitle').textContent = 'Edit User';
      document.getElementById('mSaveTxt').textContent = 'Save Changes';
      document.getElementById('mFirst').value = u.first;
      document.getElementById('mLast').value = u.last;
      document.getElementById('mUname').value = u.uname;
      document.getElementById('mEmail').value = u.email;
      document.getElementById('mPhone').value = u.phone;
      document.getElementById('mPw').value = '';
      document.getElementById('mStat').value = u.status;
      document.querySelector(`input[name="mRole"][value="${u.role}"]`).checked = true;
      document.getElementById('userModal').classList.add('open');
    }

    function closeModal() { document.getElementById('userModal').classList.remove('open'); editId = null; }

    function saveUser() {
      const first = document.getElementById('mFirst').value.trim();
      const last = document.getElementById('mLast').value.trim();
      const uname = document.getElementById('mUname').value.trim();
      const pw = document.getElementById('mPw').value;
      const email = document.getElementById('mEmail').value;
      const role = document.querySelector('input[name="mRole"]:checked').value;
      
      if (!first || !last || !uname || (!editId && !pw)) { 
        showNotification('Error', 'Please fill required fields.', 'error');
        return; 
      }
      
      const formData = new FormData();
      if (editId) formData.append('user_id', editId);
      formData.append('first', first);
      formData.append('last', last);
      formData.append('username', uname);
      formData.append('email', email);
      formData.append('password', pw);
      formData.append('role', role.toUpperCase());

      fetch('../backend/api.php/users', {
        method: 'POST',
        body: formData
      })
      .then(res => res.json())
      .then(data => {
        if (data.success) {
          showNotification('Success', data.message, 'success');
          closeModal();
          loadUsers();
        } else {
          showNotification('Error', data.message, 'error');
        }
      })
      .catch(err => showNotification('Error', 'Connection failed', 'error'));
    }

    function toggleStatus(id) { const u = users.find(x => x.id === id); u.status = u.status === 'Active' ? 'Inactive' : 'Active'; filterUsers(); }

    function openDel(id) { deleteId = id; document.getElementById('dName').textContent = users.find(x => x.id === id).first + ' ' + users.find(x => x.id === id).last; document.getElementById('cdel').classList.add('open'); }
    function doDelete() { 
      fetch(`../backend/api.php/users?id=${deleteId}`, { method: 'DELETE' })
        .then(res => res.json())
        .then(data => {
          if (data.success) {
            showNotification('Success', 'User deleted', 'success');
            document.getElementById('cdel').classList.remove('open');
            loadUsers();
          } else {
            showNotification('Error', data.message, 'error');
          }
        });
    }

    function openReset(id) { document.getElementById('rName').textContent = users.find(x => x.id === id).first + ' ' + users.find(x => x.id === id).last; document.getElementById('crst').classList.add('open'); }
    function doReset() { document.getElementById('crst').classList.remove('open'); alert('âœ… Temporary password set: SmartBiz@2026\nUser must change on next login.'); }

    function togglePw() { const f = document.getElementById('mPw'), i = document.getElementById('eyeI'); f.type = f.type === 'password' ? 'text' : 'password'; i.className = f.type === 'password' ? 'bi bi-eye' : 'bi bi-eye-slash'; }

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
      loadUsers();
    });
  </script>
  <script src="../js/notifications.js"></script>
</body>

</html>
