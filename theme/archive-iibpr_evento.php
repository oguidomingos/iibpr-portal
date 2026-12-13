<?php
/**
 * Archive: Events
 */
get_header(); ?>

<main id="main" class="site-main">

	<?php
	$img     = get_template_directory_uri() . '/images/';
	$hero_bg = iibpr_get( 'iibpr_archive_evento_hero_bg' );
	?>
	<?php
	get_template_part( 'template-parts/page-hero', null, array(
		'id'        => 'archive-evento-hero',
		'modelo'    => 'foto',
		'etiqueta'  => 'Eventos',
		'titulo'    => iibpr_get( 'iibpr_archive_evento_hero_title', 'Eventos' ),
		'subtitulo' => iibpr_get( 'iibpr_archive_evento_hero_subtitle', 'Todos os eventos do IIBPR.' ),
		'foto_foco' => '50% 30%',
		'foto'      => ( iibpr_get( 'iibpr_archive_evento_hero_bg' ) ?: $img . 'acoes/hero-eventos.jpg' ),
	) );
	?>

	<section class="section-padding bg-warm-white">
		<div class="container-narrow">
			<?php if ( have_posts() ) : ?>
			<div class="grid md:grid-cols-3 gap-8">
				<?php while ( have_posts() ) : the_post(); ?>
					<?php get_template_part( 'template-parts/cards/event-card' ); ?>
				<?php endwhile; ?>
			</div>
			<?php the_posts_pagination( array( 'prev_text' => '&larr;', 'next_text' => '&rarr;' ) ); ?>
			<?php else : ?>
			<p class="text-center text-gray-500 text-lg">Nenhum evento disponível no momento.</p>
			<?php endif; ?>
		</div>
	</section>

</main>

<?php get_footer(); ?>
