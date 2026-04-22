<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>DentaFlow — Agenda</title>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:opsz,wght@9..40,300;9..40,400;9..40,500;9..40,600;9..40,700&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">
  <style>
    *,
    *::before,
    *::after {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    :root {
      --bg: #13151a;
      --surface: #1c1f27;
      --card: #23262f;
      --card2: #2a2e39;
      --border: #2f3342;
      --border2: #3a3f52;
      --accent: #3b82f6;
      --accent2: #60a5fa;
      --accent-dim: #1d4ed8;
      --green: #22c55e;
      --amber: #f59e0b;
      --red: #ef4444;
      --text: #e8eaf0;
      --text2: #9ca3b0;
      --text3: #5c6275;
      --r: 12px;
      --rs: 8px;
      --trans: 0.2s cubic-bezier(0.4, 0, 0.2, 1);
      --shadow: 0 4px 24px rgba(0, 0, 0, 0.4);
      --shadow-lg: 0 8px 48px rgba(0, 0, 0, 0.6);
    }

    html,
    body {
      height: 100%;
      background: var(--bg);
      color: var(--text);
      font-family: 'DM Sans', sans-serif;
      font-size: 14px;
      line-height: 1.5;
    }

    ::-webkit-scrollbar {
      width: 5px;
    }

    ::-webkit-scrollbar-thumb {
      background: var(--border2);
      border-radius: 99px;
    }

    /* NAV */
    nav {
      position: fixed;
      top: 0;
      left: 0;
      right: 0;
      z-index: 100;
      height: 60px;
      background: rgba(19, 21, 26, .9);
      backdrop-filter: blur(16px);
      border-bottom: 1px solid var(--border);
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 0 28px;
    }

    .brand {
      display: flex;
      align-items: center;
      gap: 10px;
      font-weight: 700;
      font-size: 15px;
      text-decoration: none;
      color: var(--text);
    }

    .brand-icon {
      width: 32px;
      height: 32px;
      background: linear-gradient(135deg, #3b82f6, #818cf8);
      border-radius: 10px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 16px;
      box-shadow: 0 0 18px rgba(59, 130, 246, .35);
    }

    .nav-links {
      display: flex;
      gap: 4px;
      background: var(--surface);
      border: 1px solid var(--border);
      border-radius: 10px;
      padding: 4px;
    }

    .nav-link {
      padding: 6px 16px;
      border-radius: 7px;
      text-decoration: none;
      font-size: 13px;
      font-weight: 500;
      color: var(--text2);
      transition: all var(--trans);
      display: flex;
      align-items: center;
      gap: 6px;
    }

    .nav-link:hover {
      color: var(--text);
      background: var(--card);
    }

    .nav-link.active {
      background: var(--accent);
      color: #fff;
      box-shadow: 0 0 16px rgba(59, 130, 246, .4);
    }

    .nav-link .cnt {
      background: rgba(255, 255, 255, .2);
      border-radius: 99px;
      padding: 1px 6px;
      font-size: 11px;
      font-weight: 700;
    }

    .avatar {
      width: 34px;
      height: 34px;
      background: linear-gradient(135deg, var(--accent-dim), var(--accent));
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      font-weight: 700;
      font-size: 13px;
      border: 2px solid var(--border2);
    }

    /* LAYOUT */
    main {
      padding-top: 60px;
      min-height: 100vh;
    }

    .container {
      max-width: 900px;
      margin: 0 auto;
      padding: 36px 24px;
    }

    /* PAGE HEADER */
    .ph {
      display: flex;
      justify-content: space-between;
      align-items: flex-start;
      flex-wrap: wrap;
      gap: 16px;
      margin-bottom: 28px;
    }

    .ph h1 {
      font-size: 26px;
      font-weight: 700;
      letter-spacing: -.5px;
    }

    .ph .sub {
      font-size: 13px;
      color: var(--text2);
      margin-top: 4px;
    }

    .ph .sub b {
      color: var(--accent2);
      font-weight: 500;
    }

    .actions {
      display: flex;
      gap: 10px;
      align-items: center;
    }

    /* BUTTONS */
    .btn {
      display: inline-flex;
      align-items: center;
      gap: 7px;
      padding: 9px 18px;
      border-radius: var(--rs);
      border: none;
      cursor: pointer;
      font-family: inherit;
      font-size: 13px;
      font-weight: 600;
      transition: all var(--trans);
      white-space: nowrap;
    }

    .btn-primary {
      background: var(--accent);
      color: #fff;
      box-shadow: 0 0 18px rgba(59, 130, 246, .3);
    }

    .btn-primary:hover {
      background: #2563eb;
      transform: translateY(-1px);
      box-shadow: 0 0 28px rgba(59, 130, 246, .5);
    }

    .btn-ghost {
      background: var(--card);
      color: var(--text2);
      border: 1px solid var(--border);
    }

    .btn-ghost:hover {
      background: var(--card2);
      color: var(--text);
      border-color: var(--border2);
    }

    .btn-success {
      background: rgba(34, 197, 94, .15);
      color: var(--green);
      border: 1px solid rgba(34, 197, 94, .3);
    }

    .btn-success:hover {
      background: rgba(34, 197, 94, .25);
    }

    .btn-warning {
      background: rgba(245, 158, 11, .15);
      color: var(--amber);
      border: 1px solid rgba(245, 158, 11, .3);
    }

    .btn-warning:hover {
      background: rgba(245, 158, 11, .25);
    }

    .btn-danger {
      background: rgba(239, 68, 68, .15);
      color: var(--red);
      border: 1px solid rgba(239, 68, 68, .3);
    }

    .btn-danger:hover {
      background: rgba(239, 68, 68, .25);
    }

    .btn-sm {
      padding: 6px 12px;
      font-size: 12px;
    }

    .btn-icon {
      padding: 8px;
      min-width: 34px;
      justify-content: center;
    }

    /* DATE STRIP */
    .date-strip {
      background: var(--card);
      border: 1px solid var(--border);
      border-radius: var(--r);
      padding: 20px 24px;
      margin-bottom: 20px;
      display: flex;
      align-items: center;
      gap: 20px;
    }

    .date-big {
      font-size: 52px;
      font-weight: 700;
      letter-spacing: -3px;
      color: var(--accent2);
      font-variant-numeric: tabular-nums;
      line-height: 1;
    }

    .date-weekday {
      font-size: 18px;
      font-weight: 600;
      text-transform: capitalize;
    }

    .date-month {
      font-size: 13px;
      color: var(--text2);
      text-transform: capitalize;
      margin-top: 2px;
    }

    .date-strip .spacer {
      flex: 1;
    }

    /* DATE NAV */
    .date-nav {
      display: flex;
      align-items: center;
      gap: 8px;
    }

    .date-nav-input {
      background: var(--card2);
      border: 1px solid var(--border2);
      border-radius: var(--rs);
      padding: 7px 10px;
      color: var(--text);
      font-family: inherit;
      font-size: 13px;
      font-weight: 500;
      cursor: pointer;
      outline: none;
      transition: all var(--trans);
      color-scheme: dark;
    }

    .date-nav-input:focus {
      border-color: var(--accent);
      box-shadow: 0 0 0 3px rgba(59, 130, 246, .12);
    }

    .date-nav-btn {
      background: var(--card2);
      border: 1px solid var(--border);
      color: var(--text2);
      border-radius: var(--rs);
      padding: 7px 11px;
      cursor: pointer;
      font-size: 14px;
      line-height: 1;
      transition: all var(--trans);
      display: flex;
      align-items: center;
    }

    .date-nav-btn:hover {
      background: var(--border2);
      color: var(--text);
    }

    .date-nav-today {
      background: rgba(59, 130, 246, .15);
      color: var(--accent2);
      border: 1px solid rgba(59, 130, 246, .3);
      border-radius: var(--rs);
      padding: 7px 12px;
      cursor: pointer;
      font-size: 12px;
      font-weight: 600;
      font-family: inherit;
      transition: all var(--trans);
    }

    .date-nav-today:hover {
      background: rgba(59, 130, 246, .25);
    }

    /* STATS */
    .stats {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 12px;
      margin-bottom: 24px;
    }

    .stat {
      background: var(--card);
      border: 1px solid var(--border);
      border-radius: var(--r);
      padding: 16px 20px;
    }

    .stat-lbl {
      font-size: 11px;
      font-weight: 600;
      color: var(--text3);
      text-transform: uppercase;
      letter-spacing: .7px;
    }

    .stat-val {
      font-size: 30px;
      font-weight: 700;
      letter-spacing: -1.5px;
      margin-top: 4px;
    }

    .stat-sub {
      font-size: 12px;
      color: var(--text2);
      margin-top: 2px;
    }

    /* CITAS */
    .citas {
      display: flex;
      flex-direction: column;
      gap: 10px;
    }

    .cita {
      background: var(--card);
      border: 1px solid var(--border);
      border-radius: var(--r);
      padding: 16px 20px;
      display: flex;
      align-items: center;
      gap: 16px;
      transition: all var(--trans);
      animation: slideIn .3s ease both;
      position: relative;
      overflow: hidden;
    }

    .cita:hover {
      border-color: var(--border2);
      transform: translateX(3px);
    }

    /* Estado: completada */
    .cita.completada {
      opacity: .5;
    }

    .cita.completada .cita-name {
      text-decoration: line-through;
    }

    /* Estado: cancelada */
    .cita.cancelada {
      opacity: .45;
      border-color: rgba(239, 68, 68, .2);
      background: rgba(239, 68, 68, .04);
    }

    .cita.cancelada .cita-name {
      text-decoration: line-through;
      color: var(--red);
    }

    .cita.cancelada::before {
      content: '';
      position: absolute;
      left: 0;
      top: 0;
      bottom: 0;
      width: 3px;
      background: var(--red);
    }

    /* Estado: expirada */
    .cita.expirada {
      opacity: .55;
      background: rgba(245, 158, 11, .04);
      border-color: rgba(245, 158, 11, .2);
    }

    .cita.expirada::before {
      content: '';
      position: absolute;
      left: 0;
      top: 0;
      bottom: 0;
      width: 3px;
      background: var(--amber);
    }

    /* Estado: actual (resaltada) */
    .cita.actual {
      border-color: var(--accent);
      background: rgba(59, 130, 246, .07);
      box-shadow: 0 0 0 1px rgba(59, 130, 246, .25), 0 0 24px rgba(59, 130, 246, .12);
      transform: translateX(3px);
    }

    .cita.actual::before {
      content: '';
      position: absolute;
      left: 0;
      top: 0;
      bottom: 0;
      width: 3px;
      background: var(--accent);
      border-radius: 3px 0 0 3px;
    }

    @keyframes slideIn {
      from {
        opacity: 0;
        transform: translateX(-14px);
      }

      to {
        opacity: 1;
        transform: translateX(0);
      }
    }

    .time-block {
      text-align: center;
      min-width: 54px;
      font-family: 'DM Mono', monospace;
      flex-shrink: 0;
    }

    .time-val {
      font-size: 20px;
      font-weight: 500;
      color: var(--accent2);
      line-height: 1;
    }

    .cita.actual .time-val {
      color: #fff;
    }

    .time-ampm {
      font-size: 10px;
      font-weight: 700;
      color: var(--text3);
      text-transform: uppercase;
    }

    .sep {
      width: 1px;
      height: 44px;
      background: var(--border);
      flex-shrink: 0;
    }

    .info {
      flex: 1;
      min-width: 0;
    }

    .cita-name {
      font-size: 15px;
      font-weight: 600;
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
    }

    .cita-notes {
      font-size: 12px;
      color: var(--text2);
      margin-top: 3px;
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
    }

    .cita-tratamiento {
      display: inline-flex;
      align-items: center;
      gap: 5px;
      margin-top: 5px;
      font-size: 11px;
      font-weight: 600;
      color: var(--accent2);
      background: rgba(96, 165, 250, .1);
      border: 1px solid rgba(96, 165, 250, .2);
      border-radius: 99px;
      padding: 2px 9px;
      width: fit-content;
      letter-spacing: .2px;
    }

    .cita-tratamiento svg {
      flex-shrink: 0;
      opacity: .8;
    }

    /* PILLS */
    .pill {
      display: inline-flex;
      align-items: center;
      gap: 5px;
      padding: 4px 11px;
      border-radius: 99px;
      font-size: 11px;
      font-weight: 600;
      white-space: nowrap;
      flex-shrink: 0;
    }

    .pill-pend {
      background: rgba(245, 158, 11, .15);
      color: var(--amber);
      border: 1px solid rgba(245, 158, 11, .25);
    }

    .pill-done {
      background: rgba(34, 197, 94, .12);
      color: var(--green);
      border: 1px solid rgba(34, 197, 94, .22);
    }

    .pill-cancel {
      background: rgba(239, 68, 68, .12);
      color: var(--red);
      border: 1px solid rgba(239, 68, 68, .22);
    }

    .pill-exp {
      background: rgba(245, 158, 11, .12);
      color: #d97706;
      border: 1px solid rgba(245, 158, 11, .3);
    }

    .pill-actual {
      background: rgba(59, 130, 246, .2);
      color: #93c5fd;
      border: 1px solid rgba(59, 130, 246, .4);
    }

    .cita-btns {
      display: flex;
      gap: 8px;
      align-items: center;
      flex-shrink: 0;
    }

    /* EMPTY */
    .empty {
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 14px;
      padding: 80px 20px;
      text-align: center;
    }

    .empty-ico {
      width: 72px;
      height: 72px;
      background: var(--card);
      border: 1px solid var(--border);
      border-radius: 20px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 30px;
      color: var(--text3);
    }

    .empty h3 {
      font-size: 16px;
      font-weight: 600;
      color: var(--text2);
    }

    .empty p {
      font-size: 13px;
      color: var(--text3);
      max-width: 260px;
    }

    /* SKELETON */
    .skel {
      background: linear-gradient(90deg, var(--card) 0%, var(--card2) 50%, var(--card) 100%);
      background-size: 200%;
      animation: shim 1.4s infinite;
      border-radius: var(--r);
    }

    @keyframes shim {
      0% {
        background-position: 200% 0
      }

      100% {
        background-position: -200% 0
      }
    }

    /* MODAL */
    .overlay {
      position: fixed;
      inset: 0;
      z-index: 200;
      background: rgba(0, 0, 0, .75);
      backdrop-filter: blur(4px);
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 20px;
      opacity: 0;
      pointer-events: none;
      transition: opacity var(--trans);
    }

    .overlay.open {
      opacity: 1;
      pointer-events: all;
    }

    .modal {
      background: var(--surface);
      border: 1px solid var(--border2);
      border-radius: 16px;
      padding: 28px;
      width: 100%;
      max-width: 440px;
      box-shadow: var(--shadow-lg);
      transform: translateY(16px) scale(.97);
      transition: transform var(--trans);
    }

    .overlay.open .modal {
      transform: translateY(0) scale(1);
    }

    .mh {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 22px;
    }

    .mt {
      font-size: 17px;
      font-weight: 700;
    }

    .mc {
      background: var(--card);
      border: 1px solid var(--border);
      border-radius: 8px;
      padding: 6px 10px;
      cursor: pointer;
      color: var(--text2);
      font-size: 15px;
      line-height: 1;
      transition: all var(--trans);
    }

    .mc:hover {
      background: var(--card2);
      color: var(--text);
    }

    .fg {
      margin-bottom: 15px;
    }

    .fl {
      display: block;
      font-size: 11px;
      font-weight: 600;
      color: var(--text2);
      margin-bottom: 5px;
      text-transform: uppercase;
      letter-spacing: .5px;
    }

    .fi {
      width: 100%;
      background: var(--card);
      border: 1px solid var(--border);
      border-radius: var(--rs);
      padding: 10px 13px;
      color: var(--text);
      font-family: inherit;
      font-size: 14px;
      outline: none;
      transition: all var(--trans);
      color-scheme: dark;
    }

    .fi::placeholder {
      color: var(--text3);
    }

    .fi:focus {
      border-color: var(--accent);
      box-shadow: 0 0 0 3px rgba(59, 130, 246, .12);
    }

    textarea.fi {
      resize: vertical;
      min-height: 80px;
      line-height: 1.6;
    }

    .frow {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 13px;
    }

    .mf {
      display: flex;
      gap: 10px;
      justify-content: flex-end;
      margin-top: 22px;
    }

    /* TOAST */
    .toasts {
      position: fixed;
      bottom: 24px;
      right: 24px;
      z-index: 300;
      display: flex;
      flex-direction: column;
      gap: 10px;
    }

    .toast {
      background: var(--card2);
      border: 1px solid var(--border2);
      border-radius: 10px;
      padding: 12px 18px;
      display: flex;
      align-items: center;
      gap: 10px;
      font-size: 13px;
      font-weight: 500;
      box-shadow: var(--shadow-lg);
      min-width: 220px;
      animation: tin .3s ease;
    }

    .toast.s {
      border-left: 3px solid var(--green);
    }

    .toast.e {
      border-left: 3px solid var(--red);
    }

    .toast.i {
      border-left: 3px solid var(--accent);
    }

    @keyframes tin {
      from {
        opacity: 0;
        transform: translateX(20px)
      }

      to {
        opacity: 1;
        transform: translateX(0)
      }
    }

    @media(max-width:640px) {
      .container {
        padding: 20px 14px;
      }

      .stats {
        grid-template-columns: 1fr 1fr;
      }

      .frow {
        grid-template-columns: 1fr;
      }

      .cita {
        flex-wrap: wrap;
      }

      .nav-link span {
        display: none;
      }

      .date-nav-input {
        width: 130px;
      }
    }
  </style>
</head>

<body>

  <nav>
    <a class="brand" href="agenda">
      <div class="brand-icon">🦷</div> DentaFlow
    </a>
    <div class="nav-links">
      <a class="nav-link active" href="agenda">
        <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <rect x="3" y="4" width="18" height="18" rx="2" />
          <line x1="16" y1="2" x2="16" y2="6" />
          <line x1="8" y1="2" x2="8" y2="6" />
          <line x1="3" y1="10" x2="21" y2="10" />
        </svg>
        <span>Agenda</span>
        <em class="cnt" id="nav-cnt">0</em>
      </a>
      <a class="nav-link" href="pacientes">
        <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" />
          <circle cx="9" cy="7" r="4" />
          <path d="M23 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75" />
        </svg>
        <span>Pacientes</span>
      </a>
      <a class="nav-link" href="tratamientos">
        <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <path d="M9 3H5a2 2 0 0 0-2 2v4m6-6h10a2 2 0 0 1 2 2v4M9 3v18m0 0h10a2 2 0 0 0 2-2V9M9 21H5a2 2 0 0 1-2-2V9m0 0h18" />
        </svg>
        <span>Tratamientos</span>
      </a>
    </div>
    <div class="avatar">DR</div>
  </nav>

  <main>
    <div class="container">

      <div class="ph">
        <div>
          <h1>Agenda del día</h1>
          <div class="sub">Citas para <b id="label-fecha"></b></div>
        </div>
        <div class="actions">
          <button class="btn btn-ghost" onclick="refresh()">
            <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <polyline points="23 4 23 10 17 10" />
              <path d="M20.49 15a9 9 0 1 1-2.12-9.36L23 10" />
            </svg>
            Actualizar
          </button>
          <button class="btn btn-primary" onclick="openModal()">
            <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <line x1="12" y1="5" x2="12" y2="19" />
              <line x1="5" y1="12" x2="19" y2="12" />
            </svg>
            Nueva cita
          </button>
        </div>
      </div>

      <!-- Date Strip -->
      <div class="date-strip">
        <div class="date-big" id="d-num"></div>
        <div>
          <div class="date-weekday" id="d-week"></div>
          <div class="date-month" id="d-month"></div>
        </div>
        <div class="spacer"></div>
        <!-- Navegación de fecha -->
        <div class="date-nav">
          <button class="date-nav-btn" onclick="cambiarDia(-1)" title="Día anterior">&#8592;</button>
          <button class="date-nav-today" onclick="irHoy()">Hoy</button>
          <input type="date" class="date-nav-input" id="date-picker" onchange="onDateChange(this.value)" />
          <button class="date-nav-btn" onclick="cambiarDia(1)" title="Día siguiente">&#8594;</button>
        </div>
        <div style="text-align:right; margin-left: 16px;">
          <div style="font-size:12px;color:var(--text3)">Consultorio</div>
          <div style="font-weight:600;font-size:14px">Dr. Reyes Dental</div>
        </div>
      </div>

      <!-- Stats -->
      <div class="stats">
        <div class="stat">
          <div class="stat-lbl">Total</div>
          <div class="stat-val" id="s-total">0</div>
          <div class="stat-sub">citas programadas</div>
        </div>
        <div class="stat">
          <div class="stat-lbl">Pendientes</div>
          <div class="stat-val" style="color:var(--amber)" id="s-pend">0</div>
          <div class="stat-sub">en espera</div>
        </div>
        <div class="stat">
          <div class="stat-lbl">Completadas</div>
          <div class="stat-val" style="color:var(--green)" id="s-done">0</div>
          <div class="stat-sub">atendidos</div>
        </div>
        <div class="stat">
          <div class="stat-lbl">Canceladas</div>
          <div class="stat-val" style="color:var(--red)" id="s-cancel">0</div>
          <div class="stat-sub">no asistieron</div>
        </div>
      </div>

      <!-- List -->
      <div id="list" class="citas"></div>

    </div>
  </main>

  <!-- MODAL NUEVA CITA -->
  <div class="overlay" id="overlay">
    <div class="modal">
      <div class="mh">
        <div class="mt">📅 Nueva cita</div>
        <button class="mc" onclick="closeModal()">✕</button>
      </div>
      <div class="frow">
        <div class="fg">
          <label class="fl">Paciente</label>
          <select class="fi" id="f-paciente">
            <option value="">Cargando pacientes...</option>
          </select>
        </div>
        <div class="fg">
          <label class="fl">Fecha</label>
          <input type="date" class="fi" id="f-fecha" />
        </div>
      </div>
      <div class="frow">
        <div class="fg">
          <label class="fl">Hora</label>
          <input type="time" class="fi" id="f-hora" value="09:00" />
        </div>
        <div class="fg">
          <label class="fl">Tratamiento</label>
          <select class="fi" id="f-tratamiento">
            <option value="">Cargando tratamientos...</option>
          </select>
        </div>
      </div>
      <div class="fg">
        <label class="fl">Motivo / Notas</label>
        <textarea class="fi" id="f-notas" placeholder="Ej: Limpieza dental, revisión general..."></textarea>
      </div>
      <div class="mf">
        <button class="btn btn-ghost" onclick="closeModal()">Cancelar</button>
        <button class="btn btn-primary" onclick="fetchSaveCitas()">Guardar cita</button>
      </div>
    </div>
  </div>

  <div class="toasts" id="toasts"></div>

  <script>
    /* ─── ESTADO GLOBAL ─────────────────────────────────── */
    let citas = [];
    let fechaSeleccionada = getTodayStr(); // "YYYY-MM-DD"

    async function cargarTratamientos() {
      const select = document.getElementById('f-tratamiento');
      try {
        const response = await fetch('http://localhost:8000/api/tratamientos');
        if (!response.ok) throw new Error();
        const tratamientos = await response.json();

        if (!tratamientos.length) {
          select.innerHTML = '<option value="">Sin tratamientos disponibles</option>';
          return;
        }

        select.innerHTML = '<option value="">Selecciona un tratamiento</option>';
        tratamientos.forEach(t => {
          const opt = document.createElement('option');
          opt.value = t.id;
          opt.textContent = t.nombre;
          select.appendChild(opt);
        });
      } catch {
        select.innerHTML = '<option value="">Error al cargar tratamientos</option>';
      }
    }

    /* ─── UTILIDADES DE FECHA ───────────────────────────── */
    function getTodayStr() {
      const d = new Date();
      return toDateStr(d);
    }

    function toDateStr(date) {
      const y = date.getFullYear();
      const m = String(date.getMonth() + 1).padStart(2, '0');
      const d = String(date.getDate()).padStart(2, '0');
      return `${y}-${m}-${d}`;
    }

    function parseLocalDate(str) {
      // Evita desfase de zona horaria al hacer new Date("YYYY-MM-DD")
      const [y, m, d] = str.split('-').map(Number);
      return new Date(y, m - 1, d);
    }

    function getCurrentTimeMinutes() {
      const now = new Date();
      return now.getHours() * 60 + now.getMinutes();
    }

    function citaMinutes(horaStr) {
      const [h, m] = horaStr.split(':').map(Number);
      return h * 60 + m;
    }

    /* ─── RENDER DE FECHA (DATE STRIP) ─────────────────── */
    function renderDate(dateStr) {
      const d = parseLocalDate(dateStr);
      document.getElementById('d-num').textContent = d.getDate();
      document.getElementById('d-week').textContent = d.toLocaleDateString('es-MX', {
        weekday: 'long'
      });
      document.getElementById('d-month').textContent = d.toLocaleDateString('es-MX', {
        month: 'long',
        year: 'numeric'
      });
      document.getElementById('label-fecha').textContent = d.toLocaleDateString('es-MX', {
        weekday: 'long',
        day: 'numeric',
        month: 'long'
      });
      document.getElementById('date-picker').value = dateStr;
    }

    /* ─── NAVEGACIÓN DE FECHA ───────────────────────────── */
    function cambiarDia(delta) {
      const d = parseLocalDate(fechaSeleccionada);
      d.setDate(d.getDate() + delta);
      setFecha(toDateStr(d));
    }

    function irHoy() {
      setFecha(getTodayStr());
    }

    function onDateChange(val) {
      if (val) setFecha(val);
    }

    function setFecha(str) {
      fechaSeleccionada = str;
      renderDate(str);
      fetchCitas();
    }

    /* ─── CARGA DE PACIENTES ────────────────────────────── */
    async function cargarPacientes() {
      const select = document.getElementById('f-paciente');
      try {
        const response = await fetch('http://localhost:8000/api/pacientes');
        const pacientes = await response.json();
        select.innerHTML = '<option value="">Selecciona un paciente</option>';
        pacientes.forEach(p => {
          const opt = document.createElement('option');
          opt.value = p.id;
          opt.textContent = p.nombre;
          select.appendChild(opt);
        });
      } catch {
        select.innerHTML = '<option value="">Error al cargar pacientes</option>';
      }
    }

    /* ─── FETCH CITAS ───────────────────────────────────── */
    async function fetchCitas() {
      try {
        const url = `http://localhost:8000/api/citas?fecha=${fechaSeleccionada}`;
        const res = await fetch(url);
        if (!res.ok) throw new Error('Error al obtener citas');
        const data = await res.json();
        citas = data.map(c => ({
          id: c.id,
          pacienteId: c.paciente_id,
          hora: c.hora,
          notas: c.notas || '',
          estado: c.estado || 'pendiente',
          nombre: c.paciente_nombre || '—',
          tratamiento: c.tratamiento || 'Sin tratamiento'
        }));
        console.log('Citas cargadas:', citas);
        renderList();
      } catch (err) {
        console.error(err);
        toast('Error cargando citas', 'e');
      }
    }

    /* ─── LÓGICA DE ESTADO VISUAL ───────────────────────── */
    /**
     * Determina el estado visual de una cita para renderizado.
     * Sólo aplica lógica de "expirada" y "actual" si la fecha es hoy.
     */
    function resolveEstadoVisual(cita) {
      if (cita.estado === 'completada') return 'completada';
      if (cita.estado === 'cancelada') return 'cancelada';

      const esHoy = (fechaSeleccionada === getTodayStr());
      if (!esHoy) return cita.estado; // pendiente para otros días, sin marcar

      const ahora = getCurrentTimeMinutes();
      const horaCita = citaMinutes(cita.hora);
      const MARGEN_ACTUAL = 30; // minutos de ventana para "cita actual"

      if (cita.estado === 'pendiente') {
        if (ahora >= horaCita && ahora < horaCita + MARGEN_ACTUAL) return 'actual';
        if (ahora >= horaCita + MARGEN_ACTUAL) return 'expirada';
      }
      return 'pendiente';
    }

    /* ─── RENDER LISTA ──────────────────────────────────── */
    function renderList() {
      const sorted = [...citas].sort((a, b) => a.hora.localeCompare(b.hora));

      // Contadores
      const total = citas.length;
      const pend = citas.filter(c => c.estado === 'pendiente').length;
      const done = citas.filter(c => c.estado === 'completada').length;
      const canceled = citas.filter(c => c.estado === 'cancelada').length;

      document.getElementById('s-total').textContent = total;
      document.getElementById('s-pend').textContent = pend;
      document.getElementById('s-done').textContent = done;
      document.getElementById('s-cancel').textContent = canceled;
      document.getElementById('nav-cnt').textContent = total;

      const el = document.getElementById('list');

      if (!total) {
        el.innerHTML = `<div class="empty">
        <div class="empty-ico">📅</div>
        <h3>Sin citas para este día</h3>
        <p>Presiona "Nueva cita" para agendar la primera del día.</p>
      </div>`;
        return;
      }

      el.innerHTML = sorted.map((c, i) => {
        const estadoVisual = resolveEstadoVisual(c);
        const horaBase = c.hora.substring(0, 5); // "HH:MM"
        const [hh, mm] = horaBase.split(':');
        const hr = parseInt(hh);
        const ampm = hr >= 12 ? 'PM' : 'AM';
        const h12 = hr > 12 ? hr - 12 : (hr === 0 ? 12 : hr);
        const horaFmt = `${String(h12).padStart(2,'0')}:${mm}`;

        const pillMap = {
          pendiente: `<span class="pill pill-pend">⏳ Pendiente</span>`,
          completada: `<span class="pill pill-done">✔ Completada</span>`,
          cancelada: `<span class="pill pill-cancel">✖ Cancelada</span>`,
          expirada: `<span class="pill pill-exp">⏰ No atendida</span>`,
          actual: `<span class="pill pill-actual">▶ En curso</span>`,
        };

        const pill = pillMap[estadoVisual] || pillMap['pendiente'];

        // Botón Completar: solo si está pendiente o expirada (y no es cancelada)
        const btnCompletar = (estadoVisual === 'pendiente' || estadoVisual === 'actual' || estadoVisual === 'expirada') ?
          `<button class="btn btn-success btn-sm" onclick="completar(${c.id})">Completar</button>` :
          '';

        // Botón Cancelar: si no está ya cancelada ni completada
        const btnCancelar = (c.estado !== 'cancelada' && c.estado !== 'completada') ?
          `<button class="btn btn-warning btn-sm" onclick="cancelar(${c.id})">Cancelar</button>` :
          '';

        return `
        <div class="cita ${estadoVisual}" style="animation-delay:${i*.05}s">
          <div class="time-block">
            <div class="time-val">${horaFmt}</div>
            <div class="time-ampm">${ampm}</div>
          </div>
          <div class="sep"></div>
          <div class="info">
            <div class="cita-name">${c.nombre}</div>
            <div class="cita-notes">${c.notas || '—'}</div>
            <div class="cita-tratamiento">
              <svg width="10" height="10" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path d="M9 3H5a2 2 0 0 0-2 2v4m6-6h10a2 2 0 0 1 2 2v4M9 3v18m0 0h10a2 2 0 0 0 2-2V9M9 21H5a2 2 0 0 1-2-2V9m0 0h18"/>
              </svg>
              ${c.tratamiento}
            </div>
          </div>
          ${pill}
          <div class="cita-btns">
            ${btnCompletar}
            ${btnCancelar}
          </div>
        </div>`;
      }).join('');
    }

    /* ─── ACCIONES ──────────────────────────────────────── */
    async function completar(id) {
      try {
        await fetch(`http://localhost:8000/api/citas/${id}`, {
          method: 'PATCH',
          headers: {
            'Content-Type': 'application/json'
          },
          body: JSON.stringify({
            estado: 'completada'
          })
        });
        const c = citas.find(x => x.id === id);
        if (c) c.estado = 'completada';
        renderList();
        toast('Cita completada ✔', 's');
      } catch {
        toast('Error al actualizar cita', 'e');
      }
    }

    async function cancelar(id) {
      try {
        await fetch(`http://localhost:8000/api/citas/${id}`, {
          method: 'PATCH',
          headers: {
            'Content-Type': 'application/json'
          },
          body: JSON.stringify({
            estado: 'cancelada'
          })
        });
        const c = citas.find(x => x.id === id);
        if (c) c.estado = 'cancelada';
        renderList();
        toast('Cita cancelada', 'i');
      } catch {
        toast('Error al cancelar cita', 'e');
      }
    }

    /* ─── REFRESH ───────────────────────────────────────── */
    function refresh() {
      const el = document.getElementById('list');
      el.innerHTML = [1, 2, 3].map(() => `<div class="skel" style="height:76px;margin-bottom:10px"></div>`).join('');
      setTimeout(() => {
        fetchCitas();
        toast('Agenda actualizada', 'i');
      }, 600);
    }

    /* ─── MODAL ─────────────────────────────────────────── */
    function openModal() {
      cargarPacientes();
      cargarTratamientos();
      document.getElementById('f-fecha').value = fechaSeleccionada;
      document.getElementById('overlay').classList.add('open');
    }

    function closeModal() {
      document.getElementById('overlay').classList.remove('open');
      document.getElementById('f-paciente').value = '';
      document.getElementById('f-tratamiento').value = '';
      document.getElementById('f-notas').value = '';
    }

    document.getElementById('overlay').addEventListener('click', e => {
      if (e.target === document.getElementById('overlay')) closeModal();
    });

    async function fetchSaveCitas() {
      const pacienteId = document.getElementById('f-paciente').value;
      const tratamientoId = document.getElementById('f-tratamiento').value;
      const fecha = document.getElementById('f-fecha').value;
      const hora = document.getElementById('f-hora').value;
      const notas = document.getElementById('f-notas').value;

      if (!pacienteId) {
        toast('Selecciona un paciente', 'e');
        return;
      }
      if (!tratamientoId) {
        toast('Selecciona un tratamiento', 'e');
        return;
      }
      if (!fecha || !hora) {
        toast('Completa la fecha y hora', 'e');
        return;
      }
      if (!notas.trim()) {
        toast('Agrega un motivo o notas', 'e');
        return;
      }

      try {
        const response = await fetch('http://localhost:8000/api/citas', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json'
          },
          body: JSON.stringify({
            id_paciente: pacienteId,
            id_tratamiento: tratamientoId,
            fecha,
            hora,
            notas
          })
        });
        const data = await response.json();

        if (!response.ok) {
          if (response.status === 409) {
            toast(data.error || 'Ya hay una cita en ese horario', 'e');
          } else {
            toast('Error al guardar la cita', 'e');
          }
          return;
        }
        if (fecha === fechaSeleccionada) fetchCitas();
        closeModal();
        toast('Cita agendada correctamente', 's');
      } catch {
        toast('Error al guardar la cita', 'e');
      }
    }

    /* ─── TOAST ─────────────────────────────────────────── */
    function toast(msg, type = 's') {
      const el = document.createElement('div');
      el.className = `toast ${type}`;
      const icons = {
        s: '✅',
        e: '❌',
        i: 'ℹ️'
      };
      el.innerHTML = `<span>${icons[type] || ''}</span><span>${msg}</span>`;
      document.getElementById('toasts').appendChild(el);
      setTimeout(() => el.remove(), 3000);
    }

    /* ─── INIT ───────────────────────────────────────────── */
    renderDate(fechaSeleccionada);
    fetchCitas();

    // Auto-refresh cada 60s para mantener estados "actual" y "expirada" al día
    setInterval(() => {
      renderList(); // solo re-renderiza con los datos en memoria
    }, 60_000);
  </script>
</body>

</html>