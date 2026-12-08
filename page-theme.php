<?php
/** Page de secours (?michelas=...) quand la page WordPress n'existe pas. */
get_header();
michelas_afficher_page( get_query_var( 'michelas_page' ) );
get_footer();
