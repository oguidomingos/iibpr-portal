<?php
/**
 * Template Part: Featured Courses — with real course photos
 */
$selected_course_ids = array_values( array_filter( array_map(
	'absint',
	array(
		iibpr_get( 'iibpr_home_featured_course_1', 0 ),
		iibpr_get( 'iibpr_home_featured_course_2', 0 ),
		iibpr_get( 'iibpr_home_featured_course_3', 0 ),
		iibpr_get( 'iibpr_home_featured_course_4', 0 ),
	)
) ) );

$query_args = array(
	'post_type'      => 'iibpr_curso',
	'posts_per_page' => 4,
);

if ( ! empty( $selected_course_ids ) ) {
	$query_args['post__in'] = $selected_course_ids;
	$query_args['orderby']  = 'post__in';
} else {
	$query_args['meta_key']   = '_iibpr_course_featured';
	$query_args['meta_value'] = '1';
	$query_args['orderby']    = 'menu_order date';
	$query_args['order']      = 'ASC';
}

$courses = new WP_Query( $query_args );

// Fallback: if no featured courses, show the 4 most recent
if ( ! $courses->have_posts() ) {
	$courses = new WP_Query( array(
		'post_type'      => 'iibpr_curso',
		'posts_per_page' => 4,
		'orderby'        => 'date',
		'order'          => 'DESC',
	) );
}

$has_cpt_courses = $courses->have_posts();

// Fallback do Customizer: sem flyers datados hardcoded — usamos a capa
// branded do tema (template-parts/course-cover) quando nao ha imagem
// definida no Customizer.
?>
<section id="cursos-destaque" class="section-padding bg-gray-50">
	<div class="container-narrow">

		<div class="text-center mb-14 fade-up">
			<p class="section-label home-courses-label"><?php echo esc_html( iibpr_get( 'iibpr_home_courses_label', 'Formação' ) ); ?></p>
			<h2 class="section-title home-courses-title"><?php echo wp_kses_post( iibpr_get( 'iibpr_home_courses_title', 'Cursos em Destaque' ) ); ?></h2>
			<p class="section-subtitle home-courses-subtitle"><?php echo wp_kses_post( iibpr_get( 'iibpr_home_courses_subtitle', 'Formações reconhecidas para profissionais que querem fazer a diferença.' ) ); ?></p>
		</div>

		<?php if ( $has_cpt_courses ) : ?>
		<style>#cursos-destaque .iibpr-cover__title{font-size:clamp(18px,2vw,24px)!important;}
		#cursos-destaque .iibpr-cover__content{padding:12px 16px 18px!important;}
		#cursos-destaque .iibpr-cover__rule{margin-bottom:6px!important;}</style>
		<div class="grid sm:grid-cols-2 gap-6">
			<?php while ( $courses->have_posts() ) : $courses->the_post(); ?>
				<?php get_template_part( 'template-parts/cards/course-card' ); ?>
			<?php endwhile; wp_reset_postdata(); ?>
		</div>
		<?php else : ?>
		<!-- Fallback: Customizer courses with real photos -->
		<div class="grid md:grid-cols-3 gap-8">
			<?php for ( $i = 1; $i <= 3; $i++ ) :
				$title = iibpr_get( "iibpr_course_{$i}_title" );
				$badge = iibpr_get( "iibpr_course_{$i}_badge" );
				$hours = iibpr_get( "iibpr_course_{$i}_hours" );
				$desc  = iibpr_get( "iibpr_course_{$i}_desc" );
				$price = iibpr_get( "iibpr_course_{$i}_price" );
				$cta   = iibpr_get( "iibpr_course_{$i}_cta" );
				$url   = iibpr_get( "iibpr_course_{$i}_url" );
				$image = iibpr_get( "iibpr_course_{$i}_image" );
				if ( ! $title ) continue;
			?>
			<article class="course-card h-full flex flex-col fade-up fade-up-delay-<?php echo $i; ?>">
				<div class="course-card-media aspect-[3/2] overflow-hidden iibpr-cover-fill">
					<?php if ( $image ) : ?>
					<img src="<?php echo esc_url( $image ); ?>" alt="<?php echo esc_attr( $title ); ?>"
					     class="course-card-image transition-transform duration-300" loading="lazy">
					<?php else :
						// Capa branded do tema (sem flyers datados).
						get_template_part( 'template-parts/course-cover', null, array(
							'title' => $title,
							'level' => $badge,
							'date'  => $hours,
						) );
					endif; ?>
				</div>
				<div class="p-6 flex flex-col flex-1">
					<div class="flex items-center justify-between mb-3">
						<?php if ( $badge ) : ?>
						<span class="course-card-badge bg-green-100 text-green-700"><?php echo esc_html( $badge ); ?></span>
						<?php endif; ?>
						<?php if ( $hours ) : ?>
						<span class="text-sm font-semibold text-iibpr-green"><?php echo esc_html( $hours ); ?></span>
						<?php endif; ?>
					</div>
					<h3 class="text-xl font-bold text-gray-900 mb-3"><?php echo esc_html( $title ); ?></h3>
					<p class="text-gray-600 text-sm leading-relaxed flex-1"><?php echo wp_kses_post( $desc ); ?></p>
					<div class="mt-6 flex items-center justify-between">
						<?php if ( $price ) : ?>
						<span class="text-xl font-extrabold text-gray-900"><?php echo esc_html( $price ); ?></span>
						<?php else : ?>
						<span></span>
						<?php endif; ?>
						<?php if ( $cta && $url ) : ?>
						<a href="<?php echo esc_url( $url ); ?>" class="btn-primary text-sm py-2 px-5"><?php echo esc_html( $cta ); ?></a>
						<?php endif; ?>
					</div>
				</div>
			</article>
			<?php endfor; ?>
		</div>
		<?php endif; ?>

		<div class="text-center mt-12 fade-up">
			<a href="<?php echo esc_url( site_url( '/cursos' ) ); ?>" class="btn-secondary">
				Ver Todos os Cursos
			</a>
		</div>

	</div>
</section>
