<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Enveses — Catálogo de Envases</title>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700;800&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet"/>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" />
  <style>
    :root {
      --verde-oscuro:    #1B4332;
      --verde-medio:     #2D6A4F;
      --verde-brillante: #52B788;
      --verde-claro:     #B7E4C7;
      --beige:           #F0EAD6;
      --beige-oscuro:    #E0D5BE;
      --crema:           #FAF7F0;
      --texto:           #1B2B1F;
      --muted:           #6B8F71;
      --blanco:          #FFFFFF;
      --radius:          12px;
      --shadow:          0 2px 16px rgba(27,67,50,.08);
      --shadow-hover:    0 10px 36px rgba(27,67,50,.16);
    }
    *, *::before, *::after { box-sizing: border-box; }
    body {
      font-family: 'Inter', sans-serif;
      background: var(--crema);
      color: var(--texto);
      min-height: 100vh;
    }

    /* ── Navbar ── */
    .navbar-custom {
      background: var(--verde-oscuro);
      padding: 14px 0;
      box-shadow: 0 2px 16px rgba(27,67,50,.25);
      position: sticky;
      top: 0;
      z-index: 200;
    }
    .navbar-brand-text {
      font-family: 'Playfair Display', serif;
      font-weight: 800;
      font-size: 1.4rem;
      color: var(--beige);
      letter-spacing: -.3px;
      text-decoration: none;
      display: flex;
      align-items: center;
      gap: 10px;
    }
    .navbar-brand-text .brand-icon {
      width: 34px; height: 34px;
      background: var(--verde-brillante);
      border-radius: 8px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: .95rem;
      color: var(--verde-oscuro);
      font-weight: 700;
    }
    .navbar-brand-text em {
      font-style: normal;
      color: var(--verde-brillante);
    }
    .nav-badge {
      background: rgba(82,183,136,.2);
      border: 1px solid rgba(82,183,136,.3);
      color: var(--verde-brillante);
      font-size: .7rem;
      font-weight: 600;
      padding: 3px 10px;
      border-radius: 20px;
      font-family: 'Inter', sans-serif;
    }
    .nav-label {
      color: rgba(240,234,214,.5);
      font-size: .75rem;
    }

    /* ── Hero ── */
    .hero {
      background: var(--verde-oscuro);
      padding: 64px 0 56px;
      color: var(--beige);
      position: relative;
      overflow: hidden;
    }
    .hero::before {
      content: '';
      position: absolute;
      inset: 0;
      background-image:
        repeating-linear-gradient(0deg, transparent, transparent 38px, rgba(255,255,255,.025) 38px, rgba(255,255,255,.025) 40px),
        repeating-linear-gradient(90deg, transparent, transparent 38px, rgba(255,255,255,.025) 38px, rgba(255,255,255,.025) 40px);
    }
    .hero::after {
      content: '';
      position: absolute;
      bottom: -80px; right: -80px;
      width: 400px; height: 400px;
      background: radial-gradient(circle, rgba(82,183,136,.15) 0%, transparent 70%);
      pointer-events: none;
    }
    .hero-inner { position: relative; z-index: 1; }

    .hero-eyebrow {
      font-size: .65rem;
      font-weight: 600;
      letter-spacing: 3px;
      text-transform: uppercase;
      color: var(--verde-brillante);
      margin-bottom: 12px;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
    }
    .hero-eyebrow::before,
    .hero-eyebrow::after {
      content: '';
      width: 32px; height: 1px;
      background: var(--verde-brillante);
      opacity: .5;
    }

    .hero h1 {
      font-family: 'Playfair Display', serif;
      font-size: clamp(2rem, 5vw, 3rem);
      font-weight: 800;
      color: var(--beige);
      margin-bottom: 12px;
      line-height: 1.15;
    }
    .hero h1 em {
      font-style: normal;
      color: var(--verde-brillante);
    }
    .hero p {
      color: rgba(240,234,214,.65);
      font-size: .95rem;
      max-width: 500px;
      margin: 0 auto 32px;
      line-height: 1.7;
    }

    /* Buscador */
    .search-wrap {
      max-width: 580px;
      margin: 0 auto;
      position: relative;
    }
    .search-wrap .form-control {
      border: none;
      border-radius: var(--radius);
      padding: 15px 56px 15px 20px;
      font-size: .95rem;
      font-family: 'Inter', sans-serif;
      box-shadow: 0 4px 24px rgba(0,0,0,.2);
      background: var(--blanco);
      color: var(--texto);
    }
    .search-wrap .form-control:focus {
      box-shadow: 0 0 0 3px rgba(82,183,136,.35), 0 4px 24px rgba(0,0,0,.2);
      outline: none;
    }
    .search-wrap .form-control::placeholder { color: #aab5aa; }
    .search-wrap .btn-search {
      position: absolute;
      right: 8px; top: 50%;
      transform: translateY(-50%);
      background: var(--verde-oscuro);
      border: none;
      color: var(--beige);
      border-radius: 8px;
      width: 40px; height: 40px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1rem;
      transition: background .2s;
    }
    .search-wrap .btn-search:hover { background: var(--verde-medio); }

    /* Tags sugeridos */
    .search-tags {
      display: flex;
      gap: 8px;
      justify-content: center;
      flex-wrap: wrap;
      margin-top: 14px;
    }
    .search-tag {
      background: rgba(255,255,255,.08);
      border: 1px solid rgba(255,255,255,.12);
      color: rgba(240,234,214,.7);
      font-size: .72rem;
      padding: 4px 12px;
      border-radius: 20px;
      cursor: pointer;
      transition: all .2s;
      font-family: 'Inter', sans-serif;
    }
    .search-tag:hover {
      background: rgba(82,183,136,.2);
      border-color: rgba(82,183,136,.4);
      color: var(--verde-brillante);
    }

    /* ── Toolbar ── */
    .toolbar {
      background: var(--blanco);
      border-bottom: 1px solid var(--beige-oscuro);
      padding: 12px 0;
      position: sticky;
      top: 62px;
      z-index: 100;
      box-shadow: 0 2px 8px rgba(27,67,50,.05);
    }
    .stats-text { font-size: .83rem; color: var(--muted); }
    .stats-text strong { color: var(--verde-oscuro); font-weight: 600; }
    .filter-select {
      border: 1px solid var(--beige-oscuro);
      border-radius: 8px;
      padding: 6px 12px;
      font-size: .82rem;
      background: var(--crema);
      color: var(--texto);
      cursor: pointer;
      font-family: 'Inter', sans-serif;
      outline: none;
      transition: border-color .2s;
    }
    .filter-select:focus { border-color: var(--verde-brillante); }

    /* ── Grid productos ── */
    .products-section { padding: 28px 0 64px; }

    .product-card {
      background: var(--blanco);
      border: 1px solid var(--beige-oscuro);
      border-radius: var(--radius);
      overflow: hidden;
      transition: transform .2s ease, box-shadow .2s ease, border-color .2s;
      height: 100%;
      display: flex;
      flex-direction: column;
      cursor: pointer;
    }
    .product-card:hover {
      transform: translateY(-4px);
      box-shadow: var(--shadow-hover);
      border-color: var(--verde-brillante);
    }

    .card-img-area {
      background: var(--beige);
      height: 160px;
      display: flex;
      align-items: center;
      justify-content: center;
      position: relative;
      overflow: hidden;
    }
    .card-img-area img {
      width: 100%; height: 100%;
      object-fit: cover;
      display: block;
      transition: transform .3s ease;
    }
    .product-card:hover .card-img-area img { transform: scale(1.04); }
    .card-img-area .product-icon {
      font-size: 3.5rem;
      color: var(--verde-oscuro);
      opacity: .12;
    }
    .card-code {
      position: absolute;
      top: 10px; left: 10px;
      background: var(--verde-oscuro);
      color: var(--beige);
      font-family: monospace;
      font-size: .68rem;
      font-weight: 700;
      padding: 3px 9px;
      border-radius: 6px;
      letter-spacing: .5px;
      z-index: 2;
    }

    .card-body-custom {
      padding: 14px 16px 16px;
      flex: 1;
      display: flex;
      flex-direction: column;
    }
    .card-title-custom {
      font-family: 'Playfair Display', serif;
      font-weight: 700;
      font-size: .88rem;
      color: var(--verde-oscuro);
      margin-bottom: 5px;
      display: -webkit-box;
      -webkit-line-clamp: 2;
      -webkit-box-orient: vertical;
      overflow: hidden;
      line-height: 1.3;
    }
    .card-desc {
      font-size: .75rem;
      color: var(--muted);
      display: -webkit-box;
      -webkit-line-clamp: 2;
      -webkit-box-orient: vertical;
      overflow: hidden;
      flex: 1;
      margin-bottom: 10px;
      line-height: 1.5;
    }
    .dims-row { display: flex; gap: 5px; flex-wrap: wrap; }
    .dim-badge {
      background: var(--crema);
      border: 1px solid var(--beige-oscuro);
      color: var(--muted);
      font-size: .66rem;
      padding: 2px 7px;
      border-radius: 6px;
      white-space: nowrap;
      font-family: monospace;
    }

    /* ── Paginación ── */
    .pagination-wrap { padding: 20px 0 48px; }
    .page-link {
      color: var(--verde-oscuro);
      border-color: var(--beige-oscuro);
      border-radius: 8px !important;
      margin: 0 2px;
      font-family: 'Inter', sans-serif;
      font-size: .85rem;
      background: var(--blanco);
    }
    .page-item.active .page-link {
      background: var(--verde-oscuro);
      border-color: var(--verde-oscuro);
      color: var(--beige);
    }
    .page-link:hover {
      background: var(--beige);
      color: var(--verde-oscuro);
      border-color: var(--beige-oscuro);
    }

    /* ── Modal detalle ── */
    .modal-header-custom {
      background: var(--verde-oscuro);
      color: var(--beige);
      border-radius: var(--radius) var(--radius) 0 0;
      padding: 18px 24px;
    }
    .modal-header-custom .btn-close { filter: invert(1); }
    .modal-title-custom {
      font-family: 'Playfair Display', serif;
      font-weight: 700;
      font-size: 1rem;
    }

    .detail-img-area {
      height: 220px;
      display: flex;
      align-items: center;
      justify-content: center;
      border-radius: var(--radius);
      margin-bottom: 16px;
      overflow: hidden;
      background: var(--beige);
      border: 1px solid var(--beige-oscuro);
    }
    .detail-img-area img { width: 100%; height: 100%; object-fit: contain; }
    .detail-img-area i { font-size: 4rem; color: var(--verde-oscuro); opacity: .15; }

    .spec-table td { vertical-align: middle; padding: 8px 0; border-bottom: 1px solid var(--beige); }
    .spec-table tr:last-child td { border-bottom: none; }
    .spec-label { color: var(--muted); font-size: .8rem; width: 40%; }
    .spec-value { font-weight: 600; font-size: .88rem; color: var(--texto); }

    /* ── Loading ── */
    .loading-overlay {
      position: fixed; inset: 0;
      background: rgba(250,247,240,.8);
      display: flex;
      align-items: center;
      justify-content: center;
      z-index: 9999;
      backdrop-filter: blur(3px);
    }
    .spinner-wrap { text-align: center; }
    .spinner-custom {
      width: 44px; height: 44px;
      border: 3px solid var(--beige-oscuro);
      border-top-color: var(--verde-brillante);
      border-radius: 50%;
      animation: spin .7s linear infinite;
      margin: 0 auto 12px;
    }
    .spinner-wrap p { font-size: .78rem; color: var(--muted); font-family: 'Inter', sans-serif; }
    @keyframes spin { to { transform: rotate(360deg); } }

    /* ── Empty state ── */
    .empty-state {
      text-align: center;
      padding: 80px 20px;
      color: var(--muted);
    }
    .empty-state .empty-icon {
      width: 72px; height: 72px;
      background: var(--beige);
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      margin: 0 auto 16px;
      font-size: 1.8rem;
      color: var(--verde-oscuro);
      opacity: .3;
    }
    .empty-state h4 {
      font-family: 'Playfair Display', serif;
      color: var(--verde-oscuro);
      margin-bottom: 6px;
    }
    .empty-state p { font-size: .85rem; }

    /* ── Footer ── */
    .footer {
      background: var(--verde-oscuro);
      color: rgba(240,234,214,.5);
      text-align: center;
      padding: 20px;
      font-size: .75rem;
      font-family: 'Inter', sans-serif;
    }
    .footer span { color: var(--verde-brillante); }

    @media (max-width: 576px) {
      .hero { padding: 44px 0 40px; }
      .hero h1 { font-size: 1.8rem; }
    }
  </style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar-custom">
  <div class="container d-flex align-items-center justify-content-between">
    <a class="navbar-brand-text" href="index.php">
      <div class="brand-icon"></div>
      SFA<em></em>
    </a>
    <div class="d-flex align-items-center gap-2">
      <span id="nav-total" class="nav-badge">...</span>
      <span class="nav-label d-none d-sm-inline">productos</span>
    </div>
  </div>
</nav>

<!-- HERO -->
<section class="hero">
  <div class="container text-center hero-inner">
    <div class="hero-eyebrow">Catálogo de Envases</div>
    <h1>Super<br><em>Farmacia Aguascalientes</em></h1>
    <p></p>

    <div class="search-wrap">
      <input type="text" id="searchInput" class="form-control"
             placeholder='Busca por nombre, código o descripción…' autocomplete="off"/>
      <button class="btn-search" onclick="doSearch(1)" title="Buscar">
        <i class="bi bi-search"></i>
      </button>
    </div>

    <div class="search-tags">
      <span class="search-tag" onclick="setSearch('Vidrio')">Vidrio</span>
      <span class="search-tag" onclick="setSearch('Aluminio')">Aluminio</span>
      <span class="search-tag" onclick="setSearch('Gotero')">Gotero</span>
      <span class="search-tag" onclick="setSearch('Tarro')">Tarro</span>
      <span class="search-tag" onclick="setSearch('Airless')">Airless</span>
    </div>
  </div>
</section>

<!-- TOOLBAR -->
<div class="toolbar">
  <div class="container d-flex align-items-center justify-content-between flex-wrap gap-2">
    <div class="stats-text" id="statsText">Cargando catálogo…</div>
    <select class="filter-select" id="perPageSelect" onchange="doSearch(1)">
      <option value="20">20 por página</option>
      <option value="40">40 por página</option>
      <option value="60">60 por página</option>
      <option value="100">100 por página</option>
    </select>
  </div>
</div>

<!-- PRODUCTOS -->
<section class="products-section">
  <div class="container">
    <div id="productsGrid" class="row g-3"></div>
    <div class="pagination-wrap d-flex justify-content-center">
      <ul id="pagination" class="pagination flex-wrap gap-1 justify-content-center"></ul>
    </div>
  </div>
</section>

<!-- FOOTER -->
<footer class="footer">
  Enveses &mdash; Catálogo de envases &amp; frascos &nbsp;·&nbsp; <span></span>
</footer>

<!-- LOADING -->
<div class="loading-overlay" id="loadingOverlay" style="display:none">
  <div class="spinner-wrap">
    <div class="spinner-custom"></div>
    <p>Cargando productos…</p>
  </div>
</div>

<!-- MODAL DETALLE -->
<div class="modal fade" id="detailModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0" style="border-radius:var(--radius);overflow:hidden;box-shadow:0 20px 60px rgba(27,67,50,.2)">
      <div class="modal-header modal-header-custom">
        <h5 class="modal-title modal-title-custom" id="modalTitle">–</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body px-4 py-3" id="modalBody" style="background:var(--crema)"></div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
let currentPage  = 1;
let currentQuery = '';
let debounceTimer;
const detailModalBS = new bootstrap.Modal(document.getElementById('detailModal'));

function showLoading(v) {
  document.getElementById('loadingOverlay').style.display = v ? 'flex' : 'none';
}

function escHtml(s) {
  return String(s ?? '').replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;');
}
function escRe(s) {
  return s.replace(/[.*+?^${}()|[\]\\]/g,'\\$&');
}
function highlight(text, query) {
  if (!query) return escHtml(text);
  const re = new RegExp(`(${escRe(query)})`, 'gi');
  return escHtml(text).replace(re, '<mark style="background:#B7E4C7;color:#1B4332;padding:0 2px;border-radius:3px">$1</mark>');
}

function setSearch(term) {
  document.getElementById('searchInput').value = term;
  doSearch(1);
}

function doSearch(page = 1) {
  currentPage  = page;
  currentQuery = document.getElementById('searchInput').value.trim();
  const perPage = document.getElementById('perPageSelect').value;
  const params  = new URLSearchParams({ action:'search', q:currentQuery, page:currentPage, per_page:perPage });

  showLoading(true);
  fetch(`api.php?${params}`)
    .then(r => r.json())
    .then(res => {
      if (!res.success) throw new Error(res.message);
      renderProducts(res.data, res.query);
      renderPagination(res.page, res.total_pages);
      updateStats(res.total, res.page, res.per_page, res.query);
      document.getElementById('nav-total').textContent = res.total.toLocaleString('es-MX');
    })
    .catch(err => {
      document.getElementById('productsGrid').innerHTML =
        `<div class="col-12"><div class="empty-state">
          <div class="empty-icon"><i class="bi bi-exclamation-triangle"></i></div>
          <h4>Error al cargar</h4><p>${escHtml(err.message)}</p>
        </div></div>`;
    })
    .finally(() => showLoading(false));
}

function renderProducts(items, query) {
  const grid = document.getElementById('productsGrid');
  if (!items.length) {
    grid.innerHTML = `<div class="col-12"><div class="empty-state">
      <div class="empty-icon"><i class="bi bi-search"></i></div>
      <h4>Sin resultados</h4>
      <p>No encontramos productos para "<strong>${escHtml(query)}</strong>"</p>
      <button class="btn btn-sm mt-3" style="background:var(--verde-oscuro);color:var(--beige);border-radius:8px;padding:7px 18px;font-family:Inter,sans-serif"
              onclick="clearSearch()">Ver todos los productos</button>
    </div></div>`;
    return;
  }

  grid.innerHTML = items.map(p => {
    const imgArea = p.imagen
      ? `<img src="${escHtml(p.imagen)}" alt="${escHtml(p.nombre)}"
              onerror="this.style.display='none';this.nextElementSibling.style.display='block'">`
      : '';
    const iconStyle = p.imagen ? 'display:none' : '';

    return `
    <div class="col-6 col-sm-4 col-md-3 col-lg-2">
      <div class="product-card" onclick="openDetail(${p.id})" role="button" tabindex="0"
           onkeydown="if(event.key==='Enter')openDetail(${p.id})">
        <div class="card-img-area">
          ${imgArea}
          <i class="bi bi-droplet-half product-icon" style="${iconStyle}"></i>
          <span class="card-code">#${escHtml(p.codigo)}</span>
        </div>
        <div class="card-body-custom">
          <div class="card-title-custom">${highlight(p.nombre, query)}</div>
          <div class="card-desc">${highlight(p.descripcion, query)}</div>
          <div class="dims-row">
            ${p.alto  ? `<span class="dim-badge">↕ ${escHtml(p.alto)}</span>`  : ''}
            ${p.largo ? `<span class="dim-badge">↔ ${escHtml(p.largo)}</span>` : ''}
            ${p.ancho ? `<span class="dim-badge">⇔ ${escHtml(p.ancho)}</span>` : ''}
          </div>
        </div>
      </div>
    </div>`;
  }).join('');
}

function renderPagination(current, total) {
  const ul = document.getElementById('pagination');
  if (total <= 1) { ul.innerHTML = ''; return; }

  const max = 5, half = Math.floor(max/2);
  let start = Math.max(1, current - half);
  let end   = Math.min(total, start + max - 1);
  if (end - start < max - 1) start = Math.max(1, end - max + 1);

  let html = `<li class="page-item ${current===1?'disabled':''}">
    <a class="page-link" href="#" onclick="doSearch(${current-1});return false">‹</a></li>`;
  if (start > 1) { html += pageBtn(1,current); if(start>2) html+='<li class="page-item disabled"><span class="page-link">…</span></li>'; }
  for (let i=start; i<=end; i++) html += pageBtn(i,current);
  if (end < total) { if(end<total-1) html+='<li class="page-item disabled"><span class="page-link">…</span></li>'; html+=pageBtn(total,current); }
  html += `<li class="page-item ${current===total?'disabled':''}">
    <a class="page-link" href="#" onclick="doSearch(${current+1});return false">›</a></li>`;
  ul.innerHTML = html;
}

function pageBtn(n, current) {
  return `<li class="page-item ${n===current?'active':''}">
    <a class="page-link" href="#" onclick="doSearch(${n});return false">${n}</a></li>`;
}

function updateStats(total, page, perPage, query) {
  const start = ((page-1)*perPage)+1;
  const end   = Math.min(page*perPage, total);
  const txt   = query
    ? `Resultados para "<strong>${escHtml(query)}</strong>": <strong>${total.toLocaleString('es-MX')}</strong> productos (${start}–${end})`
    : `Mostrando <strong>${start}–${end}</strong> de <strong>${total.toLocaleString('es-MX')}</strong> productos`;
  document.getElementById('statsText').innerHTML = txt;
}

function openDetail(id) {
  fetch(`api.php?action=get&id=${id}`)
    .then(r => r.json())
    .then(res => {
      if (!res.success || !res.data) return;
      const p = res.data;
      document.getElementById('modalTitle').textContent = `#${p.codigo} — ${p.nombre}`;

      const imgHtml = p.imagen
        ? `<img src="${escHtml(p.imagen)}" alt="${escHtml(p.nombre)}">`
        : `<i class="bi bi-droplet-half"></i>`;

      document.getElementById('modalBody').innerHTML = `
        <div class="detail-img-area">${imgHtml}</div>
        <table class="table table-borderless spec-table mb-0">
          <tbody>
            <tr><td class="spec-label">Código</td><td class="spec-value">#${escHtml(p.codigo)}</td></tr>
            <tr><td class="spec-label">Nombre</td><td class="spec-value">${escHtml(p.nombre)}</td></tr>
            <tr><td class="spec-label">Descripción</td><td class="spec-value" style="font-weight:400">${escHtml(p.descripcion)}</td></tr>
            ${p.alto  ? `<tr><td class="spec-label">Alto</td><td class="spec-value">${escHtml(p.alto)}</td></tr>` : ''}
            ${p.largo ? `<tr><td class="spec-label">Largo</td><td class="spec-value">${escHtml(p.largo)}</td></tr>` : ''}
            ${p.ancho ? `<tr><td class="spec-label">Ancho</td><td class="spec-value">${escHtml(p.ancho)}</td></tr>` : ''}
          </tbody>
        </table>`;
      detailModalBS.show();
    });
}

function clearSearch() {
  document.getElementById('searchInput').value = '';
  doSearch(1);
}

document.getElementById('searchInput').addEventListener('input', () => {
  clearTimeout(debounceTimer);
  debounceTimer = setTimeout(() => doSearch(1), 350);
});
document.getElementById('searchInput').addEventListener('keydown', e => {
  if (e.key === 'Enter') { clearTimeout(debounceTimer); doSearch(1); }
});

doSearch(1);
</script>
</body>
</html>