<?php
// setup_admin.php
// Ejecuta este archivo UNA VEZ para crear el usuario admin
// Luego BÓRRALO del servidor por seguridad
// Accede a: http://localhost/catalogo/setup_admin.php

require_once __DIR__ . '/config.php';

$usuario    = 'admin';
$password   = 'Admin1234';   // ← Cambia esto antes de ejecutar
$nombre     = 'Administrador';

$hash = password_hash($password, PASSWORD_BCRYPT);

try {
    $pdo = getDB();
    
    // Crear tabla si no existe
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS admins (
            id         INT AUTO_INCREMENT PRIMARY KEY,
            usuario    VARCHAR(50)  NOT NULL UNIQUE,
            password   VARCHAR(255) NOT NULL,
            nombre     VARCHAR(100) NOT NULL,
            activo     TINYINT(1)   DEFAULT 1,
            created_at TIMESTAMP    DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
    ");

    // Insertar o actualizar admin
    $stmt = $pdo->prepare("
        INSERT INTO admins (usuario, password, nombre)
        VALUES (:u, :p, :n)
        ON DUPLICATE KEY UPDATE password = :p2, nombre = :n2
    ");
    $stmt->execute([
        ':u'  => $usuario,
        ':p'  => $hash,
        ':n'  => $nombre,
        ':p2' => $hash,
        ':n2' => $nombre,
    ]);

    echo "<h2 style='font-family:monospace;color:green'>✓ Admin creado exitosamente</h2>";
    echo "<p>Usuario: <strong>$usuario</strong></p>";
    echo "<p>Contraseña: <strong>$password</strong></p>";
    echo "<p style='color:red'><strong>⚠️ BORRA ESTE ARCHIVO DEL SERVIDOR AHORA</strong></p>";
    echo "<p><a href='admin/login.php'>→ Ir al login</a></p>";

} catch (Exception $e) {
    echo "<p style='color:red'>Error: " . $e->getMessage() . "</p>";
}
