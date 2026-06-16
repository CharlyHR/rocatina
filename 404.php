<?php
/**
 * 404 template — redirige a home.
 *
 * @package Rocatina
 */

wp_safe_redirect( home_url( '/' ) );
exit;
