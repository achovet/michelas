<?php
/** Accueil : contenu de la page « Accueil » si elle est remplie, sinon tout le contenu livré avec le thème. */
get_header();
$id = ( 'page' === get_option( 'show_on_front' ) ) ? (int) get_option( 'page_on_front' ) : 0;
michelas_afficher_page( 'accueil', $id );
get_footer();
