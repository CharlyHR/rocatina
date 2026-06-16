# CLAUDE.md — Theme WordPress · Rocatina Eventos

> Reglas obligatorias del proyecto. Leer entero antes de tocar una línea de código.

---

## Contexto del proyecto

- **Cliente:** Rocatina Eventos — alquiler de juegos premium para eventos infantiles (castillos inflables blancos, peloteros, mobiliario, carpas tipo tipi).
- **Producto:** sitio one-page en WordPress, theme propio custom.
- **Stack:** WordPress + ACF Free + theme propio + Editor Clásico (Gutenberg desactivado).
- **Idioma del sitio:** español rioplatense (`es_AR`).
- **Entorno de desarrollo:** Local WP.
- **Repositorio:** https://github.com/CharlyHR/rocatina (branch `main`).

## Always Do First

1. **Invocar el skill `frontend-design`** antes de escribir cualquier CSS, HTML o decidir tipografías. Sin excepciones, todas las sesiones.
2. **Leer `brand_assets/` entero** — `references/HojaEstiloRocatina.pdf`, `references/Rocatina_Sitemap_Web.pdf`, `references/Posibles_textos_web.docx`, `mockups/*.png`.
3. **Leer este CLAUDE.md entero.**

---

## Filosofía editorial (regla de oro)

Este theme se entrega a un cliente final que **debe poder editar contenido sin tocar código**. La separación es estricta:

- **Editable por el cliente** (vía ACF y campos nativos de WP): textos, imágenes, PDF del catálogo, datos de contacto.
- **Fijo en el theme** (cliente no toca): estructura HTML, CSS, tipografías, colores, animaciones, decoraciones, layout, secciones, orden, iconografía, patrones de fondo.

**Reglas duras:**

- **Nunca hardcodear** textos visibles ni rutas de imágenes de contenido en los `.php`. Todo lo editable se lee vía `the_field()`, `get_field()`, `the_title()`, `the_content()`, `the_post_thumbnail()`, o `get_theme_mod()` para datos globales.
- Si una imagen es **decorativa** (parte del diseño, no del contenido) → va fija en `assets/images/` y se referencia con `get_template_directory_uri()`.
- Si una imagen es **contenido** (foto del producto, foto de la galería, logo, background del hero) → campo ACF.
- En la duda: si el cliente pidiera cambiarla alguna vez, es contenido. Si nunca tendría sentido cambiarla, es decoración.

---

## Brand assets

Todo el material de marca vive en `brand_assets/`. **Es la fuente de verdad.**

```
brand_assets/
├── logos/                          ← logos en distintas versiones
├── mockups/                        ← mockups de referencia (ChatGPT) que indican la estética deseada
└── references/
    ├── HojaEstiloRocatina.pdf      ← hoja de estilo oficial (paleta, tipos, patrón)
    ├── Rocatina_Sitemap_Web.pdf    ← estructura del sitio
    └── Posibles_textos_web.docx    ← textos propuestos por el cliente
```

Las versiones de logo listas para usar en el sitio están en `assets/images/logos/`:

- `logo-azul.png` — sobre fondos claros (crema, rosa claro).
- `logo-blanco.png` — sobre fondos oscuros (azul marino).
- `logo-rosa.png` — sobre fondos oscuros con acento.

**Brand pattern:** la hoja de estilo incluye un patrón de garabatos orgánicos (squiggles, corazones, formas onduladas) en azul y rosa sobre crema. **Extraer ese patrón como SVG** y guardarlo en `assets/images/pattern/`. Usarlo con criterio como decoración: separadores de sección, esquinas, fondos sutiles. No saturar.

## Paleta (extraída de la hoja de estilo)

Aproximada — ajustá los hex finos contra el PDF original.

```css
--azul-marino: #1A2A5E;   /* texto fuerte, contrastes */
--azul-rey:    #1E5BB8;   /* acento secundario, logo principal */
--rosa-medio:  #E89BC9;   /* CTAs, acentos */
--rosa-claro:  #F4C6DC;   /* fondos de sección, secundario */
--crema:       #F5EFE6;   /* fondo principal del sitio */
--blanco:      #FFFFFF;
```

**Regla:** crema como base, blanco para cards, alternar crema/rosa-claro para dar ritmo entre secciones, azul marino para texto, rosa medio para CTAs, azul rey para acentos y detalles del logo.

## Tipografías

