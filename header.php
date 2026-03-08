<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo( 'charset' ); ?>" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="description" content="Diagnostics immobiliers certifiés pour la vente et la location. ERP, Plomb, Amiante, Électrique, DPE, Loi Carrez, Loi Boutin, Termites." />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>

  <!-- ═══════════════════════════════════════════
       PRELOADER
  ══════════════════════════════════════════════ -->
  <div id="preloader" class="preloader">
    <div class="preloader__inner">
      <div class="preloader__logo">
        <img class="preloader__logo-img"
             src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/logo.png' ); ?>"
             alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>" />
      </div>
      <div class="preloader__bar-wrap">
        <div class="preloader__bar">
          <div class="preloader__bar-fill" id="preloaderFill"></div>
        </div>
        <span class="preloader__percent" id="preloaderPercent">0%</span>
      </div>
      <p class="preloader__label">Chargement en cours…</p>
    </div>
  </div>

  <!-- ═══════════════════════════════════════════
       NAVIGATION
  ══════════════════════════════════════════════ -->
  <header class="site-header" id="siteHeader">
    <nav class="nav container">
      <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="nav__logo">
        <img class="nav__logo-img"
             src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/logo.png' ); ?>"
             alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>" />
      </a>
      <ul class="nav__links">
        <li><a href="#diagnostics" class="nav__link">Nos diagnostics</a></li>
        <li><a href="#processus"   class="nav__link">Processus</a></li>
        <li><a href="#avis"        class="nav__link">Avis clients</a></li>
        <li><a href="#contact"     class="nav__link nav__link--cta">Demander un devis</a></li>
      </ul>
      <button class="nav__burger" id="navBurger" aria-label="Menu">
        <span></span><span></span><span></span>
      </button>
    </nav>
    <div class="nav__mobile" id="navMobile">
      <ul>
        <li><a href="#diagnostics">Nos diagnostics</a></li>
        <li><a href="#processus">Processus</a></li>
        <li><a href="#avis">Avis clients</a></li>
        <li><a href="#contact">Demander un devis</a></li>
      </ul>
    </div>
  </header>
