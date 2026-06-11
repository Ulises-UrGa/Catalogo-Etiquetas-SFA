# 📦 Catálogo de Envases — Sistema Web

Sistema PHP + MySQL + Bootstrap 5 para visualizar y buscar el catálogo de envases.
Incluye **420 productos** importados automáticamente desde el PDF original.

---

## 📁 Archivos incluidos

```
📂 tu-proyecto/
├── index.php              ← Página principal con buscador y grid
├── api.php                ← API REST (búsqueda, detalle, update, delete)
├── config.php             ← Configuración de base de datos
├── catalogo_envases.sql   ← Script SQL (crea BD + tabla + 420 productos)
└── README.md              ← Este archivo
```

---

## 🚀 Instalación paso a paso

### 1. Requisitos
- PHP 7.4+ (recomendado PHP 8.x)
- MySQL 5.7+ / MariaDB 10.3+
- Servidor web: Apache / Nginx / XAMPP / WAMP / Laragon

---

### 2. Crear la base de datos

Abre MySQL Workbench, phpMyAdmin o tu terminal y ejecuta:

```sql
-- Opción A: desde terminal MySQL
mysql -u root -p < catalogo_envases.sql

-- Opción B: en phpMyAdmin
-- Ir a "Importar" y subir el archivo catalogo_envases.sql
```

Esto crea automáticamente:
- Base de datos: `catalogo_envases`
- Tabla: `envases` (con índices FULLTEXT para búsqueda rápida)
- Inserta los 420 productos del catálogo

---

### 3. Configurar la conexión

Edita **`config.php`**:

```php
define('DB_HOST', 'localhost');    // Tu host MySQL
define('DB_USER', 'root');         // Tu usuario
define('DB_PASS', '');             // Tu contraseña
define('DB_NAME', 'catalogo_envases');
```

---

### 4. Colocar los archivos en tu servidor

**Con XAMPP/WAMP:**
```
C:\xampp\htdocs\catalogo\
    ├── index.php
    ├── api.php
    ├── config.php
    └── catalogo_envases.sql
```
Accede en: `http://localhost/catalogo/`

**Con Laragon:**
Coloca la carpeta en `C:\laragon\www\catalogo\`
Accede en: `http://catalogo.test/`

**En un servidor real:**
Sube los archivos `.php` a tu `public_html/` o directorio web.

---

## 🔍 Funcionalidades

| Función | Descripción |
|---------|-------------|
| **Buscador** | Busca en tiempo real por código (#001), nombre o descripción |
| **Grid responsivo** | 2 columnas en móvil, hasta 6 en escritorio |
| **Paginación** | Configurable: 20 / 40 / 60 / 100 por página |
| **Modal detalle** | Click en cualquier producto para ver sus especificaciones |
| **Highlight** | Los términos buscados se resaltan en amarillo |

---

## 🔌 API Endpoints

```
GET  api.php?action=search&q=alcoholera&page=1&per_page=20
GET  api.php?action=get&id=5
GET  api.php?action=categorias
POST api.php?action=update   (JSON body con datos del producto)
POST api.php?action=delete   (JSON body: {"id": 1})
```

---

## 💡 Personalización

### Agregar precio y stock
La tabla ya tiene columnas `precio` y `stock`. Puedes editarlos desde el modal
o creando un panel de administración adicional.

### Agregar imágenes
Añade una columna `imagen VARCHAR(255)` a la tabla y guarda rutas relativas:
```sql
ALTER TABLE envases ADD COLUMN imagen VARCHAR(255) DEFAULT NULL;
```

### Cambiar colores
Edita las variables CSS en `index.php`:
```css
:root {
  --primary: #0A2540;   /* Azul oscuro navbar */
  --accent:  #FF5C35;   /* Naranja/rojo acento */
}
```

---

## 🐛 Solución de problemas

| Error | Causa probable | Solución |
|-------|---------------|----------|
| "Error de conexión" | Credenciales incorrectas | Editar `config.php` |
| "Table doesn't exist" | SQL no ejecutado | Importar `catalogo_envases.sql` |
| Página en blanco | Error de PHP | Activar `display_errors` |
| Sin resultados | BD vacía | Verificar que se insertaron los 420 registros |

---

## 📊 Estructura de la tabla `envases`

```sql
CREATE TABLE envases (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    codigo      VARCHAR(20)   -- Ej: "001", "008A"
    nombre      VARCHAR(150)  -- Ej: "Alcoholera"
    descripcion TEXT          -- Descripción completa
    alto        VARCHAR(20)   -- Ej: "22.7cm"
    largo       VARCHAR(20)   -- Ej: "8cm"
    ancho       VARCHAR(20)   -- Ej: "8cm"
    precio      DECIMAL(10,2) -- Precio (NULL por default)
    stock       INT           -- Inventario (0 por default)
    activo      TINYINT(1)    -- 1=visible, 0=eliminado
    created_at  TIMESTAMP
);
```
