<?php
/**
 * Registro de campos ACF por código (no UI).
 *
 * Usar acf_add_local_field_group() para todos los grupos.
 * Ver "Estructura ACF esperada" en CLAUDE.md para la lista completa de campos.
 *
 * Hook: acf/init
 * Asociación: location → page_template == 'front-page' (o el ID de la página home).
 *
 * Labels en español, instructions claras para el cliente.
 *
 * TODO: Claude Code completará este archivo en Fase 1.
 *
 * @package Rocatina
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Solo registrar si ACF está activo.
if ( ! function_exists( 'acf_add_local_field_group' ) ) {
	return;
}
