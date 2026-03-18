# 📝 Mi Blog — Flight PHP + AdminLTE 4 + Bootstrap 5.3

Blog completo construido con **Flight PHP** (micro-framework), **AdminLTE 4** (panel admin) y **Bootstrap 5.3** (frontend). Editor de contenido con **Summernote** (WYSIWYG), URLs amigables y categorías en grid.

---

## ✅ Requisitos

- PHP 8.0+
- MySQL 5.7+ / MariaDB 10.3+
- Apache con mod_rewrite habilitado (o Nginx)
- Composer

---

## 🚀 Instalación

### 1. Clonar / descomprimir el proyecto
```bash
# Coloca la carpeta en tu servidor web, p.ej:
/var/www/html/blog/
# o
C:/xampp/htdocs/blog/
```

### 2. Instalar dependencias
```bash
cd blog/
composer install
```

### 3. Crear la base de datos
```sql
CREATE DATABASE blog CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 4. Importar el schema y datos de prueba
```bash
# Schema principal (el que ya tienes)
mysql -u root -p blog < database/schema.sql

# Datos de prueba (roles, admin user, posts, categorías)
mysql -u root -p blog < database/seed.sql
```

### 5. Configurar la conexión a la BD
Edita `config/database.php`:
```php
return [
    'host'     => 'localhost',
    'dbname'   => 'blog',
    'username' => 'tu_usuario',
    'password' => 'tu_contraseña',
    'charset'  => 'utf8mb4',
];
```

### 6. Configurar la URL base
Edita `config/app.php`:
```php
return [
    'name'    => 'Mi Blog',
    'url'     => 'http://localhost/blog/public',  // ← ajusta según tu servidor
    'per_page'=> 6,
    ...
];
```

### 7. Permisos de la carpeta de uploads
```bash
chmod 755 public/uploads/
# O en Windows: asegúrate que la carpeta tenga permisos de escritura
```

### 8. Configurar Apache (httpd.conf o .htaccess)
Asegúrate de que `AllowOverride All` esté habilitado para tu directorio.

Para **XAMPP**: En `httpd.conf` busca el bloque `<Directory "C:/xampp/htdocs">` y cambia `AllowOverride None` → `AllowOverride All`.

---

## 🔐 Credenciales de acceso

Después de importar el seed:

| Campo | Valor |
|-------|-------|
| URL Admin | `http://localhost/blog/public/admin/login` |
| Email | `admin@blog.com` |
| Contraseña | `password` |

> ⚠️ **Cambia la contraseña inmediatamente** desde el panel de usuarios.

Para generar un nuevo hash seguro:
```bash
php -r "echo password_hash('tu_nueva_clave', PASSWORD_BCRYPT);"
```
Luego actualiza en la BD:
```sql
UPDATE users SET password='$2y$10$...' WHERE email='admin@blog.com';
```

---

## 🗂 Estructura del proyecto

```
blog/
├── app/
│   ├── controllers/
│   │   ├── FrontController.php   # Blog público
│   │   └── AdminController.php   # Panel admin
│   └── views/
│       ├── front/                # Vistas del blog
│       │   ├── home.php
│       │   ├── category.php
│       │   ├── post.php
│       │   └── 404.php
│       ├── admin/                # AdminLTE 4
│       │   ├── dashboard.php
│       │   ├── posts/
│       │   ├── categories/
│       │   ├── comments/
│       │   ├── media/
│       │   └── users/
│       └── partials/             # Header/footer front
├── config/
│   ├── app.php
│   └── database.php
├── database/
│   └── seed.sql
├── public/
│   ├── index.php                 # Entry point
│   ├── .htaccess                 # URL rewriting
│   └── uploads/                 # Imágenes subidas
├── vendor/                       # Composer (Flight PHP)
└── composer.json
```

---

## 🌐 URLs del Blog

| URL | Descripción |
|-----|-------------|
| `/` | Home — grid de posts + categorías |
| `/categoria/{slug}` | Posts de una categoría |
| `/post/{slug}` | Artículo individual |
| `/admin` | Dashboard admin |
| `/admin/login` | Login admin |
| `/admin/posts` | Gestión de posts |
| `/admin/categories` | Gestión de categorías |
| `/admin/comments` | Moderación de comentarios |
| `/admin/media` | Biblioteca de medios |
| `/admin/users` | Gestión de usuarios |

---

## ✨ Funcionalidades

### Frontend
- 🎨 Diseño moderno con Bootstrap 5.3
- 📱 100% responsive
- 🏷️ Categorías en grid con colores
- 🔍 SEO: meta title, meta description, canonical URL
- 💬 Sistema de comentarios (con moderación)
- 🔗 Compartir en redes sociales
- 📌 Posts relacionados
- 👁️ Contador de vistas único por IP

### Admin (AdminLTE 4)
- 📊 Dashboard con estadísticas
- ✍️ Editor WYSIWYG Summernote (texto enriquecido)
- 🖼️ Biblioteca de media con upload
- 🏷️ Sistema de tags con autocompletado
- 🗂️ Categorías con soporte de subcategorías
- 💬 Moderación de comentarios (aprobar/eliminar)
- 👥 Gestión de usuarios con roles
- 🔐 Autenticación segura con bcrypt
- 🔍 Filtro de búsqueda en tablas
- 🔗 Auto-generación de slugs

---

## 🔧 Configuración Nginx (alternativa)

```nginx
server {
    listen 80;
    root /var/www/html/blog/public;
    index index.php;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.1-fpm.sock;
        fastcgi_index index.php;
        include fastcgi_params;
        fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
    }
}
```

<table> <tr> <td valign="top">

🔗 Blog Profesional Flight PHP – Sistema Completo

🔗 Laravel 12 Portafolio + Blog – Sistema Completo

🔗 ¿Qué es CodeIgniter y cómo instalarlo?

🔗 Integrar TinyMCE en Laravel

🔗 Errores comunes al programar en Laravel

🔗 7 consejos para dominar Laravel

🔗 Optimizar Laravel rendimiento

</td> <td valign="top">

🔗 FlightPHP vs Laravel – Comparativa

🔗 Crear blog profesional con Flight PHP

🔗 Seguridad en Laravel: vulnerabilidades

🔗 Laravel Debugbar – Optimizar queries

🔗 Problema N+1 en Laravel

🔗 INNER JOIN en Laravel 11/12

🔗 Error 500 en Laravel – Solución

</td> </tr> </table>