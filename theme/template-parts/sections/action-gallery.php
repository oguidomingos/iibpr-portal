<?php
/**
 * Template Part: Action Gallery — Real photos of the institute in action
 */
$img_base = get_template_directory_uri() . '/images/';
$gallery = array(
	// Só fotos reais (sem flyers datados). A primeira é a grande (2x2). 9 itens = grade fechada em 2, 3 e 4 colunas.
	array( 'src' => 'acao-formacao-3.jpg',  'alt' => 'Formação presencial',      'pos' => '50% 35%' ),
	array( 'src' => 'acao-movimento-1.jpg', 'alt' => 'Vivência corporal',        'pos' => '50% 40%' ),
	array( 'src' => 'acao-movimento-2.jpg', 'alt' => 'Brincar e movimento',      'pos' => '50% 35%' ),
	array( 'src' => 'acao-grupo-5.jpg',     'alt' => 'Atividade em grupo',       'pos' => '50% 35%' ),
	array( 'src' => 'acao-grupo-6.jpg',     'alt' => 'Vivência em grupo',        'pos' => '50% 35%' ),
	array( 'src' => 'acao-movimento-3.jpg', 'alt' => 'Psicomotricidade em ação', 'pos' => '50% 40%' ),
	array( 'src' => 'acao-movimento-4.jpg', 'alt' => 'Jogo e relação',           'pos' => '50% 40%' ),
	array( 'src' => 'acao-grupo-1.jpg',     'alt' => 'Formação em grupo',        'pos' => '50% 30%' ),
	array( 'src' => 'acao-grupo-2.jpg',     'alt' => 'Momento de grupo',         'pos' => '50% 30%' ),
);
?>
<style>
	/* 9 fotos = grade fechada: 4 colunas (1 grande 2x2 + 8 = 4x3), 2 colunas no mobile (grande ocupa a linha) */
	.iibpr-gal{display:grid;grid-template-columns:repeat(2,1fr);grid-auto-rows:1fr;gap:12px}
	.iibpr-gal__item{aspect-ratio:1/1}
	.iibpr-gal__item img{width:100%;height:100%;object-fit:cover;display:block}
	.iibpr-gal__item--big{grid-column:span 2;grid-row:span 2}
	@media (min-width:1024px){.iibpr-gal{grid-template-columns:repeat(4,1fr)}}
	@media (min-width:640px) and (max-width:1023px){.iibpr-gal{grid-template-columns:repeat(3,1fr)}.iibpr-gal__item--big{grid-column:span 3;grid-row:span 1;aspect-ratio:16/9}}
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
