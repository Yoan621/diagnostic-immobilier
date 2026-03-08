====================================================
PURE SCROLLYTELLING — Thème WordPress
auditetdiagnostics.fr
====================================================

PRÉREQUIS
---------
- WordPress 6.x
- ACF Pro (Advanced Custom Fields Pro) — requis pour les repeaters


INSTALLATION
------------
1. Dans WordPress : Apparence > Thèmes > Ajouter > Téléverser un thème
2. Sélectionner pure-scrollytelling.zip > Installer
3. Activer le thème


PAGE D'ACCUEIL STATIQUE
-----------------------
L'activation du thème crée automatiquement une page "Accueil" (slug: accueil)
et la définit comme page statique d'accueil.

Si ce n'est pas le cas, aller dans :
Réglages > Lecture > La page d'accueil affiche > Une page statique > Accueil


CHAMPS ACF — SYNCHRONISATION
------------------------------
Le dossier acf-json/ est inclus dans le thème.
ACF Pro le détecte automatiquement et propose la synchronisation.

1. Aller dans : ACF > Groupes de champs > onglet "Synchronisation"
2. Cocher "Champs — Page d'accueil" > Synchroniser
3. Les 10 champs sont maintenant disponibles dans l'éditeur de la page Accueil

Si ACF Pro n'est pas installé : le thème fonctionne intégralement avec
le contenu statique de fallback intégré à front-page.php.


CHAMPS ACF — CLÉS EXACTES (pour get_field())
---------------------------------------------
  2_localisation_en_tete              text     Badge héro
  1_h2_diagnostic_immobilier          text     Titre H1 héro
  6_pourquoi_choisir                  wysiwyg  Section "Pourquoi nous"
  3-h2_tous_les_diagnostics_couverts_ wysiwyg  Section diagnostics
  5_bloc_avis                         repeater Avis clients (client_name, rating, comment)
  7_faq                               text     Titre H2 FAQ
  8_accordeon_                        repeater Questions/Réponses FAQ (question, answer)
  9_trouvez_votre_diagnostic_         text     Titre H2 section SEO
  10_texte_votre_diagnostic           wysiwyg  Texte SEO Bordeaux
  11_lieninternes                     repeater Liens villes (label, url)


PRÉ-REMPLISSAGE DES CHAMPS
---------------------------
À l'activation, functions.php peuple automatiquement les champs ACF
si ACF Pro est actif (hook after_switch_theme).
Les 8 questions FAQ et les 21 villes sont insérées via update_field().

Si vous réactivez le thème et que les champs sont déjà remplis,
ils ne seront PAS écrasés (vérification get_field() avant update_field()).


MODIFIER LES FALLBACKS STATIQUES
----------------------------------
Si ACF Pro n'est pas actif, le contenu s'affiche depuis les fallbacks PHP.
Pour les modifier, éditer front-page.php :

  Ligne ~120  : fallback why-grid (section "Pourquoi nous")
  Ligne ~150  : fallback diag-grid (section diagnostics)
  Ligne ~240  : fallback reviews (5 avis Google)
  Ligne ~320  : fallback FAQ (8 questions)
  Ligne ~390  : fallback villes (21 liens)


ASSETS & CHEMINS
-----------------
Tous les assets sont dans assets/ :
  assets/css/style.css   — styles principaux
  assets/js/main.js      — animations, carousel, FAQ, etc.
  assets/images/         — logo.png, 2025-09-13.webp (image de fond)

Les background-image du héro et de la section villes sont injectés
via wp_add_inline_style() dans functions.php pour corriger les chemins
relatifs du CSS statique.


JS — VARIABLE GLOBALE (wp_localize_script)
-------------------------------------------
main.js reçoit l'objet PURE_THEME :
  PURE_THEME.assetsBase  — URL de base du dossier assets/
  PURE_THEME.seqBase     — URL du dossier assets/sequence/ (pour futurs frames)

Pour utiliser dans main.js :
  const frameUrl = PURE_THEME.seqBase + 'ezgif-frame-001.jpg';


SÉQUENCE D'IMAGES (optionnel)
------------------------------
Le thème est prêt pour une animation canvas avec frames d'images.
Si vous souhaitez l'ajouter :
1. Placer les images dans assets/sequence/ (ex : ezgif-frame-001.jpg...538)
2. Dans main.js, utiliser PURE_THEME.seqBase pour construire les URLs
3. La variable PURE_SEQ_BASE = PURE_THEME.seqBase est déjà transmise


DÉBOGAGE
---------
- Activer WP_DEBUG dans wp-config.php pour voir les erreurs PHP :
  define('WP_DEBUG', true);
  define('WP_DEBUG_LOG', true);

- Vérifier la console navigateur (F12) : aucune erreur JS ne doit apparaître
- Vérifier l'onglet Réseau : tous les assets doivent retourner 200
  (logo.png, style.css, main.js, 2025-09-13.webp)


VERSIONNER ACF JSON
--------------------
Le dossier acf-json/ doit être versionné dans Git.
Ne jamais modifier la config ACF depuis l'interface sans reporter dans acf-json/.


====================================================
