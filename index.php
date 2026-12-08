<?php
/** Modèle de secours (articles, archives, recherche). */
get_header(); ?>
<main class="page-wp">
  <div class="wrap">
  <?php if ( have_posts() ) :
	while ( have_posts() ) : the_post(); ?>
    <article>
      <h1><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h1>
      <?php is_singular() ? the_content() : the_excerpt(); ?>
    </article>
  <?php endwhile;
  else : ?>
    <h1>Page introuvable</h1>
    <p><a href="<?php echo esc_url( home_url( '/' ) ); ?>">← Retour à l'accueil</a></p>
  <?php endif; ?>
  </div>
</main>
<?php get_footer();
