-- ============================================
-- SEED DATA — Mi Blog
-- Ejecutar DESPUÉS del schema principal
-- ============================================

-- Roles
INSERT INTO roles (name) VALUES ('admin'), ('editor'), ('author');

-- Admin user  (password: admin123)
INSERT INTO users (role_id, name, email, password, is_active) VALUES
(1, 'Administrador', 'admin@blog.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 1);
-- NOTA: El hash arriba es de "password", cámbialo:
-- php -r "echo password_hash('admin123', PASSWORD_BCRYPT);"

-- Categorías
INSERT INTO categories (name, slug, description) VALUES
('Tecnología',  'tecnologia',  'Artículos sobre tecnología y programación'),
('Diseño',      'diseno',      'Tendencias y tutoriales de diseño'),
('Negocios',    'negocios',    'Emprendimiento y estrategia empresarial'),
('Ciencia',     'ciencia',     'Descubrimientos y avances científicos'),
('Tutoriales',  'tutoriales',  'Guías paso a paso');

-- Tags
INSERT INTO tags (name, slug) VALUES
('PHP', 'php'), ('JavaScript', 'javascript'), ('CSS', 'css'),
('MySQL', 'mysql'), ('Bootstrap', 'bootstrap'), ('Linux', 'linux');

-- Sample Posts
INSERT INTO posts (user_id, category_id, title, slug, excerpt, content, status, published_at, views) VALUES
(1, 1, 'Primeros pasos con Flight PHP',
 'primeros-pasos-con-flight-php',
 'Flight PHP es un micro-framework rápido y extensible para PHP. Aprende a crear tu primera aplicación.',
 '<h2>¿Qué es Flight PHP?</h2><p>Flight es un micro-framework PHP diseñado para ser rápido, simple y flexible. Perfecto para APIs REST y aplicaciones web pequeñas.</p><h2>Instalación</h2><pre><code>composer require mikecao/flight</code></pre><p>Con solo unas líneas puedes tener tu primera ruta funcionando.</p><h2>Primera Ruta</h2><pre><code>Flight::route(\"GET /\", function(){\n  Flight::json([\"status\" => \"ok\"]);\n});\nFlight::start();</code></pre>',
 'published', NOW(), 42),

(1, 5, 'Cómo usar Bootstrap 5.3 en tu proyecto',
 'como-usar-bootstrap-5-3',
 'Bootstrap 5.3 trae novedades como el modo oscuro nativo. Te mostramos cómo aprovecharlo.',
 '<h2>Bootstrap 5.3 — Novedades</h2><p>La última versión de Bootstrap trae soporte nativo para <strong>modo oscuro</strong>, nuevas utilidades y mejoras en el sistema de grillas.</p><h2>Instalación</h2><p>Puedes incluirlo via CDN:</p><pre><code>&lt;link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"&gt;</code></pre><p>O instalarlo con npm: <code>npm install bootstrap</code></p>',
 'published', NOW(), 89),

(1, 1, 'MySQL: Índices y optimización de queries',
 'mysql-indices-optimizacion-queries',
 'Los índices son fundamentales para el rendimiento de tus bases de datos MySQL. Aprende cuándo y cómo usarlos.',
 '<h2>¿Qué son los índices?</h2><p>Los índices en MySQL son estructuras de datos que mejoran la velocidad de recuperación de registros. Funcionan de forma similar al índice de un libro.</p><h2>Tipos de índices</h2><ul><li><strong>PRIMARY KEY</strong>: Identificador único de la fila</li><li><strong>UNIQUE</strong>: No permite valores duplicados</li><li><strong>INDEX</strong>: Índice estándar para búsquedas rápidas</li><li><strong>FULLTEXT</strong>: Para búsquedas de texto completo</li></ul>',
 'published', NOW(), 156),

(1, 2, 'Tendencias de diseño web 2025',
 'tendencias-diseno-web-2025',
 'El diseño web evoluciona cada año. Descubre las tendencias que dominarán 2025.',
 '<h2>Las 5 tendencias de diseño web para 2025</h2><p>El panorama del diseño web continúa evolucionando. Aquí exploramos las tendencias más importantes.</p><h3>1. Glassmorphism 2.0</h3><p>El efecto de vidrio sigue siendo popular pero evoluciona hacia implementaciones más sutiles y funcionales.</p><h3>2. Dark Mode por defecto</h3><p>Con Bootstrap 5.3 y CSS color-scheme, implementar el modo oscuro nunca fue tan sencillo.</p>',
 'published', NOW(), 203),

(1, 3, 'Cómo escalar tu startup tecnológica',
 'como-escalar-startup-tecnologica',
 'El crecimiento de una startup requiere estrategia, tecnología y las personas correctas.',
 '<h2>Estrategias de escalamiento</h2><p>Escalar una startup tecnológica es uno de los retos más emocionantes y desafiantes del mundo empresarial.</p><p>En este artículo exploraremos los pilares fundamentales del crecimiento sostenible.</p><h2>Infraestructura tecnológica</h2><p>Tu stack tecnológico debe ser capaz de crecer contigo. Considera arquitecturas de microservicios, contenedores Docker y orquestación con Kubernetes.</p>',
 'published', NOW(), 67),

(1, 4, 'Inteligencia Artificial: El estado del arte en 2025',
 'inteligencia-artificial-estado-arte-2025',
 'La IA avanza a pasos agigantados. Un resumen de los modelos, herramientas y tendencias más relevantes.',
 '<h2>El año de la IA generativa</h2><p>2025 consolida la IA generativa como tecnología mainstream. Los modelos de lenguaje grandes (LLMs) se han integrado en flujos de trabajo cotidianos.</p><h2>Principales avances</h2><ul><li>Modelos multimodales cada vez más potentes</li><li>IA en el edge y dispositivos móviles</li><li>Agentes autónomos más capaces</li><li>Regulación y ética de la IA</li></ul>',
 'published', NOW(), 312),

(1, 1, 'Post en borrador - próximamente',
 'post-en-borrador',
 'Este post aún no está publicado.',
 '<p>Contenido en construcción...</p>',
 'draft', NULL, 0);

-- Post tags
INSERT INTO post_tag (post_id, tag_id) VALUES
(1, 1), -- Flight PHP -> PHP
(1, 4), -- Flight PHP -> MySQL
(2, 3), -- Bootstrap -> CSS
(2, 5), -- Bootstrap -> Bootstrap
(3, 4), -- MySQL -> MySQL
(4, 3), -- Diseño -> CSS
(4, 5), -- Diseño -> Bootstrap
(6, 2); -- IA -> JavaScript
