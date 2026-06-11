<?php
// admin/api_admin.php — API privada solo para admins
session_start();
header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/auth.php';

// Verificar sesión
if (!isLoggedIn()) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'No autorizado']);
    exit;
}

$action = $_GET['action'] ?? $_POST['action'] ?? '';
$UPLOADS_DIR  = __DIR__ . '/../uploads/';
$UPLOADS_URL  = '../uploads/';

// Crear carpeta uploads si no existe
if (!is_dir($UPLOADS_DIR)) {
    mkdir($UPLOADS_DIR, 0755, true);
}

try {
    $pdo = getDB();

    switch ($action) {

        // ── LISTAR con filtros ──────────────────────────────
        case 'list':
            $q       = trim($_GET['q'] ?? '');
            $page    = max(1, (int)($_GET['page'] ?? 1));
            $perPage = 15;
            $offset  = ($page - 1) * $perPage;

            if ($q) {
                $s = '%' . $q . '%';
                $countSql = "SELECT COUNT(*) FROM envases WHERE activo=1 AND (codigo LIKE ? OR nombre LIKE ? OR descripcion LIKE ?)";
                $dataSql  = "SELECT * FROM envases WHERE activo=1 AND (codigo LIKE ? OR nombre LIKE ? OR descripcion LIKE ?) ORDER BY id LIMIT ? OFFSET ?";
                $cStmt = $pdo->prepare($countSql); $cStmt->execute([$s,$s,$s]);
                $dStmt = $pdo->prepare($dataSql);  $dStmt->execute([$s,$s,$s,$perPage,$offset]);
            } else {
                $cStmt = $pdo->query("SELECT COUNT(*) FROM envases WHERE activo=1");
                $dStmt = $pdo->prepare("SELECT * FROM envases WHERE activo=1 ORDER BY id LIMIT ? OFFSET ?");
                $dStmt->execute([$perPage, $offset]);
            }

            $total = (int)$cStmt->fetchColumn();
            $rows  = $dStmt->fetchAll();

            echo json_encode([
                'success'     => true,
                'data'        => $rows,
                'total'       => $total,
                'page'        => $page,
                'total_pages' => (int)ceil($total / $perPage),
            ], JSON_UNESCAPED_UNICODE);
            break;

        // ── OBTENER UNO ─────────────────────────────────────
        case 'get':
            $id   = (int)($_GET['id'] ?? 0);
            $stmt = $pdo->prepare("SELECT * FROM envases WHERE id=? AND activo=1");
            $stmt->execute([$id]);
            $row  = $stmt->fetch();
            echo json_encode(['success' => (bool)$row, 'data' => $row ?: null], JSON_UNESCAPED_UNICODE);
            break;

        // ── CREAR ────────────────────────────────────────────
        case 'create':
            $codigo      = trim($_POST['codigo']      ?? '');
            $nombre      = trim($_POST['nombre']      ?? '');
            $descripcion = trim($_POST['descripcion'] ?? '');
            $alto        = trim($_POST['alto']        ?? '');
            $largo       = trim($_POST['largo']       ?? '');
            $ancho       = trim($_POST['ancho']       ?? '');
            $precio      = $_POST['precio'] !== '' ? (float)$_POST['precio'] : null;
            $stock       = (int)($_POST['stock'] ?? 0);

            if (!$codigo || !$nombre) throw new Exception('Código y nombre son requeridos');

            $imagen = null;
            if (!empty($_FILES['imagen']['tmp_name'])) {
                $imagen = uploadImage($_FILES['imagen'], $UPLOADS_DIR);
            }

            $stmt = $pdo->prepare("
                INSERT INTO envases (codigo,nombre,descripcion,alto,largo,ancho,precio,stock,imagen)
                VALUES (:c,:n,:d,:al,:la,:an,:p,:s,:i)
            ");
            $stmt->execute([
                ':c'=>$codigo,':n'=>$nombre,':d'=>$descripcion,
                ':al'=>$alto,':la'=>$largo,':an'=>$ancho,
                ':p'=>$precio,':s'=>$stock,':i'=>$imagen
            ]);
            echo json_encode(['success'=>true,'message'=>'Producto creado','id'=>$pdo->lastInsertId()]);
            break;

        // ── ACTUALIZAR ───────────────────────────────────────
        case 'update':
            $id          = (int)($_POST['id'] ?? 0);
            $codigo      = trim($_POST['codigo']      ?? '');
            $nombre      = trim($_POST['nombre']      ?? '');
            $descripcion = trim($_POST['descripcion'] ?? '');
            $alto        = trim($_POST['alto']        ?? '');
            $largo       = trim($_POST['largo']       ?? '');
            $ancho       = trim($_POST['ancho']       ?? '');
            $precio      = $_POST['precio'] !== '' ? (float)$_POST['precio'] : null;
            $stock       = (int)($_POST['stock'] ?? 0);

            if (!$id || !$codigo || !$nombre) throw new Exception('Datos inválidos');

            // Obtener imagen actual
            $curr = $pdo->prepare("SELECT imagen FROM envases WHERE id=?");
            $curr->execute([$id]);
            $currImg = $curr->fetchColumn();

            $imagen = $currImg; // mantener la actual
            if (!empty($_FILES['imagen']['tmp_name'])) {
                // Eliminar imagen anterior
                if ($currImg && file_exists($UPLOADS_DIR . basename($currImg))) {
                    unlink($UPLOADS_DIR . basename($currImg));
                }
                $imagen = uploadImage($_FILES['imagen'], $UPLOADS_DIR);
            }

            // Eliminar imagen si se pidió
            if (isset($_POST['remove_image']) && $_POST['remove_image'] === '1') {
                if ($currImg && file_exists($UPLOADS_DIR . basename($currImg))) {
                    unlink($UPLOADS_DIR . basename($currImg));
                }
                $imagen = null;
            }

            $stmt = $pdo->prepare("
                UPDATE envases SET
                  codigo=:c, nombre=:n, descripcion=:d,
                  alto=:al, largo=:la, ancho=:an,
                  precio=:p, stock=:s, imagen=:i
                WHERE id=:id
            ");
            $stmt->execute([
                ':c'=>$codigo,':n'=>$nombre,':d'=>$descripcion,
                ':al'=>$alto,':la'=>$largo,':an'=>$ancho,
                ':p'=>$precio,':s'=>$stock,':i'=>$imagen,':id'=>$id
            ]);
            echo json_encode(['success'=>true,'message'=>'Producto actualizado']);
            break;

        // ── ELIMINAR (soft) ──────────────────────────────────
        case 'delete':
            $id = (int)($_POST['id'] ?? 0);
            if (!$id) throw new Exception('ID requerido');
            $pdo->prepare("UPDATE envases SET activo=0 WHERE id=?")->execute([$id]);
            echo json_encode(['success'=>true,'message'=>'Producto eliminado']);
            break;

        // ── STATS dashboard ──────────────────────────────────
        case 'stats':
            $total     = $pdo->query("SELECT COUNT(*) FROM envases WHERE activo=1")->fetchColumn();
            $conImg    = $pdo->query("SELECT COUNT(*) FROM envases WHERE activo=1 AND imagen IS NOT NULL AND imagen != ''")->fetchColumn();
            $sinImg    = $total - $conImg;
            $conPrecio = $pdo->query("SELECT COUNT(*) FROM envases WHERE activo=1 AND precio IS NOT NULL")->fetchColumn();
            $categorias= $pdo->query("SELECT COUNT(DISTINCT nombre) FROM envases WHERE activo=1")->fetchColumn();
            echo json_encode([
                'success'    => true,
                'total'      => (int)$total,
                'con_imagen' => (int)$conImg,
                'sin_imagen' => (int)$sinImg,
                'con_precio' => (int)$conPrecio,
                'categorias' => (int)$categorias,
            ]);
            break;

        default:
            http_response_code(400);
            echo json_encode(['success'=>false,'message'=>'Acción desconocida']);
    }

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success'=>false,'message'=>$e->getMessage()]);
}

// ── Función subir imagen ─────────────────────────────────
function uploadImage(array $file, string $dir): string {
    $allowed = ['image/jpeg','image/png','image/webp','image/gif'];
    $maxSize = 5 * 1024 * 1024; // 5MB

    if ($file['error'] !== UPLOAD_ERR_OK)     throw new Exception('Error al subir imagen');
    if ($file['size'] > $maxSize)              throw new Exception('Imagen demasiado grande (máx 5MB)');
    if (!in_array($file['type'], $allowed))    throw new Exception('Tipo de imagen no válido (jpg, png, webp)');

    $ext  = pathinfo($file['name'], PATHINFO_EXTENSION);
    $name = uniqid('img_', true) . '.' . strtolower($ext);
    $dest = $dir . $name;

    if (!move_uploaded_file($file['tmp_name'], $dest)) {
        throw new Exception('No se pudo guardar la imagen');
    }

    return 'uploads/' . $name;
}
