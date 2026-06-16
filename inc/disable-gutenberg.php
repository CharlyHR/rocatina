<?php
/**
 * Desactivar Gutenberg, forzar editor clásico.
 *
 * Filtros:
 *  - use_block_editor_for_post → __return_false
 *  - use_widgets_block_editor → __return_false
 *  - desencolar wp-block-library CSS si no se usa.
 *
 * TODO: Claude Code completará este archivo en Fase 1.
 *
 * @package Rocatina
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
