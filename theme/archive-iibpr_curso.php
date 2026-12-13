<?php
/**
 * Archive: Courses
 * Redirects to the Cursos page template for a unified experience.
 */
get_header(); ?>

<main id="main" class="site-main">

	<?php
	$img     = get_template_directory_uri() . '/images/';
	$hero_bg = iibpr_get( 'iibpr_archive_curso_hero_bg' );
	?>
	<?php
	get_template_part( 'template-parts/page-hero', null, array(
		'id'        => 'archive-curso-hero',
		'modelo'    => 'foto',
		'etiqueta'  => 'Cursos',
		'titulo'    => iibpr_get( 'iibpr_archive_curso_hero_title', 'Nossos Cursos' ),
		'subtitulo' => iibpr_get( 'iibpr_archive_curso_hero_subtitle', 'Todas as formações disponíveis em psicomotricidade relacional.' ),
		'foto_foco' => '50% 10%',
		'foto'      => ( iibpr_get( 'iibpr_archive_curso_hero_bg' ) ?: $img . 'acoes/hero-cursos.jpg' ),
	) );
	?>

	<section class="section-padding bg-warm-white">
		<div class="container-narrow">
			<?php if ( have_posts() ) : ?>
			<div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-8">
				<?php while ( have_posts() ) : the_post(); ?>
					<?php get_template_part( 'template-parts/cards/course-card' ); ?>
				<?php endwhile; ?>
			</div>
			<?php the_posts_pagination( array( 'prev_text' => '&larr;', 'next_text' => '&rarr;' ) ); ?>
			<?php else : ?>
			<p class="text-center text-gray-500 text-lg">Nenhum curso disponível no momento.</p>
			<?php endif; ?>
		</div>
	</section>

</main>

<?php get_footer(); ?>
