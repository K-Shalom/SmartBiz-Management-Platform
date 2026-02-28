<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>SmartBiz — Reports</title>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.3/font/bootstrap-icons.min.css"
    rel="stylesheet" />
  <link
    href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=Plus+Jakarta+Sans:wght@300;400;500;600&display=swap"
    rel="stylesheet" />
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

    .btn-dl {
      background: var(--blue-l);
      color: var(--blue);
      border: 1px solid #bfdbfe;
    }

    .btn-dl:hover {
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

    /* ── GENERATE SECTION ── */
    .gen-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 14px;
      margin-bottom: 28px;
    }

    .report-type-card {
      background: var(--card);
      border: 2px solid var(--border);
      border-radius: var(--r);
      padding: 22px 18px;
      cursor: pointer;
      transition: all .2s;
      position: relative;
      overflow: hidden;
      animation: fadeUp .4s ease both;
      text-align: center;
    }

    .report-type-card:hover {
      border-color: var(--green);
      transform: translateY(-2px);
      box-shadow: var(--shadow-md);
    }

    .report-type-card.selected {
      border-color: var(--green);
      background: rgba(16, 185, 129, .04);
    }

    .report-type-card::after {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      height: 3px;
      background: var(--border);
    }

    .report-type-card.selected::after {
      background: linear-gradient(90deg, var(--green), #34d399);
    }

    .rtc-icon {
      width: 48px;
      height: 48px;
      border-radius: 12px;
      background: var(--subtle);
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 22px;
      color: var(--muted);
      margin: 0 auto 12px;
      transition: all .2s;
    }

    .report-type-card.selected .rtc-icon {
      background: var(--green-l);
      color: var(--green);
    }

    .rtc-name {
      font-family: 'Syne', sans-serif;
      font-size: 14px;
      font-weight: 700;
      margin-bottom: 4px;
    }

    .rtc-desc {
      font-size: 12px;
      color: var(--muted);
      line-height: 1.5;
    }

    .rtc-check {
      position: absolute;
      top: 12px;
      right: 12px;
      width: 20px;
      height: 20px;
      border-radius: 50%;
      background: var(--green);
      display: none;
      align-items: center;
      justify-content: center;
      color: #fff;
      font-size: 11px;
    }

    .report-type-card.selected .rtc-check {
      display: flex;
    }

    /* generate form */
    .gen-form {
      background: var(--card);
      border: 1px solid var(--border);
      border-radius: var(--r);
      padding: 22px;
      box-shadow: var(--shadow);
      margin-bottom: 28px;
      animation: fadeUp .4s .15s ease both;
    }

    .gen-form-row {
      display: grid;
      grid-template-columns: 1fr 1fr 1fr auto;
      gap: 12px;
      align-items: flex-end;
    }

    .gf-field label {
      display: block;
      font-size: 11px;
      font-weight: 600;
      text-transform: uppercase;
      letter-spacing: .7px;
      color: var(--muted);
      margin-bottom: 6px;
    }

    .gf-field select,
    .gf-field input {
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

    .gf-field select:focus,
    .gf-field input:focus {
      border-color: var(--green);
      box-shadow: 0 0 0 3px rgba(16, 185, 129, .1);
    }

    .btn-generate {
      background: var(--sb-bg);
      color: #fff;
      border: none;
      border-radius: var(--r-sm);
      padding: 10px 20px;
      font-family: 'Syne', sans-serif;
      font-size: 14px;
      font-weight: 700;
      cursor: pointer;
      display: flex;
      align-items: center;
      gap: 7px;
      transition: background .15s, transform .15s;
      white-space: nowrap;
    }

    .btn-generate:hover {
      background: #1f2937;
      transform: translateY(-1px);
      box-shadow: 0 4px 14px rgba(17, 24, 39, .2);
    }

    /* generating animation */
    .gen-progress {
      display: none;
      align-items: center;
      gap: 12px;
      background: var(--green-l);
      border: 1px solid rgba(16, 185, 129, .3);
      border-radius: var(--r-sm);
      padding: 12px 16px;
      margin-top: 12px;
      animation: fadeUp .3s ease;
    }

    .gen-progress.show {
      display: flex;
    }

    .gen-spinner {
      width: 16px;
      height: 16px;
      border: 2px solid rgba(16, 185, 129, .3);
      border-top-color: var(--green);
      border-radius: 50%;
      animation: spin .7s linear infinite;
      flex-shrink: 0;
    }

    @keyframes spin {
      to {
        transform: rotate(360deg);
      }
    }

    /* ── REPORTS LIST ── */
    .section-head {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 14px;
      flex-wrap: wrap;
      gap: 10px;
    }

    .section-title {
      font-family: 'Syne', sans-serif;
      font-size: 17px;
      font-weight: 700;
    }

    .reports-list {
      display: flex;
      flex-direction: column;
      gap: 10px;
      margin-bottom: 24px;
    }

    .report-row {
      background: var(--card);
      border: 1px solid var(--border);
      border-radius: var(--r);
      padding: 16px 20px;
      display: flex;
      align-items: center;
      gap: 14px;
      box-shadow: var(--shadow);
      transition: border-color .15s, box-shadow .15s;
      animation: fadeUp .4s ease both;
    }

    .report-row:hover {
      border-color: rgba(16, 185, 129, .3);
      box-shadow: var(--shadow-md);
    }

    .report-file-icon {
      width: 42px;
      height: 42px;
      border-radius: 10px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 20px;
      flex-shrink: 0;
    }

    .rfi-pdf {
      background: #fee2e2;
      color: #dc2626;
    }

    .rfi-xls {
      background: #d1fae5;
      color: var(--green);
    }

    .report-info {
      flex: 1;
      min-width: 0;
    }

    .report-name {
      font-size: 14px;
      font-weight: 700;
      color: var(--text);
      margin-bottom: 4px;
      white-space: normal;
      word-break: break-word;
    }

    .report-meta {
      font-size: 12px;
      color: var(--muted);
      display: flex;
      gap: 8px 14px;
      flex-wrap: wrap;
      align-items: center;
    }

    .report-meta span {
      display: flex;
      align-items: center;
      gap: 4px;
      white-space: nowrap;
    }

    .report-actions {
      display: flex;
      gap: 6px;
      flex-shrink: 0;
      align-items: center;
    }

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

    .b-b {
      background: var(--blue-l);
      color: #1d4ed8;
    }

    .b-p {
      background: var(--purple-l);
      color: #6d28d9;
    }

    /* preview modal */
    .overlay {
      position: fixed;
      inset: 0;
      background: rgba(0, 0, 0, .5);
      z-index: 500;
      display: none;
      align-items: center;
      justify-content: center;
      padding: 20px;
      backdrop-filter: blur(3px);
    }

    .overlay.open {
      display: flex;
    }

    .modal {
      background: var(--card);
      border-radius: var(--r);
      width: 100%;
      max-width: 640px;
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
      padding: 16px 22px;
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

    /* report preview styles */
    .preview-body {
      padding: 24px;
    }

    .prev-header {
      display: flex;
      justify-content: space-between;
      align-items: flex-start;
      margin-bottom: 20px;
      padding-bottom: 16px;
      border-bottom: 2px solid var(--sb-bg);
    }

    .prev-logo {
      font-family: 'Syne', sans-serif;
      font-size: 22px;
      font-weight: 800;
    }

    .prev-logo span {
      color: var(--green);
    }

    .prev-title-block {
      text-align: right;
    }

    .prev-title {
      font-family: 'Syne', sans-serif;
      font-size: 16px;
      font-weight: 700;
      color: var(--sb-bg);
    }

    .prev-period {
      font-size: 12px;
      color: var(--muted);
    }

    .prev-kpis {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 10px;
      margin-bottom: 18px;
    }

    .prev-kpi {
      background: var(--subtle);
      border-radius: var(--r-sm);
      padding: 12px;
      text-align: center;
    }

    .prev-kpi-val {
      font-family: 'Syne', sans-serif;
      font-size: 18px;
      font-weight: 700;
    }

    .prev-kpi-lbl {
      font-size: 11px;
      color: var(--muted);
      margin-top: 2px;
    }

    .prev-table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 14px;
    }

    .prev-table th {
      padding: 8px 12px;
      font-size: 11px;
      text-transform: uppercase;
      letter-spacing: .7px;
      color: var(--muted);
      background: var(--subtle);
      border-bottom: 1px solid var(--border);
      text-align: left;
    }

    .prev-table td {
      padding: 9px 12px;
      font-size: 13px;
      border-bottom: 1px solid var(--border);
    }

    .prev-table tr:last-child td {
      border-bottom: none;
    }

    .modal-foot {
      display: flex;
      justify-content: flex-end;
      gap: 8px;
      padding: 14px 22px;
      border-top: 1px solid var(--border);
      background: var(--subtle);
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
      .gen-grid {
        grid-template-columns: 1fr 1fr;
      }

      .gen-form-row {
        grid-template-columns: 1fr 1fr;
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

      .gen-grid {
        grid-template-columns: 1fr !important;
      }

      .gen-form-row {
        grid-template-columns: 1fr !important;
        gap: 12px;
      }

      .page-head {
        flex-direction: column;
        align-items: flex-start;
        gap: 12px;
      }

      /* ── Report rows: stack icon+info on top, actions below ── */
      .report-row {
        flex-wrap: wrap;
        padding: 14px 16px;
        gap: 10px;
        align-items: flex-start;
      }

      .report-file-icon {
        width: 38px;
        height: 38px;
        font-size: 18px;
        flex-shrink: 0;
        margin-top: 2px;
      }

      .report-info {
        flex: 1;
        min-width: 0;
      }

      .report-name {
        font-size: 13.5px;
      }

      .report-meta {
        font-size: 11.5px;
        gap: 6px 10px;
        margin-top: 4px;
      }

      /* Actions move to full-width row below info */
      .report-actions {
        width: 100%;
        justify-content: flex-end;
        border-top: 1px solid var(--border);
        padding-top: 10px;
        margin-top: 2px;
      }

      /* Preview btn shows full text on mobile */
      .report-actions .btn-ghost {
        flex: 1;
        justify-content: center;
      }

      /* Content area padding */
      .content {
        padding: 16px;
      }

      /* Section head wraps on small screens */
      .section-head {
        flex-direction: column;
        align-items: flex-start;
        gap: 8px;
      }

      .section-head>div {
        width: 100%;
      }

      .section-head select {
        width: 100%;
      }

      /* Modal fully responsive */
      .overlay {
        padding: 12px;
      }

      .modal {
        max-height: 95vh;
        overflow-y: auto;
      }

      .preview-body {
        padding: 16px;
      }

      .prev-header {
        flex-direction: column;
        gap: 10px;
      }

      .prev-title-block {
        text-align: left;
      }

      .prev-kpis {
        grid-template-columns: 1fr;
        gap: 8px;
      }

      .prev-table {
        font-size: 11px;
        display: block;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
      }

      .modal-foot {
        flex-wrap: wrap;
        gap: 8px;
      }

      .modal-foot .btn {
        flex: 1;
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
      <a class="nav-a" href="profit-loss.php" data-tip="Profit & Loss"><i class="bi bi-graph-up-arrow"></i><span
          class="lbl">Profit & Loss</span></a>
      <div class="nav-lbl">Reports</div>
      <a class="nav-a active" href="reports.php" data-tip="Reports"><i
          class="bi bi-file-earmark-bar-graph-fill"></i><span class="lbl">Reports</span></a>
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
          <h1>Reports</h1>
          <p>Generate and download business reports</p>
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
          <h2>Report Generator</h2>
          <p>Create daily, weekly, monthly or custom reports</p>
        </div>
      </div>

      <!-- Report type selector -->
      <div class="gen-grid">
        <div class="report-type-card selected" onclick="selectType(this,'Sales')" style="animation-delay:.04s">
          <div class="rtc-check"><i class="bi bi-check-lg"></i></div>
          <div class="rtc-icon"><i class="bi bi-cart-fill"></i></div>
          <div class="rtc-name">Sales Report</div>
          <div class="rtc-desc">All transactions, invoices, revenue by period and payment method</div>
        </div>
        <div class="report-type-card" onclick="selectType(this,'Expense')" style="animation-delay:.08s">
          <div class="rtc-check"><i class="bi bi-check-lg"></i></div>
          <div class="rtc-icon"><i class="bi bi-wallet2"></i></div>
          <div class="rtc-name">Expense Report</div>
          <div class="rtc-desc">All recorded expenses grouped by category and date range</div>
        </div>
        <div class="report-type-card" onclick="selectType(this,'Profit & Loss')" style="animation-delay:.12s">
          <div class="rtc-check"><i class="bi bi-check-lg"></i></div>
          <div class="rtc-icon"><i class="bi bi-graph-up-arrow"></i></div>
          <div class="rtc-name">Profit & Loss</div>
          <div class="rtc-desc">Full income statement with revenue, costs and net profit margin</div>
        </div>
      </div>

      <!-- Generate form -->
      <div class="gen-form">
        <div style="margin-bottom:16px;">
          <div style="font-family:'Syne',sans-serif;font-size:15px;font-weight:700;margin-bottom:3px;">Configure Your
            Report</div>
          <div style="font-size:13px;color:var(--muted);">Select period and format, then click Generate</div>
        </div>
        <div class="gen-form-row">
          <div class="gf-field">
            <label>Period</label>
            <select id="repPeriod">
              <option>Daily</option>
              <option>Weekly</option>
              <option selected>Monthly</option>
              <option>Quarterly</option>
              <option>Yearly</option>
              <option>Custom Range</option>
            </select>
          </div>
          <div class="gf-field">
            <label>Month / Year</label>
            <input type="month" id="repMonth" value="2026-02" />
          </div>
          <div class="gf-field">
            <label>Format</label>
            <select id="repFormat">
              <option>PDF</option>
              <option>Excel (.xlsx)</option>
              <option>CSV</option>
            </select>
          </div>
          <button class="btn-generate" onclick="generateReport()">
            <i class="bi bi-file-earmark-arrow-down-fill"></i> Generate
          </button>
        </div>
        <div class="gen-progress" id="genProgress">
          <div class="gen-spinner"></div>
          <span style="font-size:13.5px;font-weight:600;color:var(--green-d);">Generating your report, please
            wait...</span>
        </div>
      </div>

      <!-- Past reports -->
      <div class="section-head">
        <span class="section-title">Generated Reports</span>
        <div style="display:flex;gap:8px;">
          <select
            style="background:var(--card);border:1.5px solid var(--border);border-radius:var(--r-sm);padding:7px 12px;font-family:'Plus Jakarta Sans',sans-serif;font-size:13px;color:var(--text);outline:none;">
            <option>All Types</option>
            <option>Sales</option>
            <option>Expense</option>
            <option>Profit & Loss</option>
          </select>
        </div>
      </div>

      <div class="reports-list" id="reportsList"></div>

    </div>
  </div>

  <!-- Preview modal -->
  <div class="overlay" id="previewModal">
    <div class="modal">
      <div class="modal-head">
        <h3 id="prevTitle">Report Preview</h3>
        <button class="close-btn" onclick="closePreview()"><i class="bi bi-x-lg"></i></button>
      </div>
      <div class="preview-body" id="prevBody"></div>
      <div class="modal-foot">
        <button class="btn btn-ghost" onclick="closePreview()">Close</button>
        <button class="btn btn-dl"><i class="bi bi-printer"></i> Print</button>
        <button class="btn btn-primary"><i class="bi bi-download"></i> Download PDF</button>
      </div>
    </div>
  </div>

  <script src="../js/notifications.js"></script>
  <script>
    // API endpoint for fetching reports data
    const API_BASE = '../backend/api.php';
    
    // Current data state
    let reportsData = {
      reports: [],
      filters: {
        type: 'all',
        period: 'all',
        format: 'all'
      }
    };
    
    let selectedType = 'Sales';
    
    // Fetch reports from database
    async function fetchReports(filterType = 'all', filterPeriod = 'all', filterFormat = 'all') {
      try {
        const params = new URLSearchParams({
          filter_type: filterType,
          filter_period: filterPeriod,
          filter_format: filterFormat
        });
        
        const response = await fetch(`${API_BASE}/reports_list?${params}`);
        const result = await response.json();
        
        if (result.success) {
          reportsData = result;
          renderReports(result.reports);
        } else {
          console.error('Failed to fetch reports:', result.message);
          // Fallback to static data if API fails
          useStaticReports();
        }
      } catch (error) {
        console.error('Error fetching reports:', error);
        // Fallback to static data if API fails
        useStaticReports();
      }
    }
    
    // Show empty state when no reports available
    function useStaticReports() {
      reportsData.reports = [];
      renderReports([]);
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
    
    // Report type selection
    function selectType(card, type) {
      document.querySelectorAll('.report-type-card').forEach(c => c.classList.remove('selected'));
      card.classList.add('selected');
      selectedType = type;
    }
    
    // Format RWF currency
    function fmtRWF(n) { return 'RWF ' + Number(n).toLocaleString(); }
    
    // Render reports list
    function renderReports(data) {
      const list = document.getElementById('reportsList');
      if (!data || data.length === 0) {
        list.innerHTML = '<div style="text-align:center;padding:40px;color:var(--muted);">No reports found. Generate your first report above.</div>';
        return;
      }
      
      list.innerHTML = data.map((r, i) => {
        const isPDF = r.file_type === 'PDF';
        return `<div class="report-row" style="animation-delay:${i * .05}s">
        <div class="report-file-icon ${r.icon_class || (isPDF ? 'rfi-pdf' : 'rfi-xls')}">
          <i class="bi bi-file-earmark-${isPDF ? 'pdf' : 'spreadsheet'}-fill"></i>
        </div>
        <div class="report-info">
          <div class="report-name">${r.report_type.charAt(0).toUpperCase() + r.report_type.slice(1).replace('_', ' ')} Report — ${r.formatted_date}</div>
          <div class="report-meta">
            <span><i class="bi bi-tag"></i> <span class="badge ${r.badge_class || 'b-g'}">${r.category_name}</span></span>
            <span><i class="bi bi-calendar3"></i> ${r.formatted_date}</span>
            <span><i class="bi bi-person"></i> ${r.author}</span>
            <span><i class="bi bi-file-earmark"></i> ${r.file_type} · ${r.formatted_size}</span>
          </div>
        </div>
        <div class="report-actions">
          <button class="btn btn-sm btn-ghost" onclick="previewReport(${r.report_id})"><i class="bi bi-eye"></i> Preview</button>
          <button class="btn btn-sm btn-dl" onclick="downloadReport(${r.report_id}, '${r.file_path}')"><i class="bi bi-download"></i></button>
          <button class="btn btn-sm btn-del" onclick="deleteReport(${r.report_id})"><i class="bi bi-trash3"></i></button>
        </div>
      </div>`;
      }).join('');
    }
    
    // Generate new report
    async function generateReport() {
      const prog = document.getElementById('genProgress');
      prog.classList.add('show');
      
      try {
        const period = document.getElementById('repPeriod').value.toLowerCase();
        const month = document.getElementById('repMonth').value || '2026-02';
        const format = document.getElementById('repFormat').value.toLowerCase();
        
        const reportTypeMap = {
          'Sales': 'sales',
          'Expense': 'expenses',
          'Profit & Loss': 'profit_loss'
        };
        
        const formData = new FormData();
        formData.append('report_type', reportTypeMap[selectedType]);
        formData.append('period', period);
        formData.append('format', format);
        
        const response = await fetch(`${API_BASE}/reports_list`, {
          method: 'POST',
          body: formData
        });
        
        const result = await response.json();
        
        setTimeout(() => {
          prog.classList.remove('show');
          
          if (result.success) {
            // Refresh reports list
            fetchReports(reportsData.filters.type, reportsData.filters.period, reportsData.filters.format);
            alert('Report generated successfully!');
          } else {
            alert('Failed to generate report: ' + result.message);
          }
        }, 1000);
        
      } catch (error) {
        console.error('Error generating report:', error);
        setTimeout(() => {
          prog.classList.remove('show');
          alert('Error generating report. Please try again.');
        }, 1000);
      }
    }
    
    // Preview report
    function previewReport(id) {
      const report = reportsData.reports.find(r => r.report_id === id);
      if (!report) return;
      
      document.getElementById('prevTitle').textContent = `${report.category_name} Report — ${report.formatted_date}`;
      document.getElementById('prevBody').innerHTML = `
      <div class="prev-header">
        <div>
          <div class="prev-logo">Smart<span>Biz</span></div>
          <div style="font-size:12px;color:var(--muted);margin-top:3px;">Karongi, Western Province, Rwanda</div>
        </div>
        <div class="prev-title-block">
          <div class="prev-title">${report.category_name.toUpperCase()} REPORT</div>
          <div class="prev-period">Generated: ${report.formatted_date}</div>
          <div style="margin-top:6px;">Generated by: <strong>${report.author}</strong></div>
        </div>
      </div>
      <div class="prev-kpis">
        <div class="prev-kpi">
          <div class="prev-kpi-val" style="color:var(--green);">RWF 1,240,500</div>
          <div class="prev-kpi-lbl">Total Revenue</div>
        </div>
        <div class="prev-kpi">
          <div class="prev-kpi-val" style="color:var(--red);">RWF 380,000</div>
          <div class="prev-kpi-lbl">Total Expenses</div>
        </div>
        <div class="prev-kpi">
          <div class="prev-kpi-val" style="color:var(--blue);">RWF 860,500</div>
          <div class="prev-kpi-lbl">Net Profit</div>
        </div>
      </div>
      <table class="prev-table">
        <thead><tr><th>Item</th><th>Category</th><th>Amount</th><th>Date</th></tr></thead>
        <tbody>
          <tr><td>Invoice #INV-0041</td><td>Product Sale</td><td style="color:var(--green);font-weight:700;">RWF 45,000</td><td>2026-02-23</td></tr>
          <tr><td>Invoice #INV-0040</td><td>Product Sale</td><td style="color:var(--green);font-weight:700;">RWF 115,000</td><td>2026-02-23</td></tr>
          <tr><td>Invoice #INV-0039</td><td>Product Sale</td><td style="color:var(--amber);font-weight:700;">RWF 67,500</td><td>2026-02-22</td></tr>
          <tr><td>Invoice #INV-0038</td><td>Service</td><td style="color:var(--green);font-weight:700;">RWF 30,000</td><td>2026-02-22</td></tr>
          <tr><td colspan="2" style="font-weight:700;text-align:right;">Total</td><td style="color:var(--blue);font-family:'Syne',sans-serif;font-weight:700;">RWF 1,240,500</td><td></td></tr>
        </tbody>
      </table>
      <div style="margin-top:16px;padding:12px 14px;background:var(--subtle);border-radius:var(--r-sm);font-size:12px;color:var(--muted);">
        <i class="bi bi-info-circle"></i> This is a preview. Download the full report for complete data.
      </div>`;
      document.getElementById('previewModal').classList.add('open');
    }
    
    // Download report
    function downloadReport(id, filePath) {
      // Create a temporary link to download the file
      const link = document.createElement('a');
      link.href = `../backend/${filePath}`;
      link.download = filePath.split('/').pop();
      document.body.appendChild(link);
      link.click();
      document.body.removeChild(link);
    }
    
    // Delete report
    async function deleteReport(id) {
      if (!confirm('Delete this report? This action cannot be undone.')) return;
      
      try {
        const response = await fetch(`${API_BASE}/reports_list`, {
          method: 'DELETE',
          headers: {
            'Content-Type': 'application/json'
          },
          body: JSON.stringify({ report_id: id })
        });
        
        const result = await response.json();
        
        if (result.success) {
          // Refresh reports list
          fetchReports(reportsData.filters.type, reportsData.filters.period, reportsData.filters.format);
        } else {
          alert('Failed to delete report: ' + result.message);
        }
      } catch (error) {
        console.error('Error deleting report:', error);
        alert('Error deleting report. Please try again.');
      }
    }
    
    // Close preview modal
    function closePreview() { 
      document.getElementById('previewModal').classList.remove('open'); 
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
      
      // Fetch reports from database
      fetchReports();
    });
  </script>
</body>

</html>