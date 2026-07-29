<?php
/**
 * Conteúdo padrão de páginas (usado por page.php).
 */
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'max-w-5xl mx-auto px-4 md:px-8 py-10 md:py-14' ); ?>>
	<?php if ( ! is_front_page() ) : ?>
		<header class="mb-8">
			<h1 class="text-3xl md:text-4xl font-extrabold text-gray-900"><?php the_title(); ?></h1>
		</header>
	<?php endif; ?>

	<div class="entry-content prose max-w-none">
		<?php the_content(); ?>
	</div>
</article>
