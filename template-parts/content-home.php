<?php
/**
 * Pure Scrollytelling — template-parts/content-home.php
 * Contenu principal réutilisé par front-page.php et page.php.
 *
 * Champs ACF utilisés (clés exactes) :
 *   2_localisation_en_tete         text
 *   1_h2_diagnostic_immobilier     text
 *   6_pourquoi_choisir             wysiwyg
 *   3-h2_tous_les_diagnostics_couverts_  wysiwyg
 *   5_bloc_avis                    repeater (client_name, rating, comment)
 *   7_faq                          text
 *   8_accordeon_                   repeater (question, answer)
 *   9_trouvez_votre_diagnostic_    text
 *   10_texte_votre_diagnostic      wysiwyg
 *   11_lieninternes                repeater (label, url)
 */
defined( 'ABSPATH' ) || exit;

/* ── Récupération des champs ACF ─────────────────────────── */
$badge         = get_field( '2_localisation_en_tete' )          ?: '📍 Bordeaux &amp; Gironde';
$hero_title    = get_field( '1_h2_diagnostic_immobilier' )       ?: 'Vente et location&nbsp;:<br>tous vos diagnostics immobiliers';
$pourquoi_h2   = get_field( '6_pourquoi_choisir' ) ?: 'Pourquoi choisir Audit &amp; Diagnostics ?';
$all_diag_h2   = get_field( '3-h2_tous_les_diagnostics_couverts_' ) ?: 'Tous les diagnostics couverts';
$faq_h2        = get_field( '7_faq' )                            ?: 'Questions fréquentes sur le diagnostic immobilier à Bordeaux';
$trouvez_h2    = get_field( '9_trouvez_votre_diagnostic_' )      ?: 'Trouvez votre diagnostic immobilier à Bordeaux';
$trouvez_text  = get_field( '10_texte_votre_diagnostic' );

