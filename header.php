<?php
/** En-tête du site MICHELAS */
$tel = michelas_mod( 'telephone' );
$tel_lien = '+33' . substr( preg_replace( '/\D/', '', $tel ), 1 );
$devis = michelas_page_url( 'demande-de-devis' );
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<header class="entete">
  <div class="wrap">
    <a class="logo" href="<?php echo esc_url( michelas_lien_ancre( 'accueil' ) ); ?>" aria-label="MICHELAS, retour à l'accueil">
      <img src="<?php echo esc_url( michelas_logo_url() ); ?>" alt="Entreprise MICHELAS" width="700" height="438">
      <small>Charpente<br>Couverture<br>Zinguerie</small>
    </a>
    <nav class="nav" aria-label="Navigation principale">
      <?php
      if ( has_nav_menu( 'principal' ) ) {
        wp_nav_menu( array( 'theme_location' => 'principal', 'container' => false, 'items_wrap' => '%3$s', 'depth' => 1, 'walker' => new Michelas_Walker_Liens() ) );
      } else {
        foreach ( michelas_menu_defaut() as $ancre => $libelle ) {
          echo '<a href="' . esc_url( michelas_lien_ancre( $ancre ) ) . '">' . esc_html( $libelle ) . '</a>' . "\n";
        }
      }
      ?>
    </nav>
    <div class="appel">
      <a class="appel-tel" href="tel:<?php echo esc_attr( $tel_lien ); ?>" aria-label="Appeler le <?php echo esc_attr( $tel ); ?>">
        <svg viewBox="0 0 24 24" width="20" height="20" fill="currentColor" aria-hidden="true"><path d="M6.6 10.8a15.1 15.1 0 0 0 6.6 6.6l2.2-2.2a1 1 0 0 1 1-.25 11.4 11.4 0 0 0 3.6.57 1 1 0 0 1 1 1V20a1 1 0 0 1-1 1A17 17 0 0 1 3 4a1 1 0 0 1 1-1h3.5a1 1 0 0 1 1 1c0 1.25.2 2.45.57 3.6a1 1 0 0 1-.25 1z"/></svg>
        <?php echo esc_html( $tel ); ?>
      </a>
      <a class="appel-cta" href="<?php echo esc_url( $devis ); ?>">Demander un devis →</a>
    </div>
  </div>
</header>
