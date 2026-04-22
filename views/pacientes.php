<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>DentaFlow — Pacientes</title>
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

    main {
      padding-top: 60px;
      min-height: 100vh;
    }

    .container {
      max-width: 1060px;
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
      font-weight: 600;
    }

    .actions {
      display: flex;
      gap: 10px;
      align-items: center;
      flex-wrap: wrap;
    }

    /* SEARCH */
    .search {
      position: relative;
    }

    .search input {
      background: var(--card);
      border: 1px solid var(--border);
      border-radius: var(--rs);
      padding: 9px 14px 9px 38px;
      color: var(--text);
      font-family: inherit;
      font-size: 13px;
      transition: all var(--trans);
      outline: none;
      width: 260px;
    }

    .search input::placeholder {
      color: var(--text3);
    }

    .search input:focus {
      border-color: var(--accent);
      box-shadow: 0 0 0 3px rgba(59, 130, 246, .12);
      width: 300px;
    }

    .search svg {
      position: absolute;
      left: 12px;
      top: 50%;
      transform: translateY(-50%);
      color: var(--text3);
      pointer-events: none;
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

    /* GRID */
    .grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(310px, 1fr));
      gap: 14px;
    }

    .pcard {
      background: var(--card);
      border: 1px solid var(--border);
      border-radius: var(--r);
      padding: 20px;
      transition: all var(--trans);
      animation: fadeUp .3s ease both;
    }

    .pcard:hover {
      border-color: var(--border2);
      transform: translateY(-2px);
      box-shadow: var(--shadow);
    }

    @keyframes fadeUp {
      from {
        opacity: 0;
        transform: translateY(10px)
      }

      to {
        opacity: 1;
        transform: translateY(0)
      }
    }

    .pcard-head {
      display: flex;
      align-items: center;
      gap: 12px;
      margin-bottom: 14px;
    }

    .avt {
      width: 44px;
      height: 44px;
      border-radius: 13px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-weight: 700;
      font-size: 15px;
      color: #fff;
      flex-shrink: 0;
    }

    .pname {
      font-weight: 600;
      font-size: 15px;
      line-height: 1.3;
    }

    .pid {
      font-size: 11px;
      color: var(--text3);
      font-family: 'DM Mono', monospace;
      margin-top: 2px;
    }

    .prow {
      display: flex;
      align-items: center;
      gap: 8px;
      font-size: 13px;
      color: var(--text2);
      margin-top: 8px;
    }

    .prow svg {
      color: var(--text3);
      flex-shrink: 0;
    }

    .pnotes {
      background: var(--surface);
      border: 1px solid var(--border);
      border-radius: var(--rs);
      padding: 10px 12px;
      margin-top: 12px;
      font-size: 12px;
      color: var(--text2);
      line-height: 1.6;
    }

    .pcard-foot {
      display: flex;
      gap: 8px;
      margin-top: 14px;
    }

    .pcard-foot .btn {
      flex: 1;
      justify-content: center;
    }

    /* EMPTY */
    .empty {
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 14px;
      padding: 80px 20px;
      text-align: center;
      grid-column: 1/-1;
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
      max-width: 460px;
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
      min-height: 85px;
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

      .frow {
        grid-template-columns: 1fr;
      }

      .search input {
        width: 100%;
      }

      .nav-link span {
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
      <a class="nav-link active" href="pacientes">
        <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" />
          <circle cx="9" cy="7" r="4" />
          <path d="M23 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75" />
        </svg>
        <span>Pacientes</span>
        <em class="cnt" id="nav-cnt">0</em>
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
          <h1>Pacientes</h1>
          <div class="sub">Total registrados: <b id="total-lbl">0</b></div>
        </div>
        <div class="actions">
          <div class="search">
            <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <circle cx="11" cy="11" r="8" />
              <line x1="21" y1="21" x2="16.65" y2="16.65" />
            </svg>
            <input type="text" id="search" placeholder="Buscar por nombre..." oninput="filter()" />
          </div>
          <button class="btn btn-primary" onclick="openModal()">
            <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <line x1="12" y1="5" x2="12" y2="19" />
              <line x1="5" y1="12" x2="19" y2="12" />
            </svg>
            Nuevo paciente
          </button>
        </div>
      </div>

      <div class="grid" id="grid"></div>
    </div>
  </main>

  <!-- MODAL -->
  <div class="overlay" id="overlay">
    <div class="modal">
      <div class="mh">
        <div class="mt" id="modal-title">👤 Nuevo paciente</div>
        <button class="mc" onclick="closeModal()">✕</button>
      </div>
      <input type="hidden" id="edit-id" />
      <div class="frow">
        <div class="fg">
          <label class="fl">Nombre completo</label>
          <input class="fi" id="f-nombre" placeholder="Nombre y apellidos" />
        </div>
        <div class="fg">
          <label class="fl">Teléfono</label>
          <input class="fi" id="f-tel" placeholder="961 000 0000" />
        </div>
      </div>
      <div class="fg">
        <label class="fl">Fecha de nacimiento</label>
        <input type="date" class="fi" id="f-dob" />
      </div>
      <div class="fg">
        <label class="fl">Notas clínicas</label>
        <textarea class="fi" id="f-notas" placeholder="Alergias, condiciones médicas, observaciones importantes..."></textarea>
      </div>
      <div class="mf">
        <button class="btn btn-ghost" onclick="closeModal()">Cancelar</button>
        <button class="btn btn-primary" onclick="save()">Guardar paciente</button>
      </div>
    </div>
  </div>

  <div class="toasts" id="toasts"></div>

  <script>
    const COLORS = ['#3b82f6', '#8b5cf6', '#ec4899', '#f59e0b', '#22c55e', '#ef4444', '#06b6d4', '#f97316'];
    let nextId = 6;

    let patients = [{
        id: 1,
        nombre: 'Lucía Ramírez Torres',
        tel: '961 234 5678',
        dob: '1990-05-14',
        notas: 'Alergia a penicilina. Paciente con bruxismo leve. Usar protector nocturno.',
        color: '#3b82f6'
      },
      {
        id: 2,
        nombre: 'Carlos Méndez Flores',
        tel: '961 345 6789',
        dob: '1978-11-03',
        notas: 'Diabetes tipo 2 controlada. Revisar presión arterial antes de anestesia local.',
        color: '#8b5cf6'
      },
      {
        id: 3,
        nombre: 'Sofía Gutiérrez López',
        tel: '961 456 7890',
        dob: '2012-08-22',
        notas: 'Paciente pediátrica. Ortodoncia en proceso desde feb 2024. Brackets metálicos.',
        color: '#ec4899'
      },
      {
        id: 4,
        nombre: 'Miguel Ángel Soto Cruz',
        tel: '961 567 8901',
        dob: '1985-02-17',
        notas: 'Sin condiciones especiales. Limpieza periódica cada 6 meses.',
        color: '#f59e0b'
      },
      {
        id: 5,
        nombre: 'Ana Patricia Villarreal',
        tel: '961 678 9012',
        dob: '1995-07-30',
        notas: 'Embarazada (segundo trimestre). Evitar radiografías panorámicas.',
        color: '#22c55e'
      },
    ];

    async function fetchPacientes() {
      try {
        const url = `http://localhost:8000/api/pacientes`;
        const res = await fetch(url);
        if (!res.ok) throw new Error('Error al obtener pacientes');
        const data = await res.json();
        patients = data.map(p => ({
          id: p.id,
          nombre: p.nombre,
          tel: p.telefono,
          dob: p.fecha_nacimiento,
          notas: p.notas || '',
          color: COLORS[p.id % COLORS.length]
        }));
        render();
      } catch (err) {
        console.error(err);
        toast('Error cargando pacientes', 'e');
      }
    }

    function initials(n) {
      return n.trim().split(' ').slice(0, 2).map(w => w[0]).join('').toUpperCase();
    }

    function age(dob) {
      if (!dob) return '—';
      const d = new Date(dob);
      const now = new Date();
      let a = now.getFullYear() - d.getFullYear();
      if (now.getMonth() < d.getMonth() || (now.getMonth() === d.getMonth() && now.getDate() < d.getDate())) a--;
      return a;
    }

    function render(list = patients) {
      document.getElementById('total-lbl').textContent = patients.length;
      document.getElementById('nav-cnt').textContent = patients.length;
      const grid = document.getElementById('grid');
      if (!list.length) {
        grid.innerHTML = `<div class="empty"><div class="empty-ico">👤</div><h3>Sin resultados</h3><p>No se encontraron pacientes con ese nombre.</p></div>`;
        return;
      }
      grid.innerHTML = list.map((p, i) => `
    <div class="pcard" style="animation-delay:${i*.045}s">
      <div class="pcard-head">
        <div class="avt" style="background:${p.color}">${initials(p.nombre)}</div>
        <div>
          <div class="pname">${p.nombre}</div>
          <div class="pid">#${String(p.id).padStart(4,'0')} · ${age(p.dob)} años</div>
        </div>
      </div>
      <div class="prow">
        <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.69 13a19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 3.6 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
        ${p.tel}
      </div>
      <div class="pnotes">${p.notas}</div>
      <div class="pcard-foot">
        <button class="btn btn-ghost btn-sm" onclick="edit(${p.id})">
          <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
          Editar
        </button>
        <button class="btn btn-danger btn-sm" onclick="del(${p.id})">
          <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/></svg>
          Eliminar
        </button>
      </div>
    </div>
  `).join('');
    }

    function filter() {
      const q = document.getElementById('search').value.toLowerCase();
      render(patients.filter(p => p.nombre.toLowerCase().includes(q)));
    }

    function openModal(id = null) {
      // ✅ FIX: Guardar el id como string en el campo oculto (vacío si es creación)
      document.getElementById('edit-id').value = id !== null ? String(id) : '';
      if (id !== null) {
        const p = patients.find(x => x.id === id);
        document.getElementById('modal-title').textContent = '✏️ Editar paciente';
        document.getElementById('f-nombre').value = p.nombre;
        document.getElementById('f-tel').value = p.tel;
        document.getElementById('f-dob').value = p.dob || '';
        document.getElementById('f-notas').value = p.notas;
      } else {
        document.getElementById('modal-title').textContent = '👤 Nuevo paciente';
        ['f-nombre', 'f-tel', 'f-dob', 'f-notas'].forEach(id => document.getElementById(id).value = '');
      }
      document.getElementById('overlay').classList.add('open');
    }

    function closeModal() {
      document.getElementById('overlay').classList.remove('open');
    }

    document.getElementById('overlay').addEventListener('click', e => {
      if (e.target === document.getElementById('overlay')) closeModal();
    });

    function edit(id) {
      openModal(id);
    }

    // ✅ FIX: save() detecta si hay id en #edit-id para decidir entre PUT y POST
    async function save() {
      const nombre = document.getElementById('f-nombre').value.trim();
      const tel = document.getElementById('f-tel').value.trim();
      const dob = document.getElementById('f-dob').value;
      const notas = document.getElementById('f-notas').value.trim();

      if (!nombre || !tel) {
        toast('Nombre y teléfono son requeridos', 'e');
        return;
      }

      const editId = document.getElementById('edit-id').value;
      const isEditing = editId !== '';
      const url = isEditing ?
        `http://localhost:8000/api/pacientes/${editId}` :
        'http://localhost:8000/api/pacientes';
      const method = isEditing ? 'PUT' : 'POST';

      try {
        const response = await fetch(url, {
          method,
          headers: {
            'Content-Type': 'application/json'
          },
          body: JSON.stringify({
            nombre,
            telefono: tel,
            email: 'correo@gmail.com',
            fecha_nacimiento: dob,
            notas
          })
        });
        if (!response.ok) throw new Error();

        toast(isEditing ? 'Paciente actualizado correctamente' : 'Paciente agregado correctamente', 's');
        closeModal();
        fetchPacientes();
      } catch {
        toast('Error al guardar el paciente', 'e');
      }
    }

    async function del(id) {
      if (!confirm('¿Eliminar este paciente?')) return;
      patients = patients.filter(p => p.id !== id);
      try {
        await fetch(`http://localhost:8000/api/pacientes/${id}`, {
          method: 'PATCH',
          headers: {
            'Content-Type': 'application/json'
          },
          body: JSON.stringify({
            estado: 0
          })
        });
        const p = patients.find(x => x.id === id);
        if (p) p.estado = 0;
        fetchPacientes();
        toast('Paciente eliminado', 'i');
      } catch {
        toast('Error al eliminar paciente', 'e');
      }
    }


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

    fetchPacientes();
  </script>
</body>

</html>