<?php
/**
 * Pure Scrollytelling — functions.php
 */
defined( 'ABSPATH' ) || exit;

/* ─── Theme supports ─────────────────────────────────────── */
add_action( 'after_setup_theme', function () {
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'html5', [ 'script', 'style', 'search-form' ] );
} );

/* ─── Enqueue styles & scripts ───────────────────────────── */
add_action( 'wp_enqueue_scripts', function () {

    $ver = wp_get_theme()->get( 'Version' );
    $uri = get_template_directory_uri();

    // Google Fonts (self-hosting not required — external font CDN only)
    wp_enqueue_style(
        'pure-fonts',
        'https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Inter:wght@300;400;500;600&display=swap',
        [],
        null
    );

    // Main stylesheet (assets/css/style.css)
    wp_enqueue_style(
        'pure-scrollytelling-style',
        $uri . '/assets/css/style.css',
        [ 'pure-fonts' ],
        $ver
    );

    // Background images: override relative paths from static CSS
    $img_bg = esc_url( $uri . '/assets/images/2025-09-13.webp' );
    wp_add_inline_style(
        'pure-scrollytelling-style',
        ".hero { background-image: url('{$img_bg}'); }
.villes__hero { background-image: url('{$img_bg}'); }"
    );

    // Main JS — footer
    wp_enqueue_script(
        'pure-scrollytelling-main',
        $uri . '/assets/js/main.js',
        [],
        $ver,
        true
    );

    // Pass theme paths to JS (PURE_SEQ_BASE ready for future image-sequence use)
    wp_localize_script(
        'pure-scrollytelling-main',
        'PURE_THEME',
        [
            'assetsBase' => trailingslashit( $uri . '/assets' ),
            'seqBase'    => trailingslashit( $uri . '/assets/sequence' ),
        ]
    );

    // Typeform embed (footer, async)
    wp_enqueue_script(
        'typeform-embed',
        'https://embed.typeform.com/next/embed.js',
        [],
        null,
        true
    );
} );

/* ─── Add async attribute to Typeform script ─────────────── */
add_filter( 'script_loader_tag', function ( $tag, $handle ) {
    if ( $handle === 'typeform-embed' ) {
        return str_replace( '<script ', '<script async ', $tag );
    }
    return $tag;
}, 10, 2 );

