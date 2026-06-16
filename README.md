# Rocatina Theme

Theme custom one-page para **Rocatina Eventos** (alquiler de juegos premium para eventos infantiles).

## Estructura

- **Frontend:** WordPress + theme propio + ACF Free, editor clásico.
- **Filosofía:** el cliente edita contenido (textos, imágenes, PDF), todo lo demás vive fijo en el código.
- **Lectura obligatoria antes de tocar código:** [`CLAUDE.md`](./CLAUDE.md).

## Setup local

1. Clonar este repo dentro de `wp-content/themes/`:
   ```bash
   cd wp-content/themes/
   git clone https://github.com/CharlyHR/rocatina.git
   ```
2. Activar el theme desde `Apariencia → Temas` en el panel de WordPress.
3. Instalar el plugin **Advanced Custom Fields** (versión gratuita).
4. En `Ajustes → Lectura`, elegir "Una página estática" como portada y crear una página llamada "Inicio" para usarla.
5. Editar la página "Inicio" para cargar el contenido en los campos ACF que aparecen.

## Estructura del theme

```
rocatina/
├── CLAUDE.md                  ← reglas obligatorias del proyecto
├── README.md
├── style.css                  ← header WP + estilos críticos
├── functions.php              ← entry point
├── index.php                  ← fallback
├── front-page.php             ← home one-page
├── header.php / footer.php
├── inc/                       ← módulos PHP (setup, enqueue, ACF, etc.)
├── template-parts/            ← un archivo por sección
├── assets/                    ← CSS, JS, imágenes decorativas, fonts
└── brand_assets/              ← referencia de diseño (NO se carga en producción)
```

## Convenciones de commit

Mensajes en español, prefijados:

- `setup:` configuración inicial
- `feat:` nueva sección o funcionalidad
- `style:` ajustes visuales
- `fix:` correcciones
- `acf:` cambios en campos ACF
- `docs:` documentación

## Estado del proyecto

🚧 En desarrollo · v0.1.0 — setup inicial
