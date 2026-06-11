<?php
// ============================================================
//  api.php — API REST para el catálogo de envases
//  Endpoints:
//    GET  api.php?action=search&q=alcoholera&page=1
//    GET  api.php?action=get&id=1
//    POST api.php?action=update  (JSON body)
//    POST api.php?action=delete  (JSON body: {"id":1})
// ============================================================

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

require_once __DIR__ . '/config.php';

$action = $_GET['action'] ?? $_POST['action'] ?? 'search';

try {
    switch ($action) {

        // ── BÚSQUEDA ──────────────────────────────────────────
        case 'search':
            $q       = trim($_GET['q'] ?? '');
            $page    = max(1, (int)($_GET['page'] ?? 1));
            $perPage = (int)($_GET['per_page'] ?? 20);
            $offset  = ($page - 1) * $perPage;

            $pdo = getDB();

            if ($q === '') {
                // Sin búsqueda: devuelve todos paginados
                $countSql = "SELECT COUNT(*) FROM envases WHERE activo = 1";
                $dataSql  = "SELECT * FROM envases WHERE activo = 1
                             ORDER BY CAST(REGEXP_REPLACE(codigo,'[^0-9]','') AS UNSIGNED), codigo
                             LIMIT :limit OFFSET :offset";
                $params   = [];
            } else {
                // Búsqueda por código, nombre o descripción
                $search   = '%' . $q . '%';
                $countSql = "SELECT COUNT(*) FROM envases
                             WHERE activo = 1
                               AND (codigo LIKE :q1 OR nombre LIKE :q2 OR descripcion LIKE :q3)";
                $dataSql  = "SELECT * FROM envases
                             WHERE activo = 1
                               AND (codigo LIKE :q1 OR nombre LIKE :q2 OR descripcion LIKE :q3)
                             ORDER BY
                               CASE WHEN codigo LIKE :q4 THEN 0 ELSE 1 END,
                               CAST(REGEXP_REPLACE(codigo,'[^0-9]','') AS UNSIGNED), codigo
                             LIMIT :limit OFFSET :offset";
                $params   = [':q1' => $search, ':q2' => $search, ':q3' => $search, ':q4' => $search];
            }

            // Total
            $stmtCount = $pdo->prepare($countSql);
            foreach ($params as $k => $v) {
                if (in_array($k, [':q1',':q2',':q3'])) $stmtCount->bindValue($k, $v);
            }
            $stmtCount->execute();
            $total = (int)$stmtCount->fetchColumn();

            // Datos
            $stmtData = $pdo->prepare($dataSql);
            foreach ($params as $k => $v) $stmtData->bindValue($k, $v);
            $stmtData->bindValue(':limit',  $perPage, PDO::PARAM_INT);
            $stmtData->bindValue(':offset', $offset,  PDO::PARAM_INT);
            $stmtData->execute();
            $rows = $stmtData->fetchAll();

            echo json_encode([
                'success'      => true,
                'data'         => $rows,
                'total'        => $total,
                'page'         => $page,
                'per_page'     => $perPage,
                'total_pages'  => (int)ceil($total / $perPage),
                'query'        => $q,
            ], JSON_UNESCAPED_UNICODE);
            break;

        // ── OBTENER UNO ────────────────────────────────────────
        case 'get':
            $id  = (int)($_GET['id'] ?? 0);
            $pdo = getDB();
            $stmt = $pdo->prepare("SELECT * FROM envases WHERE id = ? AND activo = 1");
            $stmt->execute([$id]);
            $row = $stmt->fetch();
            echo json_encode([
                'success' => (bool)$row,
                'data'    => $row ?: null,
            ], JSON_UNESCAPED_UNICODE);
            break;

        // ── ACTUALIZAR ─────────────────────────────────────────
        case 'update':
            $body = json_decode(file_get_contents('php://input'), true);
            if (!$body || !isset($body['id'])) {
                throw new Exception('Datos inválidos');
            }
            $pdo  = getDB();
            $stmt = $pdo->prepare("
                UPDATE envases
                SET nombre=:nombre, descripcion=:descripcion,
                    alto=:alto, largo=:largo, ancho=:ancho,
                    precio=:precio, stock=:stock
                WHERE id=:id
            ");
            $stmt->execute([
                ':nombre'      => $body['nombre']      ?? '',
                ':descripcion' => $body['descripcion'] ?? '',
                ':alto'        => $body['alto']        ?? '',
                ':largo'       => $body['largo']       ?? '',
                ':ancho'       => $body['ancho']       ?? '',
                ':precio'      => $body['precio']      ?? null,
                ':stock'       => $body['stock']       ?? 0,
                ':id'          => $body['id'],
            ]);
            echo json_encode(['success' => true, 'message' => 'Producto actualizado']);
            break;

        // ── ELIMINAR (soft delete) ─────────────────────────────
        case 'delete':
            $body = json_decode(file_get_contents('php://input'), true);
            $id   = (int)($body['id'] ?? 0);
            if (!$id) throw new Exception('ID requerido');
            $pdo  = getDB();
            $stmt = $pdo->prepare("UPDATE envases SET activo = 0 WHERE id = ?");
            $stmt->execute([$id]);
            echo json_encode(['success' => true, 'message' => 'Producto eliminado']);
            break;

        // ── CATEGORÍAS (nombres únicos) ────────────────────────
        case 'categorias':
            $pdo  = getDB();
            $stmt = $pdo->query("
                SELECT nombre, COUNT(*) as total
                FROM envases
                WHERE activo = 1
                GROUP BY nombre
                ORDER BY nombre
            ");
            echo json_encode([
                'success' => true,
                'data'    => $stmt->fetchAll(),
            ], JSON_UNESCAPED_UNICODE);
            break;

        default:
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Acción no reconocida']);
    }

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage(),
    ]);
}
