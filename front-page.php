<?php
/**
 * Front Page — Home one-page
 *
 * Compone las secciones del sitio en orden, cargando cada template-part.
 * El contenido de cada sección se lee desde ACF dentro de su propio template.
 *
 * Orden de secciones (según sitemap):
 * 1. Hero
 * 2. Nosotros
 * 3. Catálogo
 * 4. Cómo funciona
 * 5. Galería
 * 6. FAQ
 * 7. Contacto
 *
 * @package Rocatina
 */

get_header();
?>

<main id="main" class="rocatina-main">
	<?php
	get_template_part( 'template-parts/hero' );
	get_template_part( 'template-parts/nosotros' );
	get_template_part( 'template-parts/catalogo' );
	get_template_part( 'template-parts/como-funciona' );
	get_template_part( 'template-parts/galeria' );
	get_template_part( 'template-parts/faq' );
	get_template_part( 'template-parts/contacto' );
	?>
</main>

<?php get_template_part( 'template-parts/whatsapp-float' ); ?>

<?php
get_footer();