/* ─── Activation : créer la page d'accueil + peupler ACF ─── */
add_action( 'after_switch_theme', function () {

    // 1. Créer la page "Accueil" si absente
    $existing = get_page_by_path( 'accueil' );
    if ( $existing ) {
        $page_id = $existing->ID;
    } else {
        $page_id = wp_insert_post( [
            'post_title'   => 'Accueil',
            'post_name'    => 'accueil',
            'post_status'  => 'publish',
            'post_type'    => 'page',
            'post_content' => '',
        ] );
    }

    if ( ! $page_id || is_wp_error( $page_id ) ) return;

    // 2. Définir comme page statique d'accueil
    update_option( 'show_on_front', 'page' );
    update_option( 'page_on_front', $page_id );

    // 3. Pré-remplir les champs ACF (uniquement si ACF Pro est actif et champs vides)
    if ( ! function_exists( 'update_field' ) ) return;

    // Textes simples
    if ( ! get_field( '2_localisation_en_tete', $page_id ) ) {
        update_field( '2_localisation_en_tete', '📍 Bordeaux & Gironde', $page_id );
    }
    if ( ! get_field( '1_h2_diagnostic_immobilier', $page_id ) ) {
        update_field( '1_h2_diagnostic_immobilier', 'Vente et location : tous vos diagnostics immobiliers', $page_id );
    }
    if ( ! get_field( '7_faq', $page_id ) ) {
        update_field( '7_faq', 'Questions fréquentes sur le diagnostic immobilier à Bordeaux', $page_id );
    }
    if ( ! get_field( '9_trouvez_votre_diagnostic_', $page_id ) ) {
        update_field( '9_trouvez_votre_diagnostic_', 'Trouvez votre diagnostic immobilier à Bordeaux', $page_id );
    }
    if ( ! get_field( '10_texte_votre_diagnostic', $page_id ) ) {
        update_field( '10_texte_votre_diagnostic', '<p>À Bordeaux et dans toute la Gironde, les diagnostics immobiliers sont une étape incontournable de toute transaction. Qu\'il s\'agisse d\'une vente, d\'une mise en location ou d\'une simple mise en conformité, la loi impose des contrôles précis réalisés par des professionnels certifiés. Faire appel à un diagnostiqueur local certifié vous garantit des rapports conformes aux exigences légales, une connaissance du bâti bordelais (immeubles haussmanniens, maisons de ville, constructions récentes), et une réactivité que les grandes enseignes nationales ne peuvent pas toujours offrir. Notre équipe intervient dans un délai rapide sur l\'ensemble de la métropole bordelaise, avec un devis clair et sans frais cachés.</p>', $page_id );
    }

    // FAQ repeater (8_accordeon_)
    if ( ! get_field( '8_accordeon_', $page_id ) ) {
        update_field( '8_accordeon_', [
            [
                'question' => 'Qu\'est-ce qu\'un diagnostic immobilier obligatoire ?',
                'answer'   => '<p>Un diagnostic immobilier obligatoire est un contrôle technique réalisé par un expert certifié sur un bien avant sa vente ou sa mise en location. Ces diagnostics permettent d\'informer l\'acheteur ou le locataire sur l\'état du logement (performance énergétique, présence de plomb, d\'amiante, état des installations électriques et gaz, risques naturels, etc.). Ils sont regroupés dans le Dossier de Diagnostic Technique (DDT).</p>',
            ],
            [
                'question' => 'Quels diagnostics sont requis pour une vente ?',
                'answer'   => '<p>Pour une vente, le DDT comprend généralement : le DPE (Diagnostic de Performance Énergétique), le diagnostic amiante (biens construits avant 1997), le CREP - diagnostic plomb (biens construits avant 1949), l\'état des installations électriques et gaz (si plus de 15 ans), l\'ERP (État des Risques et Pollutions), le diagnostic termites (zones à risque comme Bordeaux), et le mesurage Loi Carrez pour les copropriétés.</p>',
            ],
            [
                'question' => 'Quels diagnostics sont requis pour une location ?',
                'answer'   => '<p>Pour une location, le DDT inclut : le DPE, le diagnostic amiante (parties privatives), le CREP (biens avant 1949), l\'état des installations électriques et gaz (si plus de 15 ans), l\'ERP, et le mesurage Loi Boutin pour déterminer la surface habitable. Depuis le 1er janvier 2025, les logements classés G au DPE ne peuvent plus être mis en location.</p>',
            ],
            [
                'question' => 'Combien coûte un diagnostic immobilier à Bordeaux ?',
                'answer'   => '<p>Le coût dépend du nombre de diagnostics requis, de la surface et du type de bien. À titre indicatif, un DPE seul coûte entre 100 € et 150 €. Un pack complet pour une vente d\'appartement est généralement compris entre 250 € et 450 €. Pour une maison individuelle, comptez entre 350 € et 600 €. Nous proposons des packs diagnostics tout-compris avec devis gratuit sous 2h.</p>',
            ],
            [
                'question' => 'Quelle est la durée de validité des diagnostics ?',
                'answer'   => '<p>La validité varie selon le diagnostic : le DPE est valable 10 ans, l\'état électrique et gaz 3 ans (vente) ou 6 ans (location), le diagnostic amiante est illimité si négatif, le CREP est illimité si négatif ou 1 an si positif, l\'ERP est valable 6 mois, le diagnostic termites 6 mois, et le mesurage Loi Carrez/Boutin est illimité sauf travaux.</p>',
            ],
            [
                'question' => 'Qui peut réaliser les diagnostics ?',
                'answer'   => '<p>Les diagnostics immobiliers doivent obligatoirement être réalisés par un diagnostiqueur certifié par un organisme accrédité COFRAC. Cette certification garantit les compétences techniques du professionnel ainsi que son indépendance et son impartialité. Le diagnostiqueur doit également être couvert par une assurance responsabilité civile professionnelle.</p>',
            ],
            [
                'question' => 'Quel est le délai pour obtenir les rapports ?',
                'answer'   => '<p>Après le passage de notre expert sur votre bien, vous recevez l\'ensemble de vos rapports de diagnostic sous 24 à 48h, directement par email au format PDF. Pour les situations urgentes, nous proposons un service express avec remise des rapports le jour même ou sous 24h.</p>',
            ],
            [
                'question' => 'Que se passe-t-il si les diagnostics révèlent un problème ?',
                'answer'   => '<p>Si un diagnostic révèle un problème (présence d\'amiante, plomb, installation électrique non conforme…), le vendeur ou bailleur n\'est généralement pas obligé d\'effectuer des travaux, mais il doit en informer l\'acquéreur ou le locataire. En revanche, un DPE classé F ou G peut bloquer une mise en location. Notre équipe vous accompagne pour comprendre les implications de chaque rapport.</p>',
            ],
        ], $page_id );
    }

    // Liens internes repeater (11_lieninternes)
    if ( ! get_field( '11_lieninternes', $page_id ) ) {
        $villes = [
            'Mérignac', 'Pessac', 'Talence', 'Bègles', "Villenave-d'Ornon",
            'Lormont', 'Cenon', 'Floirac', 'Gradignan', 'Le Bouscat',
            'Bruges', 'Eysines', 'Saint-Médard-en-Jalles', 'Blanquefort',
            'Libourne', 'Arcachon', 'DPE Bordeaux', 'DPE Mérignac',
            'Diagnostic amiante Bordeaux', 'Diagnostic plomb Bordeaux',
            'Diagnostic électrique Bordeaux',
        ];
        $rows = array_map( fn( $v ) => [ 'label' => $v, 'url' => '' ], $villes );
        update_field( '11_lieninternes', $rows, $page_id );
    }
} );
