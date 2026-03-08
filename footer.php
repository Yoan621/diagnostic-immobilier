  <!-- ═══════════════════════════════════════════
       FOOTER
  ══════════════════════════════════════════════ -->
  <footer class="site-footer">
    <div class="container">
      <div class="footer-grid">
        <div class="footer-brand">
          <img class="footer-brand__logo"
               src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/logo.png' ); ?>"
               alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>" />
          <p>Diagnostics immobiliers certifiés pour la vente et la location.</p>
        </div>
        <div class="footer-nav">
          <h4>Diagnostics</h4>
          <ul>
            <li><a href="#contact">ERP</a></li>
            <li><a href="#contact">Plomb &amp; Amiante</a></li>
            <li><a href="#contact">Électrique</a></li>
            <li><a href="#contact">DPE</a></li>
            <li><a href="#contact">Loi Carrez / Boutin</a></li>
            <li><a href="#contact">Termites</a></li>
          </ul>
        </div>
        <div class="footer-nav">
          <h4>À propos</h4>
          <ul>
            <li><a href="#">Mentions légales</a></li>
            <li><a href="#">Politique de confidentialité</a></li>
          </ul>
        </div>
        <div class="footer-contact">
          <h4>Contact</h4>
          <p><a href="tel:+33662736707">06 62 73 67 07</a></p>
          <p><a href="mailto:contact@auditetdiagnostics.fr">contact@auditetdiagnostics.fr</a></p>
          <p>Disponible 7j/7</p>
        </div>
      </div>
      <div class="footer-bottom">
        <p>&copy; <?php echo esc_html( date( 'Y' ) ); ?> auditetdiagnostics.fr — Tous droits réservés.</p>
      </div>
    </div>
  </footer>

  <?php wp_footer(); ?>
</body>
</html>
