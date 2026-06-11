<?php
// admin/login.php
session_start();
require_once __DIR__ . '/../config.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario  = trim($_POST['usuario'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($usuario && $password) {
        try {
            $pdo  = getDB();
            $stmt = $pdo->prepare("SELECT * FROM admins WHERE usuario = ? AND activo = 1");
            $stmt->execute([$usuario]);
            $admin = $stmt->fetch();

            if ($admin && password_verify($password, $admin['password'])) {
                $_SESSION['admin_id']      = $admin['id'];
                $_SESSION['admin_nombre']  = $admin['nombre'];
                $_SESSION['admin_usuario'] = $admin['usuario'];
                header('Location: index.php');
                exit;
            } else {
                $error = 'Usuario o contraseña incorrectos';
            }
        } catch (Exception $e) {
            $error = 'Error de conexión a la base de datos';
        }
    } else {
        $error = 'Completa todos los campos';
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Acceso Admin — Enveses</title>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700;800&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet"/>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"/>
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
    }

    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    body {
      font-family: 'Inter', sans-serif;
      min-height: 100vh;
      display: grid;
      grid-template-columns: 1fr 1fr;
    }

    /* ── Panel izquierdo — decorativo ── */
    .left-panel {
      background: var(--verde-oscuro);
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      padding: 60px 48px;
      position: relative;
      overflow: hidden;
    }

    /* Patrón de ondas de fondo */
    .left-panel::before {
      content: '';
      position: absolute;
      inset: 0;
      background-image: repeating-linear-gradient(
        0deg,
        transparent,
        transparent 38px,
        rgba(255,255,255,.03) 38px,
        rgba(255,255,255,.03) 40px
      ),
      repeating-linear-gradient(
        90deg,
        transparent,
        transparent 38px,
        rgba(255,255,255,.03) 38px,
        rgba(255,255,255,.03) 40px
      );
    }

    /* Círculo decorativo */
    .left-panel::after {
      content: '';
      position: absolute;
      bottom: -120px;
      right: -120px;
      width: 400px;
      height: 400px;
      background: radial-gradient(circle, rgba(82,183,136,.18) 0%, transparent 70%);
      pointer-events: none;
    }

    .left-content { position: relative; z-index: 1; text-align: center; }

    .mortar-icon {
      font-size: 5rem;
      margin-bottom: 28px;
      display: block;
      filter: drop-shadow(0 8px 24px rgba(0,0,0,.3));
    }

    .left-content h1 {
      font-family: 'Playfair Display', serif;
      font-size: 2.4rem;
      color: var(--beige);
      line-height: 1.15;
      margin-bottom: 12px;
      font-weight: 800;
    }
    .left-content h1 em {
      font-style: normal;
      color: var(--verde-brillante);
    }

    .left-content p {
      color: rgba(240,234,214,.6);
      font-size: .9rem;
      line-height: 1.6;
      max-width: 280px;
      margin: 0 auto 32px;
    }

    .years-badge {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      background: rgba(82,183,136,.15);
      border: 1px solid rgba(82,183,136,.3);
      border-radius: 30px;
      padding: 8px 20px;
      color: var(--verde-brillante);
      font-size: .78rem;
      font-weight: 600;
      letter-spacing: 1px;
    }

    .divider-dots {
      display: flex;
      gap: 6px;
      justify-content: center;
      margin-top: 40px;
    }
    .divider-dots span {
      width: 6px; height: 6px;
      border-radius: 50%;
      background: rgba(255,255,255,.15);
    }
    .divider-dots span:nth-child(2) {
      background: var(--verde-brillante);
      width: 20px;
      border-radius: 3px;
    }

    /* ── Panel derecho — formulario ── */
    .right-panel {
      background: var(--crema);
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      padding: 60px 48px;
    }

    .login-wrap { width: 100%; max-width: 380px; }

    .login-eyebrow {
      font-size: .65rem;
      font-weight: 600;
      letter-spacing: 3px;
      text-transform: uppercase;
      color: var(--verde-brillante);
      margin-bottom: 8px;
    }

    .login-title {
      font-family: 'Playfair Display', serif;
      font-size: 1.9rem;
      color: var(--verde-oscuro);
      font-weight: 700;
      margin-bottom: 6px;
      line-height: 1.2;
    }

    .login-sub {
      font-size: .82rem;
      color: var(--muted);
      margin-bottom: 36px;
    }

    .alert-error {
      background: rgba(192,57,43,.06);
      border: 1px solid rgba(192,57,43,.2);
      border-left: 3px solid #C0392B;
      color: #922B21;
      border-radius: 8px;
      padding: 11px 14px;
      font-size: .83rem;
      margin-bottom: 20px;
      display: flex;
      align-items: center;
      gap: 8px;
    }

    .field-group { margin-bottom: 18px; }

    .field-label {
      display: block;
      font-size: .65rem;
      font-weight: 600;
      letter-spacing: 2px;
      text-transform: uppercase;
      color: var(--muted);
      margin-bottom: 7px;
    }

    .field-wrap { position: relative; }
    .field-wrap i {
      position: absolute;
      left: 13px;
      top: 50%;
      transform: translateY(-50%);
      color: var(--muted);
      font-size: .95rem;
      pointer-events: none;
    }

    .field-input {
      width: 100%;
      background: var(--blanco);
      border: 1px solid var(--beige-oscuro);
      border-radius: 10px;
      padding: 12px 13px 12px 40px;
      color: var(--texto);
      font-family: 'Inter', sans-serif;
      font-size: .9rem;
      font-weight: 500;
      transition: border-color .2s, box-shadow .2s;
      outline: none;
    }
    .field-input:focus {
      border-color: var(--verde-brillante);
      box-shadow: 0 0 0 3px rgba(82,183,136,.15);
    }
    .field-input::placeholder { color: #bdc8bd; font-weight: 400; }

    .btn-login {
      width: 100%;
      background: var(--verde-oscuro);
      border: none;
      border-radius: 10px;
      padding: 14px;
      color: var(--beige);
      font-family: 'Inter', sans-serif;
      font-weight: 600;
      font-size: .95rem;
      letter-spacing: .5px;
      cursor: pointer;
      transition: background .2s, transform .1s, box-shadow .2s;
      margin-top: 6px;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
    }
    .btn-login:hover {
      background: var(--verde-medio);
      box-shadow: 0 6px 20px rgba(27,67,50,.25);
      transform: translateY(-1px);
    }
    .btn-login:active { transform: translateY(0); }

    .back-link {
      text-align: center;
      margin-top: 28px;
    }
    .back-link a {
      color: var(--muted);
      text-decoration: none;
      font-size: .78rem;
      transition: color .2s;
      display: inline-flex;
      align-items: center;
      gap: 5px;
    }
    .back-link a:hover { color: var(--verde-oscuro); }

    .divider {
      height: 1px;
      background: var(--beige-oscuro);
      margin: 28px 0;
      position: relative;
    }
    .divider span {
      position: absolute;
      top: 50%;
      left: 50%;
      transform: translate(-50%,-50%);
      background: var(--crema);
      padding: 0 10px;
      font-size: .68rem;
      color: var(--muted);
      letter-spacing: 1px;
      text-transform: uppercase;
    }

    /* Responsive */
    @media (max-width: 768px) {
      body { grid-template-columns: 1fr; }
      .left-panel { display: none; }
      .right-panel { padding: 40px 28px; }
    }
  </style>
</head>
<body>

<!-- Panel izquierdo decorativo -->
<div class="left-panel">
  <div class="left-content">
    <span class="mortar-icon"></span>
    <h1>Super Farmacia<br><em>Aguscalientes</em></h1>
    <p></p>
    <div class="years-badge">
      <i class="bi bi-shield-check"></i>
      Acceso exclusivo para administradores
    </div>
    <div class="divider-dots">
      <span></span><span></span><span></span>
    </div>
  </div>
</div>

<!-- Panel derecho con formulario -->
<div class="right-panel">
  <div class="login-wrap">

    <div class="login-eyebrow">Bienvenido</div>
    <h2 class="login-title">Iniciar sesión</h2>
    <p class="login-sub">Ingresa tus credenciales para continuar</p>

    <?php if ($error): ?>
      <div class="alert-error">
        <i class="bi bi-exclamation-circle"></i>
        <?= htmlspecialchars($error) ?>
      </div>
    <?php endif; ?>

    <form method="POST" autocomplete="off">
      <div class="field-group">
        <label class="field-label">Usuario</label>
        <div class="field-wrap">
          <i class="bi bi-person"></i>
          <input type="text" name="usuario" class="field-input"
                 placeholder="tu usuario" required
                 value="<?= htmlspecialchars($_POST['usuario'] ?? '') ?>"/>
        </div>
      </div>

      <div class="field-group">
        <label class="field-label">Contraseña</label>
        <div class="field-wrap">
          <i class="bi bi-lock"></i>
          <input type="password" name="password" class="field-input"
                 placeholder="••••••••" required/>
        </div>
      </div>

      <button type="submit" class="btn-login">
        <i class="bi bi-arrow-right-circle"></i> Entrar al panel
      </button>
    </form>

    <div class="divider"><span>o</span></div>

    <div class="back-link">
      <a href="../index.php">
        <i class="bi bi-arrow-left"></i> Volver al catálogo público
      </a>
    </div>

  </div>
</div>

</body>
</html>