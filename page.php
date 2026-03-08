<?php
/**
 * Pure Scrollytelling — page.php
 * Template pour toutes les pages WordPress (pages villes, etc.).
 * Utilise le même contenu que la page d'accueil, avec les champs ACF de la page courante.
 */
defined( 'ABSPATH' ) || exit;

get_header();
get_template_part( 'template-parts/content-home' );
get_footer();
