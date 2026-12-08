<?php
/** Pages. Les pages du site (devis, mentions) s'affichent même vides grâce au contenu du thème. */
get_header();
while ( have_posts() ) :
	the_post();
	$slug = get_post_field( 'post_name', get_the_ID() );
	if ( array_key_exists( $slug, michelas_pages_theme() ) ) {
		michelas_afficher_page( $slug, get_the_ID() );
	} else { ?>
<main class="page-wp">
  <div class="wrap">
    <h1><?php the_title(); ?></h1>
    <?php the_content(); ?>
  </div>
</main>
	<?php }
endwhile;
get_footer();
