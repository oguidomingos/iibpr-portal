<?php
/**
 * The template for displaying search results pages
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/#search-result
 *
 * @package iibpr_main
 */

get_header();

?>
<main id="main" class="site-main">
<?php get_template_part( 'template-parts/page-hero', null, array(
	'id'        => 'busca-hero',
	'modelo'    => 'texto',
	'etiqueta'  => 'Busca',
	/* translators: %s: termo buscado */
	'titulo'    => sprintf( 'Resultados para "%s"', get_search_query() ),
	'subtitulo' => have_posts() ? '' : 'Nada encontrado. Tente outras palavras.',
) );
?>
	<section class="section-padding bg-warm-white">
		<div class="container-narrow">
		<?php if ( have_posts() ) : ?>
			<div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-8">
				<?php while ( have_posts() ) : the_post(); get_template_part( 'template-parts/content/content', 'excerpt' ); endwhile; ?>
			</div>
			<div class="mt-10 text-center"><?php the_posts_pagination( array( 'mid_size' => 1, 'prev_text' => '&larr; Anterior', 'next_text' => 'Próximo &rarr;' ) ); ?></div>
		<?php else : ?>
			<div class="max-w-md mx-auto text-center"><?php get_search_form(); ?></div>
		<?php endif; ?>
		</div>
	</section>
</main>
<?php
get_footer();
