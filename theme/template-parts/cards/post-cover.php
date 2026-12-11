<?php
/**
 * Capa de post (modelo B ou C do sistema de capas), 3:2.
 * Usada em page-blog.php e template-parts/content/content-excerpt.php.
 */
$cats = get_the_category();
?>
<a href="<?php the_permalink(); ?>" class="block relative aspect-[3/2] overflow-hidden flex-shrink-0 iibpr-cover-fill no-underline" tabindex="-1" aria-hidden="true">
	<?php
	get_template_part(
		'template-parts/course-cover',
		null,
		iibpr_capa_args( get_the_ID(), array(
			'type' => ( $cats ? $cats[0]->name : '' ),
		) )
	);
	?>
</a>