Decidir con el **skill `frontend-design`**. Lineamientos:

- Pair de display (serif con personalidad, no genérica) + sans humanista para cuerpo.
- El logo es manuscrito, jugado, redondeado — el pair debe complementarlo sin competir.
- Considerar combinaciones tipo Fraunces + Nunito, DM Serif Display + Inter, o lo que el skill recomiende.
- Cargar desde Google Fonts vía `wp_enqueue_style` en `inc/enqueue.php` con `preconnect`.

---

## Estructura del theme

```
rocatina/
├── CLAUDE.md                     ← este archivo
├── README.md
├── style.css                     ← header obligatorio de WP + estilos críticos
├── functions.php                 ← entry point, requiere los archivos de inc/
├── index.php                     ← fallback mínimo
├── front-page.php                ← la home (única página real del sitio)
├── header.php
├── footer.php
├── 404.php                       ← simple, derivar a home
├── inc/
│   ├── acf-fields.php            ← registro de campos ACF vía PHP (no UI)
│   ├── enqueue.php               ← carga de CSS, JS, fonts
│   ├── customizer.php            ← datos globales: WhatsApp, Instagram, email
│   ├── setup.php                 ← add_theme_support, menus, etc.
│   └── disable-gutenberg.php
├── template-parts/
│   ├── hero.php
│   ├── nosotros.php
│   ├── catalogo.php
│   ├── como-funciona.php
│   ├── galeria.php
│   ├── faq.php
│   ├── contacto.php
│   ├── header-nav.php
│   ├── footer-main.php
│   └── whatsapp-float.php
├── assets/
│   ├── css/
│   │   ├── base.css              ← reset, variables, tipografía
│   │   ├── components.css        ← botones, cards, acordeón
│   │   └── sections/             ← un archivo por sección
│   ├── js/
│   │   ├── main.js               ← scroll, menú, animaciones
│   │   └── faq-accordion.js
│   ├── images/
│   │   ├── logos/
│   │   ├── pattern/              ← SVGs del brand pattern (decoración fija)
│   │   └── photos/               ← solo si hace falta para decoración (NO contenido)
│   └── fonts/
└── brand_assets/                 ← referencias, no se cargan en producción
```

---

## Estructura ACF esperada

Registrar los campos por código en `inc/acf-fields.php` usando `acf_add_local_field_group()`. Que el cliente vea **solo lo necesario, con labels claros en español**.

**Grupo: Página Principal (asociado a `front_page`)**

Sección Hero:
- `hero_imagen_fondo` (Image) — Imagen de fondo del hero
- `hero_titulo` (Text) — Título principal
- `hero_subtitulo` (Text) — Subtítulo / bajada
- `hero_descripcion` (Textarea) — Texto descriptivo corto
- `hero_cta_texto` (Text) — Texto del botón

Sección Nosotros:
- `nosotros_imagen` (Image)
- `nosotros_titulo` (Text)
- `nosotros_texto` (WYSIWYG)

Sección Catálogo:
- `catalogo_titulo_seccion` (Text)
- `catalogo_subtitulo` (Text)
- `catalogo_productos` (Repeater, máx 8) con sub-campos:
  - `imagen` (Image)
  - `nombre` (Text)
  - `edad` (Text)
  - `descripcion` (Textarea)
- `catalogo_pdf` (File) — PDF descargable del catálogo completo

Sección Cómo Funciona:
- `como_titulo` (Text)
- `como_pasos` (Repeater, exactamente 3) con:
  - `numero` (Number, readonly o automático)
  - `titulo` (Text)
  - `descripcion` (Textarea)

Sección Galería:
- `galeria_titulo` (Text)
- `galeria_imagenes` (Gallery, mín 4, máx 12)

Sección FAQ:
- `faq_titulo` (Text)
- `faq_preguntas` (Repeater) con:
  - `pregunta` (Text)
  - `respuesta` (Textarea)

Sección Contacto / Cierre:
- `contacto_titulo` (Text)
- `contacto_texto` (Textarea)
- `contacto_cta_texto` (Text)

**Customizer (datos globales):**

- WhatsApp (número con código país, sin signos, ej: `5492214599477`)
- Instagram handle (sin `@`, ej: `rocatinaeventos`)
- Email de contacto (opcional)

**Valores por defecto (placeholders pre-cargados):**

- WhatsApp: `5492214599477`
- Instagram: `rocatinaeventos`
- Logos: usar los de `assets/images/logos/` como fallback si el cliente no sube uno propio

