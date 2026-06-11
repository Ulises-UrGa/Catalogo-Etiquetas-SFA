-- Tabla de administradores
CREATE TABLE IF NOT EXISTS admins (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    usuario    VARCHAR(50)  NOT NULL UNIQUE,
    password   VARCHAR(255) NOT NULL,
    nombre     VARCHAR(100) NOT NULL,
    activo     TINYINT(1)   DEFAULT 1,
    created_at TIMESTAMP    DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Admin por defecto: usuario=admin / password=Admin1234
-- (hash de 'Admin1234' con password_hash de PHP)
INSERT INTO admins (usuario, password, nombre) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Administrador');

-- Nota: el hash de arriba corresponde a la contraseña "password"
-- Para generar tu propio hash seguro, ejecuta este PHP:
-- echo password_hash('TuContraseña', PASSWORD_BCRYPT);
-- O usa el script setup_admin.php incluido
