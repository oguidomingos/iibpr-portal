<?php
/**
 * Template Part: Action Gallery — Real photos of the institute in action
 */
$img_base = get_template_directory_uri() . '/images/';
$gallery = array(
	// Só ações concretas (vivências, crianças brincando, grupos em atividade). Sem flyers, prints ou fotos posadas.
	array( 'src' => 'acoes/galeria-01-vivencia-tecidos.jpg', 'alt' => 'Vivência com tecidos', 'pos' => '50% 30%' ),
	array( 'src' => 'acoes/galeria-03-salto-criancas.jpg', 'alt' => 'Crianças em movimento', 'pos' => '50% 30%' ),
	array( 'src' => 'acoes/galeria-02-brincar-caixas.jpg', 'alt' => 'Brincar com caixas', 'pos' => '10% 30%' ),
	array( 'src' => 'acoes/galeria-04-hidro-grupo.jpg', 'alt' => 'Vivência em grupo na água', 'pos' => '50% 40%' ),
	array( 'src' => 'acoes/galeria-05-roda-vivencia.jpg', 'alt' => 'Roda de vivência', 'pos' => '50% 30%' ),
	array( 'src' => 'acoes/galeria-06-grupo-chao.jpg', 'alt' => 'Grupo em atividade', 'pos' => '50% 30%' ),
	array( 'src' => 'acoes/galeria-07-crianca-equilibrio.jpg', 'alt' => 'Equilíbrio e coordenação', 'pos' => '50% 30%' ),
	array( 'src' => 'acoes/galeria-09-plateia-ativa.jpg', 'alt' => 'Participantes em atividade', 'pos' => '10% 30%' ),
	array( 'src' => 'acoes/galeria-08-seminario-mesa.jpg', 'alt' => 'Debate no seminário', 'pos' => '50% 30%' ),
);
?>
<style>
	/* Grade fechada de 9 fotos: a primeira é grande (2x2). Sem depender de classes do Tailwind. */
	.iibpr-gal{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:12px}
	.iibpr-gal__item{position:relative;overflow:hidden;border-radius:12px;aspect-ratio:1/1;min-width:0}
	.iibpr-gal__item img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;display:block}
	.iibpr-gal__item--big{grid-column:span 2;grid-row:span 2}
	@media (min-width:640px) and (max-width:1023px){.iibpr-gal{grid-template-columns:repeat(3,minmax(0,1fr))}.iibpr-gal__item--big{grid-column:span 3;grid-row:span 1;aspect-ratio:16/9}}
	@media (min-width:1024px){.iibpr-gal{grid-template-columns:repeat(4,minmax(0,1fr))}}
</style>
<section class="py-20 px-4 md:px-8 bg-gray-50">
	<div class="max-w-6xl mx-auto">

		<div class="text-center mb-14 fade-up">
			<p class="section-label">Em Ação</p>
			<h2 class="section-title">O IIBPR em Movimento</h2>
			<p class="section-subtitle">Formações, seminários, workshops e vivências — momentos reais da nossa comunidade.</p>
		</div>

		<!-- Photo grid — magazine style -->
		<div class="iibpr-gal fade-up">
			<?php foreach ( $gallery as $i => $photo ) :
			?>
			<div class="iibpr-gal__item<?php echo 0 === $i ? ' iibpr-gal__item--big' : ''; ?> group relative overflow-hidden rounded-xl">
				<img src="<?php echo esc_url( $img_base . $photo['src'] ); ?>" alt="<?php echo esc_attr( $photo['alt'] ); ?>"
				     class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700" style="object-position:<?php echo esc_attr( $photo['pos'] ); ?>" loading="lazy" decoding="async">
				<div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-end p-4">
					<span class="text-white text-sm font-medium"><?php echo esc_html( $photo['alt'] ); ?></span>
				</div>
			</div>
			<?php endforeach; ?>
		</div>

	</div>
</section>
