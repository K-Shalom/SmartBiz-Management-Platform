<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>SmartBiz â€” Services</title>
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

    .ss-b::after {
      background: linear-gradient(90deg, var(--blue), transparent);
    }

    .ss-g::after {
      background: linear-gradient(90deg, var(--green), transparent);
    }

    .ss-p::after {
      background: linear-gradient(90deg, var(--purple), transparent);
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

    .si-b {
      background: var(--blue-l);
      color: var(--blue);
    }

    .si-g {
      background: var(--green-l);
      color: var(--green);
    }

    .si-p {
      background: var(--purple-l);
      color: var(--purple);
    }

    .si-a {
      background: var(--amber-l);
      color: var(--amber);
    }

    .ss-val {
      font-family: 'Syne', sans-serif;
      font-size: 26px;
      font-weight: 800;
      letter-spacing: -.5px;
      margin-bottom: 2px;
    }

    .ss-lbl {
      font-size: 12px;
      color: var(--muted);
    }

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

    /* service cards grid */
    .svc-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
      gap: 16px;
    }

    .svc-card {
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

    .svc-card:hover {
      border-color: rgba(16, 185, 129, .3);
      box-shadow: var(--shadow-md);
    }

    .svc-card::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      height: 3px;
      background: linear-gradient(90deg, var(--green), transparent);
    }

    .svc-icon-wrap {
      width: 48px;
      height: 48px;
      border-radius: 12px;
      background: var(--green-l);
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 22px;
      color: var(--green);
      margin-bottom: 12px;
    }

    .svc-name {
      font-family: 'Syne', sans-serif;
      font-size: 15px;
      font-weight: 700;
      margin-bottom: 4px;
    }

    .svc-desc {
      font-size: 12.5px;
      color: var(--muted);
      line-height: 1.6;
      margin-bottom: 14px;
      min-height: 40px;
    }

    .svc-price-row {
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 10px 12px;
      background: var(--subtle);
      border-radius: var(--r-sm);
      margin-bottom: 12px;
    }

    .svc-price {
      font-family: 'Syne', sans-serif;
      font-size: 17px;
      font-weight: 800;
      color: var(--green);
    }

    .svc-unit {
      font-size: 11.5px;
      color: var(--muted);
    }

    .svc-footer {
      display: flex;
      align-items: center;
      justify-content: space-between;
    }

    .svc-avail {
      display: flex;
      align-items: center;
      gap: 5px;
      font-size: 12.5px;
      font-weight: 600;
    }

    .dot-on {
      width: 7px;
      height: 7px;
      border-radius: 50%;
      background: var(--green);
      box-shadow: 0 0 0 3px rgba(16, 185, 129, .2);
    }

    .dot-off {
      width: 7px;
      height: 7px;
      border-radius: 50%;
      background: #d1d5db;
    }

    .svc-acts {
      display: flex;
      gap: 5px;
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
      max-width: 500px;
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
    .mf select,
    .mf textarea {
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

    .mf input:focus,
    .mf select:focus,
    .mf textarea:focus {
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

    .icon-picker {
      display: grid;
      grid-template-columns: repeat(8, 1fr);
      gap: 6px;
      margin-top: 6px;
    }

    .ip-opt input {
      display: none;
    }

    .ip-lbl {
      width: 36px;
      height: 36px;
      border: 1.5px solid var(--border);
      border-radius: 8px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 16px;
      cursor: pointer;
      transition: all .15s;
      color: var(--muted);
    }

    .ip-lbl:hover {
      border-color: var(--green);
      color: var(--green);
      background: var(--green-l);
    }

    .ip-opt input:checked+.ip-lbl {
      border-color: var(--green);
      background: var(--green-l);
      color: var(--green);
    }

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
      background: var(--red-l);
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 24px;
      color: var(--red);
      margin: 0 auto 14px;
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
        grid-template-columns: 1fr !important;
      }

      .filter-bar {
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
      <a class="nav-a active" href="services.php" data-tip="Services"><i
          class="bi bi-wrench-adjustable-circle-fill"></i><span class="lbl">Services</span></a>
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
          <h1>Services</h1>
          <p>Manage your service offerings</p>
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
          <h2>Services Management</h2>
          <p>Define and price your business services</p>
        </div>
        <button class="btn btn-primary" onclick="openModal()"><i class="bi bi-plus-lg"></i> Add Service</button>
      </div>

      <div class="stat-strip">
        <div class="ss ss-b" style="animation-delay:.04s">
          <div class="ss-icon si-b"><i class="bi bi-wrench-adjustable-circle-fill"></i></div>
          <div class="ss-val" id="sTotal">0</div>
          <div class="ss-lbl">Total Services</div>
        </div>
        <div class="ss ss-g" style="animation-delay:.08s">
          <div class="ss-icon si-g"><i class="bi bi-check-circle-fill"></i></div>
          <div class="ss-val" id="sActive">0</div>
          <div class="ss-lbl">Available</div>
        </div>
        <div class="ss ss-p" style="animation-delay:.12s">
          <div class="ss-icon si-p"><i class="bi bi-currency-exchange"></i></div>
          <div class="ss-val">RWF 0</div>
          <div class="ss-lbl">Revenue this Month</div>
        </div>
        <div class="ss ss-a" style="animation-delay:.16s">
          <div class="ss-icon si-a"><i class="bi bi-receipt-cutoff"></i></div>
          <div class="ss-val">0</div>
          <div class="ss-lbl">Services Rendered</div>
        </div>
      </div>

      <div class="filter-bar">
        <div class="srch-wrap"><i class="bi bi-search"></i><input class="srch" type="text"
            placeholder="Search services..." oninput="filterServices()" /></div>
        <select class="fsel" id="catFilt" onchange="filterServices()">
          <option value="">All Categories</option>
          <option>Repair</option>
          <option>Installation</option>
          <option>Consultation</option>
          <option>Delivery</option>
          <option>Training</option>
        </select>
        <select class="fsel" id="availFilt" onchange="filterServices()">
          <option value="">All Statuses</option>
          <option value="Available">Available</option>
          <option value="Unavailable">Unavailable</option>
        </select>
      </div>

      <div class="svc-grid" id="svcGrid"></div>
    </div>
  </div>

  <!-- Add/Edit Modal -->
  <div class="overlay" id="svcModal">
    <div class="modal">
      <div class="modal-head">
        <h3 id="mTitle">Add New Service</h3><button class="close-btn" onclick="closeModal()"><i
            class="bi bi-x-lg"></i></button>
      </div>
      <div class="modal-body">
        <div class="mf"><label>Service Name *</label><input type="text" id="mName" placeholder="e.g. Laptop Repair" />
        </div>
        <div class="mf"><label>Description</label><textarea id="mDesc" rows="2"
            placeholder="Brief description of this service..."></textarea></div>
        <div class="mrow">
          <div class="mf"><label>Price (RWF) *</label><input type="number" id="mPrice" placeholder="0" /></div>
          <div class="mf"><label>Billing Unit</label><select id="mUnit">
              <option>per service</option>
              <option>per hour</option>
              <option>per day</option>
              <option>per item</option>
            </select></div>
        </div>
        <div class="mrow">
          <div class="mf"><label>Category</label>
            <select id="mCat">
              <option>Repair</option>
              <option>Installation</option>
              <option>Consultation</option>
              <option>Delivery</option>
              <option>Training</option>
            </select>
          </div>
          <div class="mf"><label>Status</label>
            <select id="mAvail">
              <option value="Available">Available</option>
              <option value="Unavailable">Unavailable</option>
            </select>
          </div>
        </div>
        <div class="mf"><label>Icon</label>
          <div class="icon-picker" id="iconPicker">
            <?php
$icons = ['bi-wrench-adjustable', 'bi-tools', 'bi-laptop', 'bi-phone', 'bi-printer', 'bi-wifi', 'bi-truck', 'bi-people-fill', 'bi-shield-check', 'bi-camera', 'bi-headphones', 'bi-house-gear', 'bi-lightning-charge', 'bi-archive', 'bi-box-seam', 'bi-card-checklist'];
foreach ($icons as $i => $ic) {
  $checked = ($i === 0) ? 'checked' : '';
  echo "<label class=\"ip-opt\"><input type=\"radio\" name=\"mIcon\" value=\"$ic\" $checked /><span class=\"ip-lbl\"><i class=\"bi $ic\"></i></span></label>";
}
?>
          </div>
        </div>
      </div>
      <div class="modal-foot">
        <button class="btn btn-ghost" onclick="closeModal()">Cancel</button>
        <button class="btn btn-primary" onclick="saveService()"><i class="bi bi-check-lg"></i> <span id="mSaveTxt">Add
            Service</span></button>
      </div>
    </div>
  </div>

  <!-- Delete confirm -->
  <div class="confirm-overlay" id="cdel">
    <div class="cbox">
      <div class="cbox-icon"><i class="bi bi-trash3-fill"></i></div>
      <h3>Delete Service?</h3>
      <p><strong id="dName"></strong> will be permanently removed from your service list.</p>
      <div class="cbox-btns">
        <button class="btn btn-ghost" onclick="document.getElementById('cdel').classList.remove('open')">Cancel</button>
        <button class="btn btn-del" onclick="doDelete()"><i class="bi bi-trash3"></i> Delete</button>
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
    let services = [];
    let editId = null, deleteId = null;
    function loadServices() {
      fetch('../backend/api.php/services')
        .then(res => res.json())
        .then(data => {
          if (data.success) {
            services = data.services.map(s => ({
              id: s.service_id,
              name: s.service_name,
              desc: s.description || '',
              price: parseFloat(s.service_price),
              unit: s.unit || 'per service',
              cat: s.category || 'General',
              avail: parseInt(s.is_available) === 1,
              icon: s.icon || 'bi-wrench'
            }));
            filterServices();
          }
        });
    }

    const fmtRWF = n => 'RWF ' + Number(n).toLocaleString();

    function updateStats(d) {
      document.getElementById('sTotal').textContent = d.length;
      document.getElementById('sActive').textContent = d.filter(s => s.avail).length;
    }

    function renderServices(d) {
      const grid = document.getElementById('svcGrid');
      if (!d.length) { grid.innerHTML = `<div style="grid-column:1/-1;text-align:center;padding:48px;color:var(--muted);"><i class="bi bi-wrench" style="font-size:34px;display:block;margin-bottom:10px;"></i>No services found.</div>`; return; }
      grid.innerHTML = d.map((s, i) => `
      <div class="svc-card" style="animation-delay:${i * .07}s">
        <div class="svc-icon-wrap"><i class="bi ${s.icon}"></i></div>
        <div class="svc-name">${s.name}</div>
        <div class="svc-desc">${s.desc}</div>
        <div class="svc-price-row">
          <div><div class="svc-price">${fmtRWF(s.price)}</div></div>
          <div class="svc-unit">${s.unit}</div>
        </div>
        <div class="svc-footer">
          <div class="svc-avail">
            <div class="${s.avail ? 'dot-on' : 'dot-off'}"></div>
            <span style="color:${s.avail ? 'var(--green-d)' : 'var(--muted)'};">${s.avail ? 'Available' : 'Unavailable'}</span>
          </div>
          <div class="svc-acts">
            <button class="btn btn-sm btn-edit" onclick="openEdit(${s.id})"><i class="bi bi-pencil"></i> Edit</button>
            <button class="btn btn-sm btn-del" onclick="openDel(${s.id})"><i class="bi bi-trash3"></i></button>
          </div>
        </div>
      </div>`).join('');
      updateStats(d);
    }

    function filterServices() {
      const q = document.querySelector('.srch').value.toLowerCase();
      const cf = document.getElementById('catFilt').value;
      const af = document.getElementById('availFilt').value;
      renderServices(services.filter(s =>
        (s.name.toLowerCase().includes(q) || s.desc.toLowerCase().includes(q)) &&
        (!cf || s.cat === cf) &&
        (!af || (af === 'Available' ? s.avail : !s.avail))
      ));
    }

    function openModal() { editId = null; document.getElementById('mTitle').textContent = 'Add New Service'; document.getElementById('mSaveTxt').textContent = 'Add Service';['mName', 'mDesc', 'mPrice'].forEach(i => document.getElementById(i).value = ''); document.getElementById('mUnit').value = 'per service'; document.getElementById('mCat').value = 'Repair'; document.getElementById('mAvail').value = 'Available'; document.querySelector('input[name="mIcon"]').checked = true; document.getElementById('svcModal').classList.add('open'); }

    function openEdit(id) {
      editId = id; const s = services.find(x => x.id === id);
      document.getElementById('mTitle').textContent = 'Edit Service'; document.getElementById('mSaveTxt').textContent = 'Save Changes';
      document.getElementById('mName').value = s.name; document.getElementById('mDesc').value = s.desc; document.getElementById('mPrice').value = s.price;
      document.getElementById('mUnit').value = s.unit; document.getElementById('mCat').value = s.cat; document.getElementById('mAvail').value = s.avail ? 'Available' : 'Unavailable';
      const iconInput = document.querySelector(`input[name="mIcon"][value="${s.icon}"]`); if (iconInput) iconInput.checked = true;
      document.getElementById('svcModal').classList.add('open');
    }

    function closeModal() { document.getElementById('svcModal').classList.remove('open'); editId = null; }

    function saveService() {
      const name = document.getElementById('mName').value.trim();
      const price = parseFloat(document.getElementById('mPrice').value) || 0;
      if (!name || !price) { showNotification('Warning', 'Service name and price are required', 'warning'); return; }
      
      const formData = new FormData();
      if (editId) formData.append('service_id', editId);
      formData.append('service_name', name);
      formData.append('description', document.getElementById('mDesc').value);
      formData.append('service_price', price);
      formData.append('unit', document.getElementById('mUnit').value);
      formData.append('category', document.getElementById('mCat').value);
      formData.append('is_available', document.getElementById('mAvail').value === 'Available');
      formData.append('icon', document.querySelector('input[name="mIcon"]:checked')?.value || 'bi-wrench-adjustable');

      fetch('../backend/api.php/services', {
        method: 'POST',
        body: formData
      })
      .then(res => res.json())
      .then(data => {
        if (data.success) {
          showNotification('Success', data.message, 'success');
          closeModal();
          loadServices();
        } else {
          showNotification('Error', data.message, 'error');
        }
      });
    }

    function openDel(id) { deleteId = id; document.getElementById('dName').textContent = services.find(x => x.id === id).name; document.getElementById('cdel').classList.add('open'); }
    function doDelete() { 
      fetch(`../backend/api.php/services?id=${deleteId}`, { method: 'DELETE' })
        .then(res => res.json())
        .then(data => {
          if (data.success) {
            showNotification('Success', 'Service deleted', 'success');
            document.getElementById('cdel').classList.remove('open');
            loadServices();
          } else {
            showNotification('Error', data.message, 'error');
          }
        });
    }

    function toggleMobileMenu() {
      const sb = document.getElementById('sidebar');
      const backdrop = document.getElementById('sbBackdrop');
      sb.classList.toggle('mob-open');
      backdrop.classList.toggle('show');
    }

    /* â”€â”€ Theme â”€â”€ */
    function toggleTheme() {
      const isDark = document.documentElement.getAttribute('data-theme') === 'dark';
      const newTheme = isDark ? 'light' : 'dark';
      document.documentElement.setAttribute('data-theme', newTheme);
      localStorage.setItem('theme_pref', newTheme);
      const icon = document.getElementById('themeIcon');
      if (icon) icon.className = isDark ? 'bi bi-moon-stars' : 'bi bi-sun-fill';
    }

    ['svcModal', 'cdel'].forEach(id => document.getElementById(id).addEventListener('click', e => { if (e.target === e.currentTarget) document.getElementById(id).classList.remove('open'); }));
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
      loadServices();
    });
  </script>
  <script src="../js/notifications.js"></script>
</body>

</html>
