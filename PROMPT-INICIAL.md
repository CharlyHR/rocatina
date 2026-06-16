# PROMPT INICIAL — Claude Code

Pegale este prompt a Claude Code en VS Code apenas abras el proyecto.
Si Claude Code ya estuvo trabajando, ajustá el prompt al estado actual.

---

## Prompt sugerido

```
Hola. Vamos a arrancar el desarrollo del theme WordPress de Rocatina Eventos.

Antes de escribir una sola línea de código:

1. Invocá el skill `frontend-design`. Es obligatorio para este proyecto.
2. Leé `CLAUDE.md` entero. Son las reglas duras del proyecto.
3. Revisá `brand_assets/`:
   - `references/HojaEstiloRocatina.pdf` (paleta y patrón)
   - `references/Rocatina_Sitemap_Web.pdf` (estructura)
   - `references/Posibles_textos_web.docx` (textos del cliente)
   - `mockups/mockup-referencia-01.png` y `mockup-referencia-02.png` (dirección visual)
4. Revisá los logos en `assets/images/logos/`.

Cuando termines de leer todo eso, contame:
- Qué pair tipográfico vas a usar y por qué.
- Cómo vas a usar el brand pattern (los garabatos del style guide).
- Qué dudas tenés antes de arrancar Fase 1.

Cuando arranquemos, el plan es:

**Fase 1 — Setup base**
- Completar archivos vacíos del theme: `header.php`, `footer.php`, `404.php`.
- `inc/setup.php`: theme_support (title-tag, post-thumbnails, html5, custom-logo), language, nav menu si hace falta.
- `inc/enqueue.php`: Google Fonts con preconnect, CSS base, JS principal, todo con `filemtime()` para cache busting.
- `inc/disable-gutenberg.php`: forzar editor clásico.
- `inc/customizer.php`: campos para WhatsApp, Instagram, email. Defaults: `5492214599477` y `rocatinaeventos`.
- `inc/acf-fields.php`: registrar TODOS los grupos y campos por código (mirar CLAUDE.md sección "Estructura ACF esperada").
- `assets/css/base.css`: variables CSS de la paleta, reset, tipografía base, sistema de spacing tokens.

Commit con mensaje `setup: estructura base del theme y campos ACF` y avisame para revisar.

**Fase 2 — Sistema de diseño**
- Extraer el brand pattern del PDF como SVGs reutilizables en `assets/images/pattern/`.
- `assets/css/components.css`: botones (primario, secundario, ghost), cards, inputs, acordeón.
- Sistema de elevación con sombras tinteadas en rosa y azul.
- Animaciones de utilidad (fade-in-up, scale-in) con easing custom.
- Estados interactivos completos para todo clickeable.

Commit `style: sistema de diseño base` y avisame.

**Fase 3 — Maquetado sección por sección**
Una sección por iteración, en este orden:
1. Header + nav fija
2. Hero
3. Nosotros
4. Catálogo (con repeater de productos y descarga de PDF)
5. Cómo funciona (3 pasos con iconos)
6. Galería
7. FAQ (acordeón con JS mínimo)
8. Contacto
9. Footer
10. Botón WhatsApp flotante

Después de cada sección: commit + me avisás para revisar visualmente en Local antes de seguir.

**Reglas durante todo el proceso:**
- Nada hardcodeado de contenido. Si el cliente lo va a cambiar alguna vez, va por ACF.
- Decoración fija va en el theme con `get_template_directory_uri()`.
- Escapar todo el output (`esc_html`, `esc_url`, `esc_attr`, `wp_kses_post`).
- Commits en español con prefijo (`setup:`, `feat:`, `style:`, `fix:`, `acf:`, `docs:`).
- No usar `transition: all`, solo `transform` y `opacity`.
- Mobile-first.

Arrancá leyendo el material y contame tus decisiones antes de tocar código.
```

---

## Notas para el desarrollador (vos)

- Activá el theme en Local apenas Claude Code termine la Fase 1.
- Instalá ACF Free desde el panel cuando te lo pida.
- Después de cada commit que haga Claude Code, abrí la home en el navegador y revisá visualmente.
- Si algo no te gusta, sé específico en el feedback: "el padding del hero es muy chico, debería ser 1.5x más", "el rosa del botón está más saturado que el de la hoja de estilo", etc.
- Si Claude Code intenta hardcodear contenido o agregar plugins, frenálo y recordale el CLAUDE.md.
