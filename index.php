<?php
/**
 * Fallback template — WordPress requires this file.
 * The actual homepage is handled by front-page.php.
 */
get_header();
?>
<main class="container" style="padding: 6rem 0;">
  <p><?php esc_html_e( 'Aucun contenu à afficher.', 'pure-scrollytelling' ); ?></p>
</main>
<?php
get_footer();
