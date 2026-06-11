<?php
require_once __DIR__ . '/auth.php';
requireLogin();
$admin = currentAdmin();
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Admin — Enveses</title>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700;800&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet"/>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"/>
  <style>
    :root {
      --verde-oscuro:  #1B4332;
      --verde-medio:   #2D6A4F;
      --verde-brillante: #52B788;
      --verde-claro:   #B7E4C7;
      --beige:         #F0EAD6;
      --beige-oscuro:  #E0D5BE;
      --crema:         #FAF7F0;
      --texto:         #1B2B1F;
      --muted:         #6B8F71;
      --blanco:        #FFFFFF;
      --rojo:          #C0392B;
      --radius:        10px;
      --shadow:        0 2px 16px rgba(27,67,50,.10);
      --shadow-hover:  0 8px 32px rgba(27,67,50,.18);
    }
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    body {
      font-family: 'Inter', sans-serif;
      background: var(--crema);
      color: var(--texto);
      min-height: 100vh;
    }

    /* ── Sidebar ── */
    .sidebar {
      position: fixed;
      top: 0; left: 0; bottom: 0;
      width: 250px;
      background: var(--verde-oscuro);
      display: flex;
      flex-direction: column;
      z-index: 200;
      box-shadow: 4px 0 24px rgba(27,67,50,.18);
    }

    .sidebar-logo {
      padding: 28px 24px 22px;
      border-bottom: 1px solid rgba(255,255,255,.1);
    }
    .logo-mortar {
      font-size: 2rem;
      margin-bottom: 8px;
      display: block;
    }
    .sidebar-logo h2 {
      font-family: 'Playfair Display', serif;
      font-size: 1.3rem;
      color: var(--beige);
      letter-spacing: .5px;
      line-height: 1.2;
    }
    .sidebar-logo span {
      font-size: .65rem;
      color: var(--verde-brillante);
      letter-spacing: 3px;
      text-transform: uppercase;
      display: block;
      margin-top: 4px;
      font-family: 'Inter', sans-serif;
      font-weight: 500;
    }

    .sidebar-nav { flex: 1; padding: 20px 14px; }
    .nav-item {
      display: flex;
      align-items: center;
      gap: 10px;
      padding: 11px 14px;
      border-radius: 8px;
      color: rgba(240,234,214,.6);
      text-decoration: none;
      font-size: .88rem;
      font-weight: 500;
      transition: all .2s;
      margin-bottom: 4px;
      cursor: pointer;
      border: none;
      background: none;
      width: 100%;
      text-align: left;
    }
    .nav-item:hover, .nav-item.active {
      background: rgba(82,183,136,.15);
      color: var(--verde-brillante);
    }
    .nav-item i { font-size: 1rem; width: 18px; }

    .sidebar-footer {
      padding: 16px 14px;
      border-top: 1px solid rgba(255,255,255,.1);
    }
    .admin-info {
      display: flex;
      align-items: center;
      gap: 10px;
      padding: 10px 12px;
      background: rgba(255,255,255,.06);
      border-radius: 8px;
      margin-bottom: 8px;
    }
    .admin-avatar {
      width: 34px; height: 34px;
      background: var(--verde-brillante);
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      font-family: 'Playfair Display', serif;
      font-size: .95rem;
      color: var(--verde-oscuro);
      font-weight: 700;
      flex-shrink: 0;
    }
    .admin-name { font-size: .82rem; font-weight: 600; color: var(--beige); }
    .admin-role { font-size: .62rem; color: var(--verde-brillante); letter-spacing: 1.5px; text-transform: uppercase; }

    /* ── Main ── */
    .main { margin-left: 250px; min-height: 100vh; }

    .topbar {
      background: var(--blanco);
      border-bottom: 1px solid var(--beige-oscuro);
      padding: 16px 32px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      position: sticky;
      top: 0;
      z-index: 100;
      box-shadow: 0 2px 8px rgba(27,67,50,.06);
    }
    .topbar h1 {
      font-family: 'Playfair Display', serif;
      font-size: 1.4rem;
      color: var(--verde-oscuro);
      font-weight: 700;
    }
    .topbar-date {
      font-size: .78rem;
      color: var(--muted);
      background: var(--crema);
      padding: 5px 12px;
      border-radius: 20px;
      border: 1px solid var(--beige-oscuro);
    }

    /* ── Stats ── */
    .stats-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
      gap: 16px;
      padding: 24px 32px 0;
    }
    .stat-card {
      background: var(--blanco);
      border: 1px solid var(--beige-oscuro);
      border-radius: var(--radius);
      padding: 20px;
      position: relative;
      overflow: hidden;
      box-shadow: var(--shadow);
      transition: transform .2s, box-shadow .2s;
    }
    .stat-card:hover {
      transform: translateY(-2px);
      box-shadow: var(--shadow-hover);
    }
    .stat-card::before {
      content: '';
      position: absolute;
      top: 0; left: 0; right: 0;
      height: 3px;
      background: var(--verde-brillante);
    }
    .stat-card.alt::before { background: var(--verde-oscuro); }
    .stat-card.warn::before { background: var(--beige-oscuro); }

    .stat-icon {
      font-size: 1.3rem;
      color: var(--verde-medio);
      margin-bottom: 10px;
    }
    .stat-num {
      font-family: 'Playfair Display', serif;
      font-size: 2rem;
      color: var(--verde-oscuro);
      line-height: 1;
      margin-bottom: 4px;
    }
    .stat-label {
      font-size: .68rem;
      color: var(--muted);
      letter-spacing: 1.5px;
      text-transform: uppercase;
      font-weight: 500;
    }

    /* ── Contenido ── */
    .content-area { padding: 24px 32px 60px; }

    .toolbar-row {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 12px;
      margin-bottom: 16px;
      flex-wrap: wrap;
    }

    .search-box { position: relative; flex: 1; min-width: 200px; max-width: 360px; }
    .search-box i {
      position: absolute;
      left: 12px; top: 50%;
      transform: translateY(-50%);
      color: var(--muted);
    }
    .search-input {
      width: 100%;
      background: var(--blanco);
      border: 1px solid var(--beige-oscuro);
      border-radius: 8px;
      padding: 9px 12px 9px 36px;
      color: var(--texto);
      font-family: 'Inter', sans-serif;
      font-size: .88rem;
      outline: none;
      transition: border-color .2s, box-shadow .2s;
    }
    .search-input:focus {
      border-color: var(--verde-brillante);
      box-shadow: 0 0 0 3px rgba(82,183,136,.15);
    }
    .search-input::placeholder { color: #aab5aa; }

    .btn-add {
      background: var(--verde-oscuro);
      border: none;
      border-radius: 8px;
      padding: 9px 18px;
      color: var(--beige);
      font-family: 'Inter', sans-serif;
      font-weight: 600;
      font-size: .88rem;
      cursor: pointer;
      display: flex;
      align-items: center;
      gap: 6px;
      transition: background .2s, transform .1s, box-shadow .2s;
    }
    .btn-add:hover {
      background: var(--verde-medio);
      transform: translateY(-1px);
      box-shadow: 0 4px 14px rgba(27,67,50,.25);
    }

    /* ── Tabla ── */
    .table-wrap {
      background: var(--blanco);
      border: 1px solid var(--beige-oscuro);
      border-radius: var(--radius);
      overflow: hidden;
      box-shadow: var(--shadow);
    }
    table { width: 100%; border-collapse: collapse; }
    thead tr { background: var(--beige); border-bottom: 1px solid var(--beige-oscuro); }
    th {
      padding: 12px 14px;
      font-size: .63rem;
      font-weight: 600;
      letter-spacing: 2px;
      text-transform: uppercase;
      color: var(--verde-oscuro);
      text-align: left;
    }
    td {
      padding: 12px 14px;
      border-bottom: 1px solid var(--beige);
      font-size: .88rem;
      vertical-align: middle;
    }
    tr:last-child td { border-bottom: none; }
    tr:hover td { background: #F8FBF9; }

    .code-badge {
      background: rgba(27,67,50,.08);
      color: var(--verde-oscuro);
      font-family: monospace;
      font-size: .78rem;
      padding: 3px 8px;
      border-radius: 5px;
      font-weight: 700;
    }
    .img-thumb {
      width: 44px; height: 44px;
      border-radius: 8px;
      object-fit: cover;
      border: 1px solid var(--beige-oscuro);
    }
    .img-placeholder {
      width: 44px; height: 44px;
      border-radius: 8px;
      background: var(--beige);
      border: 1px dashed var(--beige-oscuro);
      display: flex;
      align-items: center;
      justify-content: center;
      color: var(--muted);
      font-size: .8rem;
    }

    .btn-action {
      border: none;
      border-radius: 6px;
      padding: 5px 10px;
      font-size: .78rem;
      cursor: pointer;
      font-family: 'Inter', sans-serif;
      font-weight: 500;
      transition: opacity .2s, transform .1s;
      display: inline-flex;
      align-items: center;
      gap: 4px;
    }
    .btn-action:hover { opacity: .85; transform: translateY(-1px); }
    .btn-edit   { background: rgba(27,67,50,.08);  color: var(--verde-oscuro); }
    .btn-delete { background: rgba(192,57,43,.08); color: var(--rojo); }

    /* ── Paginación ── */
    .pag-row {
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 14px 16px;
      border-top: 1px solid var(--beige);
      font-size: .78rem;
      color: var(--muted);
    }
    .pag-btns { display: flex; gap: 5px; }
    .pag-btn {
      background: var(--blanco);
      border: 1px solid var(--beige-oscuro);
      color: var(--texto);
      border-radius: 6px;
      padding: 5px 10px;
      cursor: pointer;
      font-size: .78rem;
      font-family: 'Inter', sans-serif;
      transition: all .2s;
    }
    .pag-btn:hover { border-color: var(--verde-brillante); color: var(--verde-oscuro); }
    .pag-btn.active {
      background: var(--verde-oscuro);
      border-color: var(--verde-oscuro);
      color: var(--beige);
    }
    .pag-btn:disabled { opacity: .3; cursor: default; }

    /* ── Modal ── */
    .modal-overlay {
      position: fixed;
      inset: 0;
      background: rgba(27,67,50,.5);
      backdrop-filter: blur(4px);
      z-index: 1000;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 20px;
      opacity: 0;
      pointer-events: none;
      transition: opacity .25s;
    }
    .modal-overlay.open { opacity: 1; pointer-events: auto; }

    .modal-box {
      background: var(--blanco);
      border-radius: 14px;
      width: 100%;
      max-width: 560px;
      max-height: 90vh;
      overflow-y: auto;
      transform: translateY(20px);
      transition: transform .25s;
      box-shadow: 0 20px 60px rgba(27,67,50,.25);
    }
    .modal-overlay.open .modal-box { transform: translateY(0); }

    .modal-header {
      padding: 20px 24px 16px;
      border-bottom: 1px solid var(--beige);
      display: flex;
      align-items: center;
      justify-content: space-between;
      background: var(--verde-oscuro);
      border-radius: 14px 14px 0 0;
      position: sticky;
      top: 0;
      z-index: 1;
    }
    .modal-header h3 {
      font-family: 'Playfair Display', serif;
      font-size: 1.1rem;
      color: var(--beige);
      font-weight: 700;
    }
    .modal-close {
      background: rgba(255,255,255,.1);
      border: none;
      color: var(--beige);
      font-size: 1rem;
      cursor: pointer;
      padding: 6px 8px;
      border-radius: 6px;
      transition: background .2s;
    }
    .modal-close:hover { background: rgba(255,255,255,.2); }

    .modal-body { padding: 22px 24px; }

    .form-row { display: flex; gap: 14px; }
    .form-row .fgroup { flex: 1; }
    .fgroup { margin-bottom: 16px; }
    .flabel {
      display: block;
      font-size: .65rem;
      font-weight: 600;
      letter-spacing: 2px;
      text-transform: uppercase;
      color: var(--muted);
      margin-bottom: 6px;
    }
    .finput, .ftextarea {
      width: 100%;
      background: var(--crema);
      border: 1px solid var(--beige-oscuro);
      border-radius: 8px;
      padding: 10px 12px;
      color: var(--texto);
      font-family: 'Inter', sans-serif;
      font-size: .9rem;
      outline: none;
      transition: border-color .2s, box-shadow .2s;
    }
    .finput:focus, .ftextarea:focus {
      border-color: var(--verde-brillante);
      box-shadow: 0 0 0 3px rgba(82,183,136,.15);
      background: var(--blanco);
    }
    .ftextarea { resize: vertical; min-height: 70px; }

    .img-upload-zone {
      border: 2px dashed var(--beige-oscuro);
      border-radius: 10px;
      padding: 24px;
      text-align: center;
      cursor: pointer;
      transition: border-color .2s, background .2s;
      position: relative;
      background: var(--crema);
    }
    .img-upload-zone:hover {
      border-color: var(--verde-brillante);
      background: rgba(82,183,136,.04);
    }
    .img-upload-zone input[type=file] {
      position: absolute;
      inset: 0;
      opacity: 0;
      cursor: pointer;
      width: 100%;
      height: 100%;
    }
    .img-upload-zone .preview-img {
      width: 100%;
      max-height: 180px;
      object-fit: contain;
      border-radius: 8px;
      margin-bottom: 8px;
    }
    .img-upload-icon { font-size: 1.8rem; color: var(--muted); margin-bottom: 8px; }
    .img-upload-text { font-size: .78rem; color: var(--muted); }
    .btn-remove-img {
      background: rgba(192,57,43,.08);
      border: 1px solid rgba(192,57,43,.15);
      color: var(--rojo);
      border-radius: 6px;
      padding: 4px 10px;
      font-size: .75rem;
      cursor: pointer;
      margin-top: 8px;
      display: inline-block;
      font-family: 'Inter', sans-serif;
    }

    .modal-footer {
      padding: 16px 24px 20px;
      border-top: 1px solid var(--beige);
      display: flex;
      justify-content: flex-end;
      gap: 10px;
      background: var(--crema);
      border-radius: 0 0 14px 14px;
    }
    .btn-cancel {
      background: var(--blanco);
      border: 1px solid var(--beige-oscuro);
      color: var(--muted);
      border-radius: 8px;
      padding: 9px 18px;
      font-family: 'Inter', sans-serif;
      font-weight: 500;
      font-size: .88rem;
      cursor: pointer;
      transition: all .2s;
    }
    .btn-cancel:hover { border-color: var(--muted); color: var(--texto); }
    .btn-save {
      background: var(--verde-oscuro);
      border: none;
      border-radius: 8px;
      padding: 9px 22px;
      color: var(--beige);
      font-family: 'Inter', sans-serif;
      font-weight: 600;
      font-size: .88rem;
      cursor: pointer;
      transition: background .2s, box-shadow .2s;
    }
    .btn-save:hover {
      background: var(--verde-medio);
      box-shadow: 0 4px 14px rgba(27,67,50,.25);
    }

    /* ── Toast ── */
    .toast-wrap {
      position: fixed;
      bottom: 28px; right: 28px;
      z-index: 9999;
      display: flex;
      flex-direction: column;
      gap: 8px;
    }
    .toast {
      background: var(--blanco);
      border: 1px solid var(--beige-oscuro);
      border-radius: 10px;
      padding: 12px 18px;
      display: flex;
      align-items: center;
      gap: 10px;
      font-size: .85rem;
      box-shadow: var(--shadow-hover);
      animation: slideIn .3s ease;
      min-width: 240px;
      font-family: 'Inter', sans-serif;
    }
    .toast.ok  { border-left: 3px solid var(--verde-brillante); }
    .toast.err { border-left: 3px solid var(--rojo); }
    .toast.ok i  { color: var(--verde-brillante); }
    .toast.err i { color: var(--rojo); }
    @keyframes slideIn { from { transform: translateX(100%); opacity: 0; } to { transform: translateX(0); opacity: 1; } }

    /* ── Loading ── */
    .loading-row td { text-align: center; padding: 60px; color: var(--muted); }
    .spinner {
      display: inline-block;
      width: 28px; height: 28px;
      border: 3px solid var(--beige-oscuro);
      border-top-color: var(--verde-brillante);
      border-radius: 50%;
      animation: spin .7s linear infinite;
    }
    @keyframes spin { to { transform: rotate(360deg); } }

    /* ── Confirm ── */
    .confirm-box { max-width: 380px; text-align: center; }
    .confirm-icon { font-size: 2.5rem; color: var(--rojo); margin-bottom: 12px; }
    .btn-confirm-del {
      background: var(--rojo);
      border: none;
      border-radius: 8px;
      padding: 9px 22px;
      color: #fff;
      font-family: 'Inter', sans-serif;
      font-weight: 600;
      cursor: pointer;
      transition: opacity .2s;
    }
    .btn-confirm-del:hover { opacity: .85; }

    @media (max-width: 768px) {
      .sidebar { transform: translateX(-100%); }
      .main { margin-left: 0; }
      .form-row { flex-direction: column; }
      .stats-grid { padding: 16px; }
      .content-area { padding: 16px; }
    }
  </style>
</head>
<body>

<!-- SIDEBAR -->
<aside class="sidebar">
  <div class="sidebar-logo">
    <span class="logo-mortar">🌿</span>
    <h2>Enveses</h2>
    <span>Panel Administrativo</span>
  </div>

  <nav class="sidebar-nav">
    <button class="nav-item active">
      <i class="bi bi-grid-3x3-gap"></i> Productos
    </button>
    <a class="nav-item" href="../index.php" target="_blank">
      <i class="bi bi-eye"></i> Ver Catálogo
    </a>
  </nav>

  <div class="sidebar-footer">
    <div class="admin-info">
      <div class="admin-avatar"><?= strtoupper(substr($admin['nombre'], 0, 1)) ?></div>
      <div>
        <div class="admin-name"><?= htmlspecialchars($admin['nombre']) ?></div>
        <div class="admin-role">Administrador</div>
      </div>
    </div>
    <a href="logout.php" class="nav-item" style="color:#e57373">
      <i class="bi bi-box-arrow-right"></i> Cerrar sesión
    </a>
  </div>
</aside>

<!-- MAIN -->
<main class="main">
  <div class="topbar">
    <h1>Gestión de Productos</h1>
    <div class="topbar-date">
      <i class="bi bi-calendar3 me-1"></i><?= date('d/m/Y') ?>
    </div>
  </div>

  <!-- Stats -->
  <div class="stats-grid">
    <div class="stat-card">
      <div class="stat-icon"><i class="bi bi-box-seam"></i></div>
      <div class="stat-num" id="sTotal">–</div>
      <div class="stat-label">Total productos</div>
    </div>
    <div class="stat-card">
      <div class="stat-icon"><i class="bi bi-image"></i></div>
      <div class="stat-num" id="sConImg">–</div>
      <div class="stat-label">Con imagen</div>
    </div>
    <div class="stat-card warn">
      <div class="stat-icon"><i class="bi bi-image" style="opacity:.4"></i></div>
      <div class="stat-num" id="sSinImg">–</div>
      <div class="stat-label">Sin imagen</div>
    </div>
    <div class="stat-card alt">
      <div class="stat-icon"><i class="bi bi-tag"></i></div>
      <div class="stat-num" id="sCat">–</div>
      <div class="stat-label">Categorías</div>
    </div>
    <div class="stat-card">
      <div class="stat-icon"><i class="bi bi-currency-dollar"></i></div>
      <div class="stat-num" id="sPrice">–</div>
      <div class="stat-label">Con precio</div>
    </div>
  </div>

  <!-- Tabla -->
  <div class="content-area">
    <div class="toolbar-row">
      <div class="search-box">
        <i class="bi bi-search"></i>
        <input type="text" id="searchAdmin" class="search-input" placeholder="Buscar producto…"/>
      </div>
      <button class="btn-add" onclick="openModal()">
        <i class="bi bi-plus-lg"></i> Nuevo producto
      </button>
    </div>

    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>Imagen</th>
            <th>Código</th>
            <th>Nombre</th>
            <th>Dimensiones</th>
            <th>Acciones</th>
          </tr>
        </thead>
        <tbody id="tableBody">
          <tr class="loading-row"><td colspan="7"><div class="spinner"></div></td></tr>
        </tbody>
      </table>
      <div class="pag-row">
        <span id="pagInfo">–</span>
        <div class="pag-btns" id="pagBtns"></div>
      </div>
    </div>
  </div>
</main>

<!-- MODAL PRODUCTO -->
<div class="modal-overlay" id="modalOverlay" onclick="closeModalOutside(event)">
  <div class="modal-box">
    <div class="modal-header">
      <h3 id="modalTitle">Nuevo Producto</h3>
      <button class="modal-close" onclick="closeModal()"><i class="bi bi-x-lg"></i></button>
    </div>
    <div class="modal-body">
      <form id="productForm" enctype="multipart/form-data">
        <input type="hidden" id="fId" name="id"/>

        <div class="form-row">
          <div class="fgroup">
            <label class="flabel">Código *</label>
            <input type="text" id="fCodigo" name="codigo" class="finput" placeholder="001" required/>
          </div>
          <div class="fgroup" style="flex:2">
            <label class="flabel">Nombre *</label>
            <input type="text" id="fNombre" name="nombre" class="finput" placeholder="Alcoholera" required/>
          </div>
        </div>

        <div class="fgroup">
          <label class="flabel">Descripción</label>
          <textarea id="fDesc" name="descripcion" class="ftextarea" placeholder="Descripción completa del producto…"></textarea>
        </div>

        <div class="form-row">
          <div class="fgroup">
            <label class="flabel">Alto</label>
            <input type="text" id="fAlto" name="alto" class="finput" placeholder="22.7cm"/>
          </div>
          <div class="fgroup">
            <label class="flabel">Largo</label>
            <input type="text" id="fLargo" name="largo" class="finput" placeholder="8cm"/>
          </div>
          <div class="fgroup">
            <label class="flabel">Ancho</label>
            <input type="text" id="fAncho" name="ancho" class="finput" placeholder="8cm"/>
          </div>
        </div>


        <div class="fgroup">
          <label class="flabel">Imagen</label>
          <div class="img-upload-zone" id="uploadZone">
            <input type="file" name="imagen" id="fImagen" accept="image/jpeg,image/png,image/webp" onchange="previewImage(this)"/>
            <div id="uploadPlaceholder">
              <div class="img-upload-icon"><i class="bi bi-cloud-upload"></i></div>
              <div class="img-upload-text">Clic o arrastra una imagen aquí<br><small>JPG, PNG, WEBP — máx 5MB</small></div>
            </div>
            <img id="imgPreview" class="preview-img" style="display:none" src="" alt=""/>
          </div>
          <input type="hidden" id="fRemoveImg" name="remove_image" value="0"/>
          <button type="button" id="btnRemoveImg" class="btn-remove-img" style="display:none" onclick="removeImage()">
            <i class="bi bi-trash"></i> Quitar imagen
          </button>
        </div>
      </form>
    </div>
    <div class="modal-footer">
      <button class="btn-cancel" onclick="closeModal()">Cancelar</button>
      <button class="btn-save" onclick="saveProduct()">
        <i class="bi bi-check-lg"></i> Guardar
      </button>
    </div>
  </div>
</div>

<!-- MODAL CONFIRMAR -->
<div class="modal-overlay" id="confirmOverlay" onclick="closeConfirmOutside(event)">
  <div class="modal-box confirm-box">
    <div class="modal-body" style="padding:32px 24px;text-align:center">
      <div class="confirm-icon"><i class="bi bi-trash3"></i></div>
      <h4 style="font-family:'Playfair Display',serif;color:var(--verde-oscuro);margin-bottom:8px">¿Eliminar producto?</h4>
      <p style="color:var(--muted);font-size:.88rem" id="confirmMsg">Esta acción no se puede deshacer.</p>
    </div>
    <div class="modal-footer" style="justify-content:center">
      <button class="btn-cancel" onclick="closeConfirm()">Cancelar</button>
      <button class="btn-confirm-del" id="btnConfirmDel"><i class="bi bi-trash"></i> Sí, eliminar</button>
    </div>
  </div>
</div>

<div class="toast-wrap" id="toastWrap"></div>

<script>
let currentPage = 1;
let searchTimer;

loadStats();
loadProducts(1);

function loadStats() {
  fetch('api_admin.php?action=stats')
    .then(r => r.json())
    .then(d => {
      if (!d.success) return;
      document.getElementById('sTotal').textContent  = d.total.toLocaleString('es-MX');
      document.getElementById('sConImg').textContent = d.con_imagen;
      document.getElementById('sSinImg').textContent = d.sin_imagen;
      document.getElementById('sCat').textContent    = d.categorias;
      document.getElementById('sPrice').textContent  = d.con_precio;
    });
}

function loadProducts(page = 1) {
  currentPage = page;
  const q = document.getElementById('searchAdmin').value.trim();
  document.getElementById('tableBody').innerHTML =
    '<tr class="loading-row"><td colspan="7"><div class="spinner"></div></td></tr>';

  fetch(`api_admin.php?action=list&page=${page}&q=${encodeURIComponent(q)}`)
    .then(r => r.json())
    .then(res => {
      if (!res.success) throw new Error(res.message);
      renderTable(res.data);
      renderPagination(res.page, res.total_pages, res.total);
    })
    .catch(e => {
      document.getElementById('tableBody').innerHTML =
        `<tr><td colspan="7" style="text-align:center;padding:40px;color:var(--rojo)">Error: ${esc(e.message)}</td></tr>`;
    });
}

function renderTable(items) {
  if (!items.length) {
    document.getElementById('tableBody').innerHTML =
      '<tr><td colspan="7" style="text-align:center;padding:60px;color:var(--muted)"><i class="bi bi-inbox" style="font-size:2rem;display:block;margin-bottom:8px"></i>Sin productos</td></tr>';
    return;
  }
  document.getElementById('tableBody').innerHTML = items.map(p => {
    const imgHtml = p.imagen
      ? `<img src="../${esc(p.imagen)}" class="img-thumb" alt=""/>`
      : `<div class="img-placeholder"><i class="bi bi-image"></i></div>`;
    const dims = [p.alto, p.largo, p.ancho].filter(Boolean).join(' × ');
    return `<tr>
      <td>${imgHtml}</td>
      <td><span class="code-badge">#${esc(p.codigo)}</span></td>
      <td style="max-width:200px">
        <div style="font-weight:600;color:var(--verde-oscuro)">${esc(p.nombre)}</div>
        <div style="font-size:.73rem;color:var(--muted);overflow:hidden;text-overflow:ellipsis;white-space:nowrap;max-width:200px">${esc(p.descripcion)}</div>
      </td>
      <td style="font-size:.8rem;color:var(--muted)">${esc(dims)||'—'}</td>
      <td style="font-weight:600;color:var(--verde-medio)">${p.precio?'$'+parseFloat(p.precio).toFixed(2):'<span style="color:var(--muted);font-weight:400">—</span>'}</td>
      <td>${p.stock}</td>
      <td>
        <div style="display:flex;gap:5px">
          <button class="btn-action btn-edit" onclick="openModal(${p.id})"><i class="bi bi-pencil"></i> Editar</button>
          <button class="btn-action btn-delete" onclick="confirmDelete(${p.id},'${esc(p.nombre)}')"><i class="bi bi-trash"></i></button>
        </div>
      </td>
    </tr>`;
  }).join('');
}

function renderPagination(page, total, totalItems) {
  const start = ((page-1)*15)+1, end = Math.min(page*15, totalItems);
  document.getElementById('pagInfo').textContent = `Mostrando ${start}–${end} de ${totalItems}`;
  let html = `<button class="pag-btn" onclick="loadProducts(${page-1})" ${page===1?'disabled':''}>‹</button>`;
  let s = Math.max(1,page-3), e = Math.min(total,s+6);
  if(e-s<6) s=Math.max(1,e-6);
  for(let i=s;i<=e;i++) html+=`<button class="pag-btn ${i===page?'active':''}" onclick="loadProducts(${i})">${i}</button>`;
  html+=`<button class="pag-btn" onclick="loadProducts(${page+1})" ${page===total?'disabled':''}>›</button>`;
  document.getElementById('pagBtns').innerHTML = html;
}

function openModal(id=null) {
  document.getElementById('productForm').reset();
  document.getElementById('fId').value='';
  document.getElementById('fRemoveImg').value='0';
  document.getElementById('imgPreview').style.display='none';
  document.getElementById('uploadPlaceholder').style.display='block';
  document.getElementById('btnRemoveImg').style.display='none';

  if(id) {
    document.getElementById('modalTitle').textContent='Editar Producto';
    fetch(`api_admin.php?action=get&id=${id}`)
      .then(r=>r.json())
      .then(res=>{
        if(!res.success) return;
        const p=res.data;
        document.getElementById('fId').value=p.id;
        document.getElementById('fCodigo').value=p.codigo;
        document.getElementById('fNombre').value=p.nombre;
        document.getElementById('fDesc').value=p.descripcion;
        document.getElementById('fAlto').value=p.alto;
        document.getElementById('fLargo').value=p.largo;
        document.getElementById('fAncho').value=p.ancho;
        if(p.imagen){
          document.getElementById('imgPreview').src='../'+p.imagen;
          document.getElementById('imgPreview').style.display='block';
          document.getElementById('uploadPlaceholder').style.display='none';
          document.getElementById('btnRemoveImg').style.display='inline-block';
        }
      });
  } else {
    document.getElementById('modalTitle').textContent='Nuevo Producto';
  }
  document.getElementById('modalOverlay').classList.add('open');
}

function closeModal(){ document.getElementById('modalOverlay').classList.remove('open'); }
function closeModalOutside(e){ if(e.target===document.getElementById('modalOverlay')) closeModal(); }

function saveProduct(){
  const fd=new FormData(document.getElementById('productForm'));
  const id=document.getElementById('fId').value;
  fd.set('action', id?'update':'create');
  fetch('api_admin.php',{method:'POST',body:fd})
    .then(r=>r.json())
    .then(res=>{
      if(res.success){ toast(res.message,'ok'); closeModal(); loadProducts(currentPage); loadStats(); }
      else toast(res.message,'err');
    }).catch(()=>toast('Error al guardar','err'));
}

function previewImage(input){
  if(input.files&&input.files[0]){
    const reader=new FileReader();
    reader.onload=e=>{
      document.getElementById('imgPreview').src=e.target.result;
      document.getElementById('imgPreview').style.display='block';
      document.getElementById('uploadPlaceholder').style.display='none';
      document.getElementById('btnRemoveImg').style.display='inline-block';
    };
    reader.readAsDataURL(input.files[0]);
  }
}

function removeImage(){
  document.getElementById('fImagen').value='';
  document.getElementById('imgPreview').style.display='none';
  document.getElementById('uploadPlaceholder').style.display='block';
  document.getElementById('btnRemoveImg').style.display='none';
  document.getElementById('fRemoveImg').value='1';
}

function confirmDelete(id,nombre){
  document.getElementById('confirmMsg').textContent=`¿Eliminar "${nombre}"? Esta acción no se puede deshacer.`;
  document.getElementById('btnConfirmDel').onclick=()=>deleteProduct(id);
  document.getElementById('confirmOverlay').classList.add('open');
}
function closeConfirm(){ document.getElementById('confirmOverlay').classList.remove('open'); }
function closeConfirmOutside(e){ if(e.target===document.getElementById('confirmOverlay')) closeConfirm(); }

function deleteProduct(id){
  const fd=new FormData(); fd.set('action','delete'); fd.set('id',id);
  fetch('api_admin.php',{method:'POST',body:fd})
    .then(r=>r.json())
    .then(res=>{ closeConfirm(); if(res.success){toast('Producto eliminado','ok');loadProducts(currentPage);loadStats();}else toast(res.message,'err'); });
}

function toast(msg,type='ok'){
  const wrap=document.getElementById('toastWrap');
  const div=document.createElement('div');
  div.className=`toast ${type}`;
  div.innerHTML=`<i class="bi bi-${type==='ok'?'check-circle':'exclamation-triangle'}"></i> ${esc(msg)}`;
  wrap.appendChild(div);
  setTimeout(()=>div.remove(),3500);
}

document.getElementById('searchAdmin').addEventListener('input',()=>{
  clearTimeout(searchTimer);
  searchTimer=setTimeout(()=>loadProducts(1),350);
});

function esc(s){
  return String(s??'').replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
}
</script>
</body>
</html>