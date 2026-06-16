<?php
/**
 * Fallback template.
 * El sitio es one-page; este archivo solo existe porque WordPress lo exige.
 * Cualquier request que no sea la home redirige a la home.
 *
 * @package Rocatina
 */

if ( ! is_front_page() ) {
	wp_safe_redirect( home_url( '/' ) );
	exit;
}

get_header();
get_template_part( 'front-page' );
get_footer();