---

## Workflow de desarrollo

- El theme corre en **Local WP** del usuario.
- **NO usar Puppeteer** ni screenshots automatizados. El usuario verifica visualmente abriendo el navegador en su URL local.
- Cuando se complete una sección o cambio visible, **pausá y pedile al usuario que revise** antes de seguir.
- Trabajar incrementalmente: una sección a la vez, commit, esperar feedback.

## Git workflow

- Repo: `https://github.com/CharlyHR/rocatina`
- Branch principal: `main`
- Commits frecuentes con mensajes descriptivos **en español**, prefijados:
  - `setup:` para configuración inicial
  - `feat:` para nuevas secciones o funciones
  - `style:` para ajustes visuales
  - `fix:` para correcciones
  - `acf:` para cambios en campos
  - `docs:` para documentación
- Ejemplo: `feat: maquetado de sección hero con animación de entrada`

---

## Reglas técnicas WordPress

- Escapar **siempre** el output: `esc_html()`, `esc_url()`, `esc_attr()`, `wp_kses_post()` para WYSIWYG.
- Rutas con `get_template_directory_uri()` (URLs) y `get_template_directory()` (paths del filesystem).
- Enqueue con `wp_enqueue_style` / `wp_enqueue_script`, **nunca** `<link>` o `<script>` hardcodeados en el HTML del header/footer (excepto preconnect a Google Fonts).
- Versionado de assets con `filemtime()` para cache busting.
- `wp_head()` y `wp_footer()` obligatorios en `header.php` y `footer.php`.
- `body_class()` y `language_attributes()` en sus lugares.
- Para campos ACF que pueden venir vacíos, siempre chequear con `if ( get_field('xxx') )` antes de imprimir.
- **No usar Gutenberg.** Deshabilitarlo desde `inc/disable-gutenberg.php`.
- **No instalar plugins más allá de ACF Free.**

## Anti-generic guardrails (de diseño)

- **Colores:** los de la paleta del brand. Nunca defaults de Tailwind (no estamos usando Tailwind acá, pero la regla aplica para los CSS variables).
- **Sombras:** sombras de varias capas, con tinte de color (rosa o azul muy diluidos), nunca `box-shadow: 0 4px 6px rgba(0,0,0,0.1)` genérico.
- **Tipografía:** display serif + sans humanista, jamás la misma fuente para títulos y cuerpo. Tracking ajustado en títulos grandes (`-0.02em` a `-0.03em`), line-height generoso en cuerpo (`1.6` a `1.75`).
- **Gradientes:** si se usan, en capas con noise SVG sutil para textura. Sin gradientes baratos lineales planos.
- **Animaciones:** solo `transform` y `opacity`. Easing tipo spring/cubic-bezier custom. Nunca `transition: all`.
- **Estados interactivos:** todo elemento clickeable necesita `:hover`, `:focus-visible`, `:active`. Sin excepciones.
- **Imágenes:** considerar overlays sutiles y treatments de color cuando convenga (mix-blend o gradient overlays muy livianos sobre las fotos para integrarlas a la paleta).
- **Spacing:** sistema de tokens consistente (`--space-xs`, `--space-sm`, `--space-md`, `--space-lg`, `--space-xl`, `--space-2xl`). Nada de números sueltos.
- **Profundidad:** sistema de elevación (base, elevated, floating) con shadows y backgrounds coherentes.

## Hard rules

- No improvisar contenido del cliente. Si falta texto, usar lo del `Posibles_textos_web.docx` como inicial; si falta imagen, usar placeholder de `https://placehold.co/WIDTHxHEIGHT/F5EFE6/1E5BB8?text=Rocatina`.
- No agregar secciones que no estén en el sitemap. El sitemap manda.
- No usar `transition: all`.
- No usar Gutenberg ni page builders.
- No instalar plugins extra.
- No hardcodear contenido editable.
- Después de cada sección terminada: commit + avisar al usuario para revisar.

---

## Referencias visuales

Los mockups en `brand_assets/mockups/` indican la **estética deseada** (paleta, ritmo, layout general, sensación premium-infantil). **No son spec exacta** — el diseño puede y debe superarlos en craft. Usar como guía de dirección, no como copia 1:1.

Las dos imágenes son variantes del mismo concepto. Tomar lo mejor de ambas y elevarlo con el skill `frontend-design`.
