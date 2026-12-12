<?php
/**
 * Template part for displaying a post in archive view
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package iibpr_main
 */
?>

<article id="post-<?php the_ID(); ?>" <?php post_class('bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-lg transition-all duration-300 flex flex-col h-full'); ?>>

	<?php get_template_part( 'template-parts/cards/post-cover' ); ?>

	<!-- Content -->
	<div class="p-6 flex flex-col flex-1">
		<!-- Meta -->
		<div class="flex items-center gap-2 mb-3 flex-wrap">
			<?php
			$cats = get_the_category();
			if ( $cats ) :
			?>
			<span class="bg-iibpr-green/10 text-iibpr-green text-xs font-bold px-2 py-1 rounded-full">
				<?php echo esc_html( $cats[0]->name ); ?>
			</span>
			<?php endif; ?>
			<span class="text-gray-400 text-sm"><?php echo mb_strtolower( iibpr_date_pt( 'j \\d\\e F \\d\\e Y', get_the_time( 'U' ) ) ); ?></span>
		</div>

		<!-- Title -->
		<h2 class="text-lg font-bold text-iibpr-charcoal mb-2 font-serif">
			<a href="<?php the_permalink(); ?>" class="no-underline text-iibpr-charcoal hover:text-iibpr-green transition-colors">
				<?php the_title(); ?>
			</a>
		</h2>

		<!-- Excerpt -->
		<p class="text-gray-600 text-sm leading-relaxed flex-1">
			<?php echo esc_html( wp_trim_words( get_the_excerpt(), 20 ) ); ?>
		</p>

		<!-- Read More Link -->
		<a href="<?php the_permalink(); ?>" class="mt-4 text-iibpr-green font-semibold text-sm no-underline hover:underline inline-block">
			Ler mais →
		</a>
	</div>

</article><!-- #post-## -->