$theme_uri = esc_url( get_template_directory_uri() );
?>

  <!-- ═══════════════════════════════════════════
       MODAL TYPEFORM
  ══════════════════════════════════════════════ -->
  <div class="tf-modal" id="typeformModal" role="dialog" aria-modal="true" aria-label="Formulaire de devis">
    <div class="tf-modal__card">
      <button class="tf-modal__close" id="typeformModalClose" aria-label="Fermer">&times;</button>
      <div class="tf-modal__embed">
        <div data-tf-live="01KCCQGMJ40DMQEWFWCDA262XF"></div>
      </div>
    </div>
  </div>

  <!-- ═══════════════════════════════════════════
       SECTION HÉROS
  ══════════════════════════════════════════════ -->
  <section class="hero" id="accueil">
    <div class="hero__content container">

      <div class="hero__left">
        <span class="hero__badge"><?php echo esc_html( html_entity_decode( $badge ) ); ?></span>
        <h1 class="hero__title"><?php echo wp_kses( $hero_title, [ 'br' => [], 'span' => [ 'class' => [] ] ] ); ?></h1>
        <p class="hero__subtitle">DPE · Plomb · Amiante · Électricité · Gaz · ERP</p>
        <div class="hero__cta-wrap">
          <button class="btn hero__btn--outline" id="btnRappel">Être rappelé</button>
          <div class="hero__cta-group">
            <button class="btn hero__btn--gold" id="btnDevis">Devis immédiat</button>
            <span class="hero__cta-sub">pour votre diagnostic immobilier</span>
          </div>
        </div>
      </div>

      <div class="hero__right">
        <div class="hero__tf-card">
          <p class="hero__tf-title">Obtenez votre devis gratuit</p>
          <div class="hero__tf-embed">
            <div data-tf-live="01KCCQGMJ40DMQEWFWCDA262XF"></div>
          </div>
        </div>
      </div>

    </div>

    <div class="hero__bar">
      <p>Vente et location&nbsp;: tous vos diagnostics immobiliers (DPE, audit énergétique, Plomb, Amiante, ERP...)</p>
    </div>
  </section>

  <!-- ═══════════════════════════════════════════
       SECTION A — POURQUOI NOUS ?
       ACF : 6_pourquoi_choisir (wysiwyg)
  ══════════════════════════════════════════════ -->
  <section class="section-why" id="pourquoi">
    <div class="container">
      <div class="section-header">
        <span class="section-eyebrow">Nos engagements</span>
        <h2 class="section-title"><?php echo esc_html( $pourquoi_h2 ); ?></h2>
        <p class="section-intro">Des experts certifiés, un service réactif et des rapports conformes aux exigences légales en vigueur.</p>
      </div>

      <div class="why-grid">
          <div class="why-card">
            <div class="why-card__icon">🏅</div>
            <h3 class="why-card__title">Experts certifiés</h3>
            <p class="why-card__text">Tous nos diagnostiqueurs détiennent les certifications réglementaires à jour. Vous êtes entre les mains de professionnels reconnus.</p>
          </div>
          <div class="why-card">
            <div class="why-card__icon">⚡</div>
            <h3 class="why-card__title">Intervention rapide</h3>
            <p class="why-card__text">Disponibles 7j/7, nous intervenons en moins de 48h. Vos délais de vente ou de mise en location ne seront pas compromis.</p>
          </div>
          <div class="why-card">
            <div class="why-card__icon">📄</div>
            <h3 class="why-card__title">Rapports conformes</h3>
            <p class="why-card__text">Chaque rapport est établi selon les normes en vigueur, transmis en format numérique sécurisé, exploitable immédiatement.</p>
          </div>
        </div>
    </div>
  </section>

  <!-- ═══════════════════════════════════════════
       SECTION B — NOS DIAGNOSTICS
       ACF : 3-h2_tous_les_diagnostics_couverts_ (wysiwyg)
  ══════════════════════════════════════════════ -->
  <section class="section-diagnostics" id="diagnostics">
    <div class="container">
      <div class="section-header">
        <span class="section-eyebrow">Nos prestations</span>
        <h2 class="section-title"><?php echo esc_html( $all_diag_h2 ); ?></h2>
        <p class="section-intro">Vente ou location, nous vous accompagnons avec l'ensemble des diagnostics réglementaires.</p>
      </div>

      <div class="diag-track-wrap">
          <div class="diag-grid" id="diagTrack">

            <div class="diag-card">
              <div class="diag-card__badge diag-card__badge--both">Vente &amp; Location</div>
              <h3 class="diag-card__title">ERP</h3>
              <p class="diag-card__sub">État des Risques et Pollutions</p>
              <p class="diag-card__text">Risques naturels, miniers, technologiques et sismiques. Document obligatoire annexé à la promesse de vente ou au bail.</p>
              <a href="#contact" class="diag-card__link">Demander ce diagnostic →</a>
            </div>

            <div class="diag-card">
              <div class="diag-card__badge diag-card__badge--both">Vente &amp; Location</div>
              <h3 class="diag-card__title">Plomb (CREP)</h3>
              <p class="diag-card__sub">Constat de Risque d'Exposition au Plomb</p>
              <p class="diag-card__text">Obligatoire pour les logements construits avant 1949. Détection dans les revêtements, peintures et canalisations.</p>
              <a href="#contact" class="diag-card__link">Demander ce diagnostic →</a>
            </div>

            <div class="diag-card">
              <div class="diag-card__badge diag-card__badge--both">Vente &amp; Location</div>
              <h3 class="diag-card__title">Amiante</h3>
              <p class="diag-card__sub">État d'Amiante</p>
              <p class="diag-card__text">Recherche dans les matériaux et produits de construction pour les biens dont le permis date d'avant juillet 1997.</p>
              <a href="#contact" class="diag-card__link">Demander ce diagnostic →</a>
            </div>

            <div class="diag-card">
              <div class="diag-card__badge diag-card__badge--both">Vente &amp; Location</div>
              <h3 class="diag-card__title">Électrique</h3>
              <p class="diag-card__sub">Diagnostic de l'installation électrique</p>
              <p class="diag-card__text">Contrôle de la sécurité de l'installation électrique pour les logements de plus de 15 ans.</p>
              <a href="#contact" class="diag-card__link">Demander ce diagnostic →</a>
            </div>

            <div class="diag-card">
              <div class="diag-card__badge diag-card__badge--location">Location</div>
              <h3 class="diag-card__title">Loi Boutin</h3>
              <p class="diag-card__sub">Surface habitable</p>
              <p class="diag-card__text">Mesure de la surface habitable du logement loué, obligatoire pour toute mise en location vide.</p>
              <a href="#contact" class="diag-card__link">Demander ce diagnostic →</a>
            </div>

            <div class="diag-card">
              <div class="diag-card__badge diag-card__badge--vente">Vente</div>
              <h3 class="diag-card__title">Loi Carrez</h3>
              <p class="diag-card__sub">Surface privative</p>
              <p class="diag-card__text">Mesurage certifié de la surface privative en copropriété. Protège vendeur et acquéreur en cas de litige.</p>
              <a href="#contact" class="diag-card__link">Demander ce diagnostic →</a>
            </div>

            <div class="diag-card">
              <div class="diag-card__badge diag-card__badge--vente">Vente</div>
              <h3 class="diag-card__title">Termites</h3>
              <p class="diag-card__sub">État parasitaire</p>
              <p class="diag-card__text">Recherche de la présence de termites et autres insectes xylophages dans les zones à risque définies par arrêté préfectoral.</p>
              <a href="#contact" class="diag-card__link">Demander ce diagnostic →</a>
            </div>

            <div class="diag-card">
              <div class="diag-card__badge diag-card__badge--vente">Vente</div>
              <h3 class="diag-card__title">DPE</h3>
              <p class="diag-card__sub">Diagnostic de Performance Énergétique</p>
              <p class="diag-card__text">Évalue la consommation énergétique et l'impact carbone du logement. Obligatoire à la vente, essentiel pour valoriser votre bien.</p>
              <a href="#contact" class="diag-card__link">Demander ce diagnostic →</a>
            </div>

          </div><!-- /diag-grid -->

          <button class="diag-nav diag-nav--prev" id="diagPrev" aria-label="Diagnostic précédent">&#8249;</button>
          <button class="diag-nav diag-nav--next" id="diagNext" aria-label="Diagnostic suivant">&#8250;</button>
        </div><!-- /diag-track-wrap -->

        <div class="diag-dots" id="diagDots">
          <?php for ( $i = 0; $i < 8; $i++ ) : ?>
            <button class="diag-dot<?php echo $i === 0 ? ' diag-dot--active' : ''; ?>" data-index="<?php echo esc_attr( $i ); ?>"></button>
          <?php endfor; ?>
        </div>

    </div>
  </section>

  <!-- ═══════════════════════════════════════════
       SECTION C — PROCESSUS (Scroll Storytelling)
       Entièrement statique — pas de champ ACF
  ══════════════════════════════════════════════ -->
  <section class="section-process" id="processus">
    <div class="process-story" id="processStory">
      <div class="process-story__sticky">

        <div class="process-story__bg-num" id="processBgNum">01</div>

        <div class="process-story__progress">
          <div class="process-story__progress-track">
            <div class="process-story__progress-fill" id="processProgressFill"></div>
          </div>
          <div class="process-story__progress-labels">
            <span data-label="0">01</span>
            <span data-label="1">02</span>
            <span data-label="2">03</span>
            <span data-label="3">04</span>
          </div>
        </div>

        <div class="process-story__header">
          <span class="section-eyebrow">Comment ça marche</span>
          <h2 class="process-story__title">Un processus simple<br>et transparent</h2>
        </div>

        <div class="process-story__steps">

          <div class="process-story__step ps--left ps--active" data-step="0">
            <div class="ps__inner">
              <div class="ps__num">01</div>
              <div class="ps__content">
                <h3 class="ps__title">Demande de devis</h3>
                <p class="ps__text">Remplissez le formulaire en ligne ou appelez-nous. Nous vous répondons sous 2h avec un devis personnalisé et sans engagement.</p>
              </div>
            </div>
          </div>

          <div class="process-story__step ps--right" data-step="1">
            <div class="ps__inner">
              <div class="ps__content">
                <h3 class="ps__title">Prise de rendez-vous</h3>
                <p class="ps__text">Un diagnostiqueur certifié se déplace à l'adresse souhaitée dans les 48h. Disponible 7j/7 pour s'adapter à vos contraintes horaires.</p>
              </div>
              <div class="ps__num">02</div>
            </div>
          </div>

          <div class="process-story__step ps--left" data-step="2">
            <div class="ps__inner">
              <div class="ps__num">03</div>
              <div class="ps__content">
                <h3 class="ps__title">Intervention</h3>
                <p class="ps__text">Visite complète et rigoureuse du bien, sans perturbation de votre quotidien. Équipements homologués et méthodes certifiées.</p>
              </div>
            </div>
          </div>

          <div class="process-story__step ps--right" data-step="3">
            <div class="ps__inner">
              <div class="ps__content">
                <h3 class="ps__title">Rapport livré</h3>
                <p class="ps__text">Rapport certifié envoyé par email en format PDF sécurisé, valable immédiatement. Prêt pour votre notaire ou votre agence.</p>
              </div>
              <div class="ps__num">04</div>
            </div>
          </div>

        </div><!-- /process-story__steps -->
      </div><!-- /process-story__sticky -->
    </div><!-- /process-story -->
  </section>

  <!-- ═══════════════════════════════════════════
       SECTION D — AVIS GOOGLE
       ACF : 5_bloc_avis (repeater)
  ══════════════════════════════════════════════ -->
  <section class="reviews" id="avis">
    <div class="container">

      <div class="reviews__header">
        <div class="reviews__google-badge">
          <svg class="reviews__google-logo" viewBox="0 0 24 24" width="28" height="28">
            <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
            <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
            <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l3.66-2.84z"/>
            <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/>
          </svg>
          <div class="reviews__google-info">
            <span class="reviews__google-text">Avis <strong>Google</strong></span>
            <div class="reviews__global-rating">
              <span class="reviews__global-score">5.0</span>
              <div class="reviews__stars-global"><span>★★★★★</span></div>
              <span class="reviews__count">(5 avis)</span>
            </div>
          </div>
        </div>
        <?php $reviews_title = get_field( '5_bloc_avis' ); ?>
        <h2 class="reviews__title">
          <?php if ( $reviews_title ) : ?>
            <?php echo esc_html( $reviews_title ); ?>
          <?php else : ?>
            Ce que disent nos clients
          <?php endif; ?>
        </h2>
        <p class="reviews__subtitle">Des diagnostiqueurs certifiés, reconnus pour leur sérieux et leur réactivité</p>
      </div>

      <div class="reviews__track-wrap">
        <div class="reviews__track" id="reviewsTrack">

          <?php
          // ── ACF repeater 5_bloc_avis ──────────────────────────
          $google_svg = '<svg viewBox="0 0 24 24" width="14" height="14"><path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/><path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/><path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l3.66-2.84z"/><path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/></svg>';

          if ( have_rows( '5_bloc_avis' ) ) :
            while ( have_rows( '5_bloc_avis' ) ) : the_row();
              $name    = get_sub_field( 'client_name' );
              $rating  = max( 1, min( 5, intval( get_sub_field( 'rating' ) ) ) );
              $comment = get_sub_field( 'comment' );
              $stars   = str_repeat( '★', $rating ) . str_repeat( '☆', 5 - $rating );
              $initial = strtoupper( mb_substr( $name, 0, 1 ) );
          ?>
            <article class="review-card">
              <div class="review-card__header">
                <div class="review-card__avatar review-card__avatar--<?php echo esc_attr( $initial ); ?>">
                  <?php echo esc_html( $initial ); ?>
                </div>
                <div class="review-card__meta">
                  <span class="review-card__name"><?php echo esc_html( $name ); ?></span>
                  <span class="review-card__source"><?php echo $google_svg; ?> Avis Google</span>
                </div>
              </div>
              <div class="review-card__stars" aria-label="<?php echo esc_attr( $rating ); ?> sur 5"><?php echo esc_html( $stars ); ?></div>
              <?php if ( $comment ) : ?>
                <div class="review-card__text"><?php echo wp_kses_post( $comment ); ?></div>
              <?php endif; ?>
            </article>
          <?php
            endwhile;
          else :
          // ── Fallback statique (5 vrais avis) ─────────────────
          ?>
            <article class="review-card">
              <div class="review-card__header">
                <div class="review-card__avatar review-card__avatar--G">G</div>
                <div class="review-card__meta">
                  <span class="review-card__name">Guillaume Joseph</span>
                  <span class="review-card__source"><?php echo $google_svg; ?> Avis Google</span>
                </div>
              </div>
              <div class="review-card__stars">★★★★★</div>
              <p class="review-card__text">"J'ai contacté le cabinet de diagnostics immobiliers de Lormont et j'ai été très satisfait du service. Sohael a été ponctuel, clair dans ses explications et très professionnel. Je recommande vivement !"</p>
              <div class="review-card__footer"><span class="review-card__date">Visité en septembre 2025</span><span class="review-card__score">5/5</span></div>
            </article>
            <article class="review-card">
              <div class="review-card__header">
                <div class="review-card__avatar review-card__avatar--L">L</div>
                <div class="review-card__meta">
                  <span class="review-card__name">Louison Boutet</span>
                  <span class="review-card__source"><?php echo $google_svg; ?> Avis Google</span>
                </div>
              </div>
              <div class="review-card__stars">★★★★★</div>
              <p class="review-card__text">"Très satisfait du service ! Ce cabinet de diagnostics immobiliers à Lormont a fait preuve de professionnalisme et de réactivité. Je recommande sans hésiter."</p>
              <div class="review-card__footer"><span class="review-card__date">Visité en septembre 2025</span><span class="review-card__score">5/5</span></div>
            </article>
            <article class="review-card">
              <div class="review-card__header">
                <div class="review-card__avatar review-card__avatar--E">E</div>
                <div class="review-card__meta">
                  <span class="review-card__name">Enzo Maillard</span>
                  <span class="review-card__source"><?php echo $google_svg; ?> Avis Google</span>
                </div>
              </div>
              <div class="review-card__stars">★★★★★</div>
              <p class="review-card__text">"Je suis super content d'avoir fait appel à Sohael pour un diagnostic Amiante, j'habite à Bordeaux, super rapide 👍"</p>
              <div class="review-card__footer"><span class="review-card__date">Visité en septembre 2025</span><span class="review-card__score">5/5</span></div>
            </article>
            <article class="review-card">
              <div class="review-card__header">
                <div class="review-card__avatar review-card__avatar--T">T</div>
                <div class="review-card__meta">
                  <span class="review-card__name">Téo S</span>
                  <span class="review-card__source"><?php echo $google_svg; ?> Avis Google</span>
                </div>
              </div>
              <div class="review-card__stars">★★★★★</div>
              <p class="review-card__text">"Expérience au top ! Merci pour votre sérieux et votre professionnalisme. Je recommande vivement !"</p>
              <div class="review-card__footer"><span class="review-card__date">Visité en septembre 2025</span><span class="review-card__score">5/5</span></div>
            </article>
            <article class="review-card">
              <div class="review-card__header">
                <div class="review-card__avatar review-card__avatar--A">A</div>
                <div class="review-card__meta">
                  <span class="review-card__name">Alexandre Dubois</span>
                  <span class="review-card__source"><?php echo $google_svg; ?> Avis Google</span>
                </div>
              </div>
              <div class="review-card__stars">★★★★★</div>
              <p class="review-card__text">"Je recommande pour votre diagnostic immobilier, merci Sohael !"</p>
              <div class="review-card__footer"><span class="review-card__date">Visité en octobre 2025</span><span class="review-card__score">5/5</span></div>
            </article>
          <?php endif; ?>

        </div><!-- /reviews__track -->

        <button class="reviews__nav reviews__nav--prev" id="reviewsPrev" aria-label="Avis précédent">&#8249;</button>
        <button class="reviews__nav reviews__nav--next" id="reviewsNext" aria-label="Avis suivant">&#8250;</button>
      </div><!-- /reviews__track-wrap -->

      <div class="reviews__dots" id="reviewsDots">
        <button class="reviews__dot reviews__dot--active" data-index="0"></button>
        <button class="reviews__dot" data-index="1"></button>
        <button class="reviews__dot" data-index="2"></button>
        <button class="reviews__dot" data-index="3"></button>
        <button class="reviews__dot" data-index="4"></button>
      </div>

      <div class="reviews__cta">
        <a href="https://maps.app.goo.gl/mDqv4R6H8Xg6jkRAA" target="_blank" rel="noopener noreferrer" class="reviews__cta-btn">
          <svg viewBox="0 0 24 24" width="18" height="18"><path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/><path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/><path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l3.66-2.84z"/><path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/></svg>
          Laisser un avis sur Google
        </a>
      </div>

    </div>
  </section>

  <!-- ═══════════════════════════════════════════
       SECTION E — FAQ
       ACF : 7_faq (h2), 8_accordeon_ (repeater),
             9_trouvez_votre_diagnostic_ (h2),
             10_texte_votre_diagnostic (wysiwyg)
  ══════════════════════════════════════════════ -->
  <section class="section-faq" id="contact">
    <div class="container">

      <div class="faq__header">
        <span class="section-eyebrow">FAQ</span>
        <h2 class="section-title"><?php echo esc_html( $faq_h2 ); ?></h2>
      </div>

      <div class="faq__accordion" id="faqAccordion">
        <?php
        $accordeon = get_field( 'accordeon' );
        if ( $accordeon ) :
          echo wp_kses_post( $accordeon );
        else :
        ?>
          <div class="faq__item">
            <button class="faq__question" aria-expanded="true">
              <span>Qu'est-ce qu'un diagnostic immobilier obligatoire ?</span>
              <span class="faq__icon" aria-hidden="true">+</span>
            </button>
            <div class="faq__answer" style="max-height:600px;">
              <p>Un diagnostic immobilier obligatoire est un contrôle technique réalisé par un expert certifié sur un bien avant sa vente ou sa mise en location. Ces diagnostics permettent d'informer l'acheteur ou le locataire sur l'état du logement (performance énergétique, présence de plomb, d'amiante, état des installations électriques et gaz, risques naturels, etc.). Ils sont regroupés dans le Dossier de Diagnostic Technique (DDT).</p>
            </div>
          </div>
          <div class="faq__item">
            <button class="faq__question" aria-expanded="false">
              <span>Quels diagnostics sont requis pour une vente ?</span>
              <span class="faq__icon" aria-hidden="true">+</span>
            </button>
            <div class="faq__answer">
              <p>Pour une vente, le DDT comprend généralement : le DPE (Diagnostic de Performance Énergétique), le diagnostic amiante (biens construits avant 1997), le CREP - diagnostic plomb (biens construits avant 1949), l'état des installations électriques et gaz (si plus de 15 ans), l'ERP (État des Risques et Pollutions), le diagnostic termites (zones à risque comme Bordeaux), et le mesurage Loi Carrez pour les copropriétés.</p>
            </div>
          </div>
          <div class="faq__item">
            <button class="faq__question" aria-expanded="false">
              <span>Quels diagnostics sont requis pour une location ?</span>
              <span class="faq__icon" aria-hidden="true">+</span>
            </button>
            <div class="faq__answer">
              <p>Pour une location, le DDT inclut : le DPE, le diagnostic amiante (parties privatives), le CREP (biens avant 1949), l'état des installations électriques et gaz (si plus de 15 ans), l'ERP, et le mesurage Loi Boutin pour déterminer la surface habitable. Depuis le 1er janvier 2025, les logements classés G au DPE ne peuvent plus être mis en location.</p>
            </div>
          </div>
          <div class="faq__item">
            <button class="faq__question" aria-expanded="false">
              <span>Combien coûte un diagnostic immobilier à Bordeaux ?</span>
              <span class="faq__icon" aria-hidden="true">+</span>
            </button>
            <div class="faq__answer">
              <p>Le coût dépend du nombre de diagnostics requis, de la surface et du type de bien. À titre indicatif, un DPE seul coûte entre 100 € et 150 €. Un pack complet pour une vente d'appartement est généralement compris entre 250 € et 450 €. Pour une maison individuelle, comptez entre 350 € et 600 €. Nous proposons des packs diagnostics tout-compris avec devis gratuit sous 2h.</p>
            </div>
          </div>
          <div class="faq__item">
            <button class="faq__question" aria-expanded="false">
              <span>Quelle est la durée de validité des diagnostics ?</span>
              <span class="faq__icon" aria-hidden="true">+</span>
            </button>
            <div class="faq__answer">
              <p>La validité varie selon le diagnostic : le DPE est valable 10 ans, l'état électrique et gaz 3 ans (vente) ou 6 ans (location), le diagnostic amiante est illimité si négatif, le CREP est illimité si négatif ou 1 an si positif, l'ERP est valable 6 mois, le diagnostic termites 6 mois, et le mesurage Loi Carrez/Boutin est illimité sauf travaux.</p>
            </div>
          </div>
          <div class="faq__item">
            <button class="faq__question" aria-expanded="false">
              <span>Qui peut réaliser les diagnostics ?</span>
              <span class="faq__icon" aria-hidden="true">+</span>
            </button>
            <div class="faq__answer">
              <p>Les diagnostics immobiliers doivent obligatoirement être réalisés par un diagnostiqueur certifié par un organisme accrédité COFRAC. Cette certification garantit les compétences techniques du professionnel ainsi que son indépendance et son impartialité. Le diagnostiqueur doit également être couvert par une assurance responsabilité civile professionnelle.</p>
            </div>
          </div>
          <div class="faq__item">
            <button class="faq__question" aria-expanded="false">
              <span>Quel est le délai pour obtenir les rapports ?</span>
              <span class="faq__icon" aria-hidden="true">+</span>
            </button>
            <div class="faq__answer">
              <p>Après le passage de notre expert sur votre bien, vous recevez l'ensemble de vos rapports de diagnostic sous 24 à 48h, directement par email au format PDF. Pour les situations urgentes, nous proposons un service express avec remise des rapports le jour même ou sous 24h.</p>
            </div>
          </div>
          <div class="faq__item">
            <button class="faq__question" aria-expanded="false">
              <span>Que se passe-t-il si les diagnostics révèlent un problème ?</span>
              <span class="faq__icon" aria-hidden="true">+</span>
            </button>
            <div class="faq__answer">
              <p>Si un diagnostic révèle un problème (présence d'amiante, plomb, installation électrique non conforme…), le vendeur ou bailleur n'est généralement pas obligé d'effectuer des travaux, mais il doit en informer l'acquéreur ou le locataire. En revanche, un DPE classé F ou G peut bloquer une mise en location. Notre équipe vous accompagne pour comprendre les implications de chaque rapport.</p>
            </div>
          </div>
        <?php endif; ?>
      </div><!-- #faqAccordion -->

      <div class="faq__bottom">
        <h2 class="section-title"><?php echo esc_html( $trouvez_h2 ); ?></h2>
        <?php if ( $trouvez_text ) : ?>
          <?php echo wp_kses_post( $trouvez_text ); ?>
        <?php else : ?>
          <p>À Bordeaux et dans toute la Gironde, les diagnostics immobiliers sont une étape incontournable de toute transaction. Qu'il s'agisse d'une vente, d'une mise en location ou d'une simple mise en conformité, la loi impose des contrôles précis réalisés par des professionnels certifiés. Faire appel à un diagnostiqueur local certifié vous garantit des rapports conformes aux exigences légales, une connaissance du bâti bordelais (immeubles haussmanniens, maisons de ville, constructions récentes), et une réactivité que les grandes enseignes nationales ne peuvent pas toujours offrir. Notre équipe intervient dans un délai rapide sur l'ensemble de la métropole bordelaise, avec un devis clair et sans frais cachés.</p>
        <?php endif; ?>
      </div>

    </div>
  </section>

  <!-- ═══════════════════════════════════════════
       SECTION F — VILLES
       ACF : 11_lieninternes (repeater)
  ══════════════════════════════════════════════ -->
  <section class="section-villes">
    <div class="villes__hero">
      <div class="villes__hero-overlay"></div>
      <div class="villes__hero-content">
        <h2 class="villes__hero-title">Diagnostic immobilier en Gironde</h2>

        <?php
        $lieninternes = get_field( '11_lieninternes' );
        if ( $lieninternes ) :
          echo wp_kses_post( $lieninternes );
        else :
        ?>
          <p>À Lormont et dans l'ensemble de la Métropole bordelaise, les diagnostics immobiliers sont une étape incontournable de toute transaction. Qu'il s'agisse d'une vente, d'une mise en location ou d'une simple mise en conformité, la loi impose des contrôles précis réalisés par des professionnels certifiés. Faire appel à un diagnostiqueur local certifié vous garantit des rapports conformes aux exigences légales, une connaissance du bâti lormontais et métropolitain (maisons de ville, logements collectifs, constructions récentes) et une réactivité que les grandes enseignes nationales ne peuvent pas toujours offrir. Notre équipe intervient rapidement sur Lormont et ses communes voisines, avec un devis clair et sans frais cachés.</p>
        <?php endif; ?>

      </div>
    </div>
  </section>
