<?php
/**
 * Página 404: modelo "só texto" do hero + atalhos úteis.
 *
 * @package iibpr_main
 */
get_header();

?>
<main id="main" class="site-main">
<?php get_template_part( 'template-parts/page-hero', null, array(
	'id'        => 'erro-404',
	'modelo'    => 'texto',
	'etiqueta'  => 'Erro 404',
	'titulo'    => 'Não encontramos esta página',
	'subtitulo' => 'O endereço pode ter mudado ou o conteúdo foi removido. Veja os caminhos abaixo.',
) );
?>
	<section class="section-padding bg-warm-white">
		<div class="container-narrow text-center max-w-2xl mx-auto">
			<div class="max-w-md mx-auto mb-10"><?php get_search_form(); ?></div>
			<div class="flex flex-wrap justify-center gap-3">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="bg-iibpr-green text-white px-6 py-3 rounded-full font-semibold no-underline">Início</a>
				<a href="<?php echo esc_url( home_url( '/cursos/' ) ); ?>" class="px-6 py-3 rounded-full border border-iibpr-green text-iibpr-green font-semibold no-underline">Cursos</a>
				<a href="<?php echo esc_url( home_url( '/eventos/' ) ); ?>" class="px-6 py-3 rounded-full border border-iibpr-green text-iibpr-green font-semibold no-underline">Eventos</a>
				<a href="<?php echo esc_url( home_url( '/contato/' ) ); ?>" class="px-6 py-3 rounded-full border border-iibpr-green text-iibpr-green font-semibold no-underline">Falar com a gente</a>
			</div>
		</div>
	</section>
</main>
<?php
get_footer();
