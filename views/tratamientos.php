<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>DentaFlow — Catálogo de Tratamientos</title>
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
      --purple: #8b5cf6;
      --cyan: #06b6d4;
      --text: #e8eaf0;
      --text2: #9ca3b0;
      --text3: #5c6275;
      --r: 12px;
      --rs: 8px;
      --trans: 0.2s cubic-bezier(0.4, 0, 0.2, 1);
      --shadow: 0 4px 24px rgba(0, 0, 0, .4);
      --shadow-lg: 0 8px 48px rgba(0, 0, 0, .6);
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

    /* ── NAV ── */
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

    /* ── LAYOUT ── */
    main {
      padding-top: 60px;
      min-height: 100vh;
    }

    .container {
      max-width: 1060px;
      margin: 0 auto;
      padding: 36px 24px;
    }

    /* ── PAGE HEADER ── */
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

    /* ── BUTTONS ── */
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

    .btn-danger {
      background: rgba(239, 68, 68, .15);
      color: var(--red);
      border: 1px solid rgba(239, 68, 68, .3);
    }

    .btn-danger:hover {
      background: rgba(239, 68, 68, .25);
    }

    .btn-edit {
      background: rgba(59, 130, 246, .12);
      color: var(--accent2);
      border: 1px solid rgba(59, 130, 246, .25);
    }

    .btn-edit:hover {
      background: rgba(59, 130, 246, .22);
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

    /* ── TOOLBAR ── */
    .toolbar {
      display: flex;
      gap: 12px;
      align-items: center;
      flex-wrap: wrap;
      margin-bottom: 28px;
      background: var(--surface);
      border: 1px solid var(--border);
      border-radius: var(--r);
      padding: 12px 16px;
    }

    .search-wrap {
      position: relative;
      flex: 1;
      min-width: 200px;
    }

    .search-wrap svg {
      position: absolute;
      left: 11px;
      top: 50%;
      transform: translateY(-50%);
      color: var(--text3);
      pointer-events: none;
    }

    .search-input {
      width: 100%;
      background: var(--card);
      border: 1px solid var(--border);
      border-radius: var(--rs);
      padding: 9px 13px 9px 34px;
      color: var(--text);
      font-family: inherit;
      font-size: 13px;
      outline: none;
      transition: border-color var(--trans);
    }

    .search-input::placeholder {
      color: var(--text3);
    }

    .search-input:focus {
      border-color: var(--accent);
    }

    .select {
      background: var(--card);
      border: 1px solid var(--border);
      border-radius: var(--rs);
      padding: 9px 34px 9px 13px;
      color: var(--text);
      font-family: inherit;
      font-size: 13px;
      outline: none;
      cursor: pointer;
      transition: border-color var(--trans);
      appearance: none;
      background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%235c6275' stroke-width='2.5'%3E%3Cpath d='m6 9 6 6 6-6'/%3E%3C/svg%3E");
      background-repeat: no-repeat;
      background-position: right 12px center;
    }

    .select:focus {
      border-color: var(--accent);
    }

    .view-toggle {
      display: flex;
      gap: 4px;
      background: var(--card);
      border: 1px solid var(--border);
      border-radius: var(--rs);
      padding: 4px;
    }

    .vbtn {
      width: 32px;
      height: 32px;
      display: flex;
      align-items: center;
      justify-content: center;
      border-radius: 6px;
      cursor: pointer;
      color: var(--text3);
      border: none;
      background: none;
      transition: all var(--trans);
    }

    .vbtn:hover {
      color: var(--text2);
    }

    .vbtn.active {
      background: var(--surface);
      color: var(--accent2);
      border: 1px solid var(--border2);
    }

    .count-badge {
      background: var(--card);
      border: 1px solid var(--border);
      border-radius: var(--rs);
      padding: 8px 14px;
      font-size: 13px;
      color: var(--text2);
      display: flex;
      align-items: center;
      gap: 6px;
      white-space: nowrap;
    }

    .count-badge b {
      color: var(--accent2);
      font-weight: 700;
    }

    /* ── CATEGORY PILLS ── */
    .cat-pills {
      display: flex;
      gap: 8px;
      flex-wrap: wrap;
      margin-bottom: 24px;
    }

    .cat-pill {
      padding: 6px 14px;
      border-radius: 99px;
      font-size: 12px;
      font-weight: 600;
      border: 1px solid var(--border);
      background: var(--card);
      color: var(--text2);
      cursor: pointer;
      transition: all var(--trans);
    }

    .cat-pill:hover {
      border-color: var(--border2);
      color: var(--text);
    }

    .cat-pill.active {
      background: var(--accent);
      border-color: var(--accent);
      color: #fff;
      box-shadow: 0 0 14px rgba(59, 130, 246, .3);
    }

    /* ── GRID VIEW ── */
    .grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
      gap: 16px;
    }

    .treat-card {
      background: var(--card);
      border: 1px solid var(--border);
      border-radius: var(--r);
      padding: 20px;
      display: flex;
      flex-direction: column;
      gap: 14px;
      transition: all var(--trans);
      animation: fadeUp .3s ease both;
    }

    .treat-card:hover {
      border-color: var(--border2);
      transform: translateY(-2px);
      box-shadow: var(--shadow);
    }

    .card-head {
      display: flex;
      align-items: flex-start;
      gap: 12px;
    }

    .cat-icon {
      width: 40px;
      height: 40px;
      border-radius: 10px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 18px;
      flex-shrink: 0;
    }

    .card-title {
      font-weight: 700;
      font-size: 15px;
      line-height: 1.3;
    }

    .card-cat {
      font-size: 11px;
      font-weight: 600;
      margin-top: 3px;
      text-transform: uppercase;
      letter-spacing: .5px;
      opacity: .7;
    }

    .card-desc {
      font-size: 13px;
      color: var(--text2);
      line-height: 1.65;
      flex: 1;
    }

    .card-meta {
      display: flex;
      gap: 8px;
      flex-wrap: wrap;
    }

    .meta-chip {
      display: inline-flex;
      align-items: center;
      gap: 5px;
      padding: 5px 10px;
      border-radius: 99px;
      font-size: 11px;
      font-weight: 500;
    }

    .meta-cost {
      background: rgba(34, 197, 94, .1);
      color: var(--green);
      border: 1px solid rgba(34, 197, 94, .2);
    }

    .meta-dur {
      background: rgba(245, 158, 11, .1);
      color: var(--amber);
      border: 1px solid rgba(245, 158, 11, .2);
    }

    .meta-id {
      background: var(--surface);
      color: var(--text3);
      border: 1px solid var(--border);
      font-family: 'DM Mono', monospace;
    }

    .card-actions {
      display: flex;
      gap: 8px;
      border-top: 1px solid var(--border);
      padding-top: 14px;
    }

    /* ── LIST VIEW ── */
    .list {
      display: flex;
      flex-direction: column;
      gap: 8px;
    }

    .treat-row {
      background: var(--card);
      border: 1px solid var(--border);
      border-radius: var(--r);
      padding: 14px 18px;
      display: flex;
      align-items: center;
      gap: 14px;
      transition: all var(--trans);
      animation: fadeUp .3s ease both;
    }

    .treat-row:hover {
      border-color: var(--border2);
    }

    .row-icon {
      width: 36px;
      height: 36px;
      border-radius: 8px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 16px;
      flex-shrink: 0;
    }

    .row-body {
      flex: 1;
      min-width: 0;
    }

    .row-name {
      font-weight: 600;
      font-size: 14px;
    }

    .row-desc {
      font-size: 12px;
      color: var(--text2);
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
      margin-top: 2px;
    }

    .row-meta {
      display: flex;
      gap: 8px;
      align-items: center;
      flex-shrink: 0;
      flex-wrap: wrap;
      justify-content: flex-end;
    }

    .row-actions {
      display: flex;
      gap: 6px;
      flex-shrink: 0;
    }

    @keyframes fadeUp {
      from {
        opacity: 0;
        transform: translateY(8px)
      }

      to {
        opacity: 1;
        transform: translateY(0)
      }
    }

    /* ── EMPTY ── */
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

    /* ── MODAL ── */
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
      max-width: 500px;
      box-shadow: var(--shadow-lg);
      transform: translateY(16px) scale(.97);
      transition: transform var(--trans);
      max-height: 90vh;
      overflow-y: auto;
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
      min-height: 90px;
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

    /* category select color preview */
    .cat-preview {
      display: flex;
      align-items: center;
      gap: 8px;
      margin-top: 8px;
    }

    .cat-dot {
      width: 10px;
      height: 10px;
      border-radius: 50%;
    }

    /* ── STATS BAR ── */
    .stats-bar {
      display: flex;
      gap: 12px;
      flex-wrap: wrap;
      margin-bottom: 24px;
    }

    .stat-card {
      background: var(--card);
      border: 1px solid var(--border);
      border-radius: var(--r);
      padding: 14px 18px;
      display: flex;
      align-items: center;
      gap: 12px;
      flex: 1;
      min-width: 160px;
    }

    .stat-ico {
      width: 36px;
      height: 36px;
      border-radius: 9px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 15px;
    }

    .stat-val {
      font-size: 22px;
      font-weight: 700;
      line-height: 1;
    }

    .stat-lbl {
      font-size: 11px;
      color: var(--text2);
      margin-top: 3px;
    }

    /* ── TOAST ── */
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

      .frow {
        grid-template-columns: 1fr;
      }

      .nav-link span {
        display: none;
      }

      .treat-row {
        flex-wrap: wrap;
      }

      .row-meta {
        display: none;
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
      <a class="nav-link" href="agenda">
        <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <rect x="3" y="4" width="18" height="18" rx="2" />
          <line x1="16" y1="2" x2="16" y2="6" />
          <line x1="8" y1="2" x2="8" y2="6" />
          <line x1="3" y1="10" x2="21" y2="10" />
        </svg>
        <span>Agenda</span>
      </a>
      <a class="nav-link" href="pacientes">
        <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" />
          <circle cx="9" cy="7" r="4" />
          <path d="M23 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75" />
        </svg>
        <span>Pacientes</span>
      </a>
      <a class="nav-link active" href="tratamientos">
        <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <path d="M9 3H5a2 2 0 0 0-2 2v4m6-6h10a2 2 0 0 1 2 2v4M9 3v18m0 0h10a2 2 0 0 0 2-2V9M9 21H5a2 2 0 0 1-2-2V9m0 0h18" />
        </svg>
        <span>Tratamientos</span>
        <em class="cnt" id="nav-cnt">0</em>
      </a>
    </div>
    <div class="avatar">DR</div>
  </nav>

  <main>
    <div class="container">

      <!-- Page header -->
      <div class="ph">
        <div>
          <h1>Catálogo de tratamientos</h1>
          <div class="sub">Servicios reutilizables disponibles para asignar en citas</div>
        </div>
        <div style="display:flex;gap:10px;flex-wrap:wrap;">
          <button class="btn btn-ghost" onclick="exportCatalog()">
            <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
              <polyline points="7 10 12 15 17 10" />
              <line x1="12" y1="15" x2="12" y2="3" />
            </svg>
            Exportar
          </button>
          <button class="btn btn-primary" onclick="openModal()">
            <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <line x1="12" y1="5" x2="12" y2="19" />
              <line x1="5" y1="12" x2="19" y2="12" />
            </svg>
            Nuevo tratamiento
          </button>
        </div>
      </div>

      <!-- Stats -->
      <div class="stats-bar" id="stats-bar"></div>

      <!-- Toolbar -->
      <div class="toolbar">
        <div class="search-wrap">
          <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <circle cx="11" cy="11" r="8" />
            <line x1="21" y1="21" x2="16.65" y2="16.65" />
          </svg>
          <input class="search-input" id="search" placeholder="Buscar por nombre o descripción…" oninput="render()">
        </div>
        <select class="select" id="sort" onchange="render()">
          <option value="name">Ordenar: A-Z</option>
          <option value="name-desc">Ordenar: Z-A</option>
          <option value="cost-asc">Costo: menor primero</option>
          <option value="cost-desc">Costo: mayor primero</option>
          <option value="dur-asc">Duración: menor primero</option>
        </select>
        <div class="count-badge">
          <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path d="M9 3H5a2 2 0 0 0-2 2v4m6-6h10a2 2 0 0 1 2 2v4M9 3v18m0 0h10a2 2 0 0 0 2-2V9M9 21H5a2 2 0 0 1-2-2V9m0 0h18" />
          </svg>
          <b id="cnt-lbl">0</b> servicios
        </div>
        <div class="view-toggle">
          <button class="vbtn active" id="vbtn-grid" onclick="setView('grid')" title="Vista cuadrícula">
            <svg width="14" height="14" fill="currentColor" viewBox="0 0 24 24">
              <rect x="3" y="3" width="7" height="7" rx="1" />
              <rect x="14" y="3" width="7" height="7" rx="1" />
              <rect x="3" y="14" width="7" height="7" rx="1" />
              <rect x="14" y="14" width="7" height="7" rx="1" />
            </svg>
          </button>
          <button class="vbtn" id="vbtn-list" onclick="setView('list')" title="Vista lista">
            <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <line x1="8" y1="6" x2="21" y2="6" />
              <line x1="8" y1="12" x2="21" y2="12" />
              <line x1="8" y1="18" x2="21" y2="18" />
              <line x1="3" y1="6" x2="3.01" y2="6" />
              <line x1="3" y1="12" x2="3.01" y2="12" />
              <line x1="3" y1="18" x2="3.01" y2="18" />
            </svg>
          </button>
        </div>
      </div>

      <!-- Category filter pills -->
      <div class="cat-pills" id="cat-pills"></div>

      <!-- Content -->
      <div id="content"></div>

    </div>
  </main>

  <!-- MODAL -->
  <div class="overlay" id="overlay">
    <div class="modal">
      <div class="mh">
        <div class="mt" id="modal-title">🩺 Nuevo tratamiento</div>
        <button class="mc" onclick="closeModal()">✕</button>
      </div>

      <div class="fg">
        <label class="fl">Nombre del tratamiento *</label>
        <input class="fi" id="f-nombre" placeholder="Ej: Limpieza dental, Endodoncia, Ortodoncia…">
      </div>

      <div class="fg">
        <label class="fl">Categoría *</label>
        <select class="fi select" id="f-cat" onchange="updateCatPreview()">
          <option value="">Seleccionar categoría</option>
          <option value="Preventivo">Preventivo</option>
          <option value="Restaurativo">Restaurativo</option>
          <option value="Endodoncia">Endodoncia</option>
          <option value="Ortodoncia">Ortodoncia</option>
          <option value="Cirugía">Cirugía</option>
          <option value="Estético">Estético</option>
          <option value="Diagnóstico">Diagnóstico</option>
          <option value="Otro">Otro</option>
        </select>
      </div>

      <div class="fg">
        <label class="fl">Descripción del servicio *</label>
        <textarea class="fi" id="f-desc" placeholder="Describe el procedimiento, indicaciones, materiales utilizados…"></textarea>
      </div>

      <div class="frow">
        <div class="fg" style="margin:0">
          <label class="fl">Costo base (MXN)</label>
          <input type="number" class="fi" id="f-costo" placeholder="0.00" min="0" step="0.01">
        </div>
        <div class="fg" style="margin:0">
          <label class="fl">Duración estimada (min)</label>
          <input type="number" class="fi" id="f-dur" placeholder="Ej: 60" min="1" step="1">
        </div>
      </div>

      <div class="fg" style="margin-top:14px">
        <label class="fl">Notas adicionales</label>
        <input class="fi" id="f-notas" placeholder="Ej: Requiere radiografía previa, se aplica anestesia local…">
      </div>

      <div class="mf">
        <button class="btn btn-ghost" onclick="closeModal()">Cancelar</button>
        <button class="btn btn-primary" onclick="save()">
          <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <polyline points="20 6 9 17 4 12" />
          </svg>
          <span id="save-lbl">Guardar tratamiento</span>
        </button>
      </div>
    </div>
  </div>

  <div class="toasts" id="toasts"></div>

  <script>
    // ─────────────────────────────────────────────
    // CATALOG DATA MODEL
    // Each treatment is a reusable service record,
    // completely independent of patients.
    // ─────────────────────────────────────────────

    const CATEGORIES = {
      'Preventivo': {
        color: '#22c55e',
        bg: 'rgba(34,197,94,.12)',
        icon: '🛡️'
      },
      'Restaurativo': {
        color: '#3b82f6',
        bg: 'rgba(59,130,246,.12)',
        icon: '🔧'
      },
      'Endodoncia': {
        color: '#ef4444',
        bg: 'rgba(239,68,68,.12)',
        icon: '🦷'
      },
      'Ortodoncia': {
        color: '#8b5cf6',
        bg: 'rgba(139,92,246,.12)',
        icon: '📐'
      },
      'Cirugía': {
        color: '#f97316',
        bg: 'rgba(249,115,22,.12)',
        icon: '🔬'
      },
      'Estético': {
        color: '#ec4899',
        bg: 'rgba(236,72,153,.12)',
        icon: '✨'
      },
      'Diagnóstico': {
        color: '#06b6d4',
        bg: 'rgba(6,182,212,.12)',
        icon: '🔍'
      },
      'Otro': {
        color: '#9ca3b0',
        bg: 'rgba(156,163,176,.12)',
        icon: '📋'
      },
    };

    function catStyle(cat) {
      return CATEGORIES[cat] || CATEGORIES['Otro'];
    }

    // ── State ──
    let nextId = 10;
    let editingId = null;
    let viewMode = 'grid'; // 'grid' | 'list'
    let activeCat = ''; // '' = all categories

    // ── Catalog seed data ──
    let catalog = [{
        id: 1,
        nombre: 'Profilaxis dental',
        categoria: 'Preventivo',
        descripcion: 'Limpieza dental profesional con ultrasonido y pulido coronario. Eliminación de sarro, placa y manchas extrínsecas. Incluye instrucción de higiene oral personalizada.',
        costo_base: 850,
        duracion: 45,
        notas: 'Recomendada cada 6 meses.'
      },
      {
        id: 2,
        nombre: 'Exodoncia simple',
        categoria: 'Cirugía',
        descripcion: 'Extracción dental de pieza con movilidad o indicación clínica. Se realiza bajo anestesia local infiltrativa. No incluye piezas retenidas ni quirúrgicas.',
        costo_base: 1200,
        duracion: 30,
        notas: 'Requiere evaluación radiográfica previa.'
      },
      {
        id: 3,
        nombre: 'Endodoncia unirradicular',
        categoria: 'Endodoncia',
        descripcion: 'Tratamiento de conducto en diente de una raíz. Incluye apertura cameral, conductometría electrónica y radiográfica, instrumentación y obturación con gutapercha.',
        costo_base: 2500,
        duracion: 90,
        notas: 'Puede requerir 1-2 sesiones según caso clínico.'
      },
      {
        id: 4,
        nombre: 'Brackets metálicos (completo)',
        categoria: 'Ortodoncia',
        descripcion: 'Colocación de aparatología fija metálica en arco superior e inferior. Incluye arcos NiTi iniciales y controles mensuales durante el tratamiento.',
        costo_base: 18000,
        duracion: 60,
        notas: 'Duración total del tratamiento: 18-24 meses.'
      },
      {
        id: 5,
        nombre: 'Resina fotopolimerizable',
        categoria: 'Restaurativo',
        descripcion: 'Restauración directa con resina compuesta de última generación en diente anterior o posterior. Técnica incremental y fotopolimerización por capas.',
        costo_base: 900,
        duracion: 45,
        notas: 'El costo varía según número de caras involucradas.'
      },
      {
        id: 6,
        nombre: 'Blanqueamiento dental',
        categoria: 'Estético',
        descripcion: 'Blanqueamiento con lámpara LED y gel de peróxido de hidrógeno al 38%. Incluye protección gingival y aplicación de desensibilizante post-tratamiento.',
        costo_base: 2200,
        duracion: 75,
        notas: 'Puede causar sensibilidad temporal. Evitar alimentos oscuros 48 h.'
      },
      {
        id: 7,
        nombre: 'Radiografía periapical',
        categoria: 'Diagnóstico',
        descripcion: 'Toma radiográfica digital de zona periapical para diagnóstico de caries, patologías apicales o planificación de tratamientos. Sensor digital de alta resolución.',
        costo_base: 180,
        duracion: 10,
        notas: ''
      },
      {
        id: 8,
        nombre: 'Fluorización tópica',
        categoria: 'Preventivo',
        descripcion: 'Aplicación tópica de flúor en gel al 2% en cubetas individuales. Sellado de fosas y fisuras en piezas con alto riesgo cariogénico.',
        costo_base: 400,
        duracion: 20,
        notas: 'Recomendada en pacientes con alto índice de caries o xerostomía.'
      },
      {
        id: 9,
        nombre: 'Corona metal-cerámica',
        categoria: 'Restaurativo',
        descripcion: 'Corona unitaria metal-porcelana sobre diente desvitalizado o severamente destruido. Incluye tallado, provisional, toma de impresión y cementado definitivo.',
        costo_base: 5500,
        duracion: 120,
        notas: 'Trabajo de laboratorio: 7-10 días hábiles.'
      },
    ];


    async function loadTreatments() {
      try {
        const res = await fetch('http://localhost:8000/api/tratamientos');

        catalog = await res.json();

        render();
      } catch (err) {
        console.error(err);
        toast('Error cargando tratamientos', 'e');
      }
    }
    // ─────────────────────────────────────────────
    // VIEW MODE
    // ─────────────────────────────────────────────
    function setView(mode) {
      viewMode = mode;
      document.getElementById('vbtn-grid').classList.toggle('active', mode === 'grid');
      document.getElementById('vbtn-list').classList.toggle('active', mode === 'list');
      render();
    }

    // ─────────────────────────────────────────────
    // RENDER HELPERS
    // ─────────────────────────────────────────────
    function renderStats() {
      const total = catalog.length;
      const cats = [...new Set(catalog.map(t => t.categoria))].length;
      const avgCost = catalog.filter(t => t.costo_base).reduce((a, b) => a + b.costo_base, 0) /
        (catalog.filter(t => t.costo_base).length || 1);
      const avgDur = catalog.filter(t => t.duracion).reduce((a, b) => a + b.duracion, 0) /
        (catalog.filter(t => t.duracion).length || 1);

      document.getElementById('stats-bar').innerHTML = `
        <div class="stat-card">
          <div class="stat-ico" style="background:rgba(59,130,246,.12)">🩺</div>
          <div><div class="stat-val">${total}</div><div class="stat-lbl">Servicios en catálogo</div></div>
        </div>
        <div class="stat-card">
          <div class="stat-ico" style="background:rgba(139,92,246,.12)">🏷️</div>
          <div><div class="stat-val">${cats}</div><div class="stat-lbl">Categorías activas</div></div>
        </div>
        <div class="stat-card">
          <div class="stat-ico" style="background:rgba(34,197,94,.12)">💰</div>
          <div><div class="stat-val">$${Math.round(avgCost).toLocaleString('es-MX')}</div><div class="stat-lbl">Costo promedio</div></div>
        </div>`;
    }

    function renderCatPills() {
      const cats = [...new Set(catalog.map(t => t.categoria))].sort();
      document.getElementById('cat-pills').innerHTML =
        `<button class="cat-pill ${activeCat === '' ? 'active' : ''}" onclick="filterCat('')">Todos</button>` +
        cats.map(c => {
          const s = catStyle(c);
          return `<button class="cat-pill ${activeCat === c ? 'active' : ''}" onclick="filterCat('${c}')"
            style="${activeCat === c ? `background:${s.color};border-color:${s.color}` : ''}">${s.icon} ${c}</button>`;
        }).join('');
    }

    function filterCat(cat) {
      activeCat = cat;
      render();
    }

    function getFiltered() {
      const q = document.getElementById('search').value.toLowerCase().trim();
      const sort = document.getElementById('sort').value;

      let list = catalog.filter(t => {
        const matchCat = !activeCat || t.categoria === activeCat;
        const matchQ = !q || t.nombre.toLowerCase().includes(q) || t.descripcion.toLowerCase().includes(q);
        return matchCat && matchQ;
      });

      list.sort((a, b) => {
        if (sort === 'name') return a.nombre.localeCompare(b.nombre);
        if (sort === 'name-desc') return b.nombre.localeCompare(a.nombre);
        if (sort === 'cost-asc') return (a.costo_base || 0) - (b.costo_base || 0);
        if (sort === 'cost-desc') return (b.costo_base || 0) - (a.costo_base || 0);
        if (sort === 'dur-asc') return (a.duracion || 9999) - (b.duracion || 9999);
        return 0;
      });

      return list;
    }

    function cardHTML(t, i) {
      const s = catStyle(t.categoria);
      return `
      <div class="treat-card" style="animation-delay:${i * .04}s">
        <div class="card-head">
          <div class="cat-icon" style="background:${s.bg}">${s.icon}</div>
          <div>
            <div class="card-title">${t.nombre}</div>
            <div class="card-cat" style="color:${s.color}">${t.categoria}</div>
          </div>
        </div>
        <div class="card-desc">${t.descripcion}</div>
        <div class="card-meta">
          <span class="meta-chip meta-id">#${String(t.id).padStart(3,'0')}</span>
          ${t.costo_base ? `<span class="meta-chip meta-cost">
            <svg width="10" height="10" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
            $${t.costo_base.toLocaleString('es-MX')} MXN
          </span>` : ''}
          ${t.duracion ? `<span class="meta-chip meta-dur">
            <svg width="10" height="10" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
            ${t.duracion} min
          </span>` : ''}
        </div>
        ${t.notas ? `<div style="font-size:12px;color:var(--text3);padding:8px 10px;background:var(--surface);border-radius:6px;border:1px solid var(--border)">💡 ${t.notas}</div>` : ''}
        <div class="card-actions">
          <button class="btn btn-edit btn-sm" style="flex:1" onclick="openEdit(${t.id})">
            <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
            Editar
          </button>
          <button class="btn btn-danger btn-sm btn-icon" onclick="del(${t.id},${t.activo})" title="Eliminar tratamiento">
            <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6M14 11v6M9 6V4h6v2"/></svg>
          </button>
        </div>
      </div>`;
    }

    function rowHTML(t, i) {
      const s = catStyle(t.categoria);
      return `
      <div class="treat-row" style="animation-delay:${i * .03}s">
        <div class="row-icon" style="background:${s.bg}">${s.icon}</div>
        <div class="row-body">
          <div class="row-name">${t.nombre}</div>
          <div class="row-desc">${t.descripcion}</div>
        </div>
        <div class="row-meta">
          <span class="meta-chip" style="background:${s.bg};color:${s.color};border:1px solid ${s.color}30;font-size:11px">${t.categoria}</span>
          ${t.costo_base ? `<span class="meta-chip meta-cost">$${t.costo_base.toLocaleString('es-MX')}</span>` : ''}
          ${t.duracion  ? `<span class="meta-chip meta-dur">${t.duracion} min</span>` : ''}
        </div>
        <div class="row-actions">
          <button class="btn btn-edit btn-sm btn-icon" onclick="openEdit(${t.id})" title="Editar">
            <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
          </button>
          <button class="btn btn-danger btn-sm btn-icon" onclick="del(${t.id})" title="Eliminar">
            <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6M14 11v6M9 6V4h6v2"/></svg>
          </button>
        </div>
      </div>`;
    }

    function render() {
      renderStats();
      renderCatPills();

      const list = getFiltered();
      document.getElementById('cnt-lbl').textContent = list.length;
      document.getElementById('nav-cnt').textContent = catalog.length;

      const content = document.getElementById('content');

      if (!list.length) {
        content.innerHTML = `
          <div class="empty">
            <div class="empty-ico">🩺</div>
            <h3>Sin tratamientos</h3>
            <p>No hay servicios que coincidan con tu búsqueda. Ajusta los filtros o agrega un nuevo tratamiento.</p>
          </div>`;
        return;
      }

      if (viewMode === 'grid') {
        content.innerHTML = `<div class="grid">${list.map((t, i) => cardHTML(t, i)).join('')}</div>`;
      } else {
        content.innerHTML = `<div class="list">${list.map((t, i) => rowHTML(t, i)).join('')}</div>`;
      }
    }

    // ─────────────────────────────────────────────
    // CRUD
    // ─────────────────────────────────────────────
    async function del(id, currentStatus) {
      if (!confirm('¿Eliminar este tratamiento del catálogo?')) return;
      console.log(id, currentStatus);
      try {
        const res = await fetch(`http://localhost:8000/api/tratamientos/${parseInt(id)}`, {
          method: 'PATCH',
          headers: {
            'Content-Type': 'application/json'
          },
          body: JSON.stringify({
            activo: currentStatus ? 0 : 1
          })
        });

        await res.json();

        toast(currentStatus ? 'Tratamiento desactivado' : 'Tratamiento activado', 'i');

        loadTreatments();

      } catch (err) {
        console.error(err);
        toast('Error al cambiar estado', 'e');
      }
    }

    function openModal(id = null) {
      editingId = id;
      const isEdit = id !== null;
      document.getElementById('modal-title').textContent = isEdit ? '✏️ Editar tratamiento' : '🩺 Nuevo tratamiento';
      document.getElementById('save-lbl').textContent = isEdit ? 'Guardar cambios' : 'Guardar tratamiento';

      if (isEdit) {
        const t = catalog.find(x => x.id === id);
        document.getElementById('f-nombre').value = t.nombre;
        document.getElementById('f-cat').value = t.categoria;
        document.getElementById('f-desc').value = t.descripcion;
        document.getElementById('f-costo').value = t.costo_base || '';
        document.getElementById('f-dur').value = t.duracion || '';
        document.getElementById('f-notas').value = t.notas || '';
      } else {
        ['f-nombre', 'f-desc', 'f-costo', 'f-dur', 'f-notas'].forEach(id => document.getElementById(id).value = '');
        document.getElementById('f-cat').value = '';
      }

      document.getElementById('overlay').classList.add('open');
    }

    function openEdit(id) {
      openModal(id);
    }

    function closeModal() {
      document.getElementById('overlay').classList.remove('open');
      editingId = null;
    }

    document.getElementById('overlay').addEventListener('click', e => {
      if (e.target === document.getElementById('overlay')) closeModal();
    });

    async function save() {
      const nombre = document.getElementById('f-nombre').value.trim();
      const categoria = document.getElementById('f-cat').value;
      const descripcion = document.getElementById('f-desc').value.trim();
      const costo_base = parseFloat(document.getElementById('f-costo').value) || null;
      const duracion = parseInt(document.getElementById('f-dur').value) || null;
      const notas = document.getElementById('f-notas').value.trim();

      if (!nombre || !categoria || !descripcion) {
        toast('Completa los campos obligatorios', 'e');
        return;
      }

      const data = {
        nombre,
        categoria,
        descripcion,
        costo_base,
        notas
      };

      try {
        let response;

        if (editingId) {
          // UPDATE
          response = await fetch(`http://localhost:8000/api/tratamientos/${editingId}`, {
            method: 'PUT',
            headers: {
              'Content-Type': 'application/json'
            },
            body: JSON.stringify(data)
          });
        } else {
          // CREATE
          response = await fetch(`http://localhost:8000/api/tratamientos`, {
            method: 'POST',
            headers: {
              'Content-Type': 'application/json'
            },
            body: JSON.stringify(data)
          });
        }

        const res = await response.json();

        toast(editingId ? 'Tratamiento actualizado' : 'Tratamiento creado', 's');

        closeModal();
        loadTreatments(); // 🔥 recargar desde API

      } catch (err) {
        console.error(err);
        toast('Error al guardar', 'e');
      }
    }

    // ─────────────────────────────────────────────
    // EXPORT (for integration with agenda module)
    // Exposes catalog as JSON for other modules to consume.
    // ─────────────────────────────────────────────
    function exportCatalog() {
      const data = JSON.stringify(catalog, null, 2);
      const blob = new Blob([data], {
        type: 'application/json'
      });
      const url = URL.createObjectURL(blob);
      const a = document.createElement('a');
      a.href = url;
      a.download = 'catalogo-tratamientos.json';
      a.click();
      URL.revokeObjectURL(url);
      toast('Catálogo exportado como JSON', 'i');
    }

    // ─────────────────────────────────────────────
    // PUBLIC API — for use by other modules (e.g. Agenda)
    // Usage: window.TreatmentCatalog.getAll()
    //        window.TreatmentCatalog.getById(id)
    //        window.TreatmentCatalog.getByCategory(cat)
    // ─────────────────────────────────────────────
    window.TreatmentCatalog = {
      getAll: () => [...catalog],
      getById: (id) => catalog.find(t => t.id === id) || null,
      getByCategory: (cat) => catalog.filter(t => t.categoria === cat),
      getCategories: () => [...new Set(catalog.map(t => t.categoria))],
    };

    // ── Toast ──
    function toast(msg, type = 's') {
      const el = document.createElement('div');
      el.className = `toast ${type}`;
      const icons = {
        s: '✅',
        e: '❌',
        i: 'ℹ️'
      };
      el.innerHTML = `<span>${icons[type]}</span><span>${msg}</span>`;
      document.getElementById('toasts').appendChild(el);
      setTimeout(() => el.remove(), 3000);
    }

    // ── Init ──
    loadTreatments();
  </script>

</body>

</html>