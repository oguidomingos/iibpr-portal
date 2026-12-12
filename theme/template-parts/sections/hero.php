<?php
/**
 * Template Part: Hero Carousel — full-bleed background with overlay gradient.
 *
 * Uses the same carousel JS infrastructure (.carousel-wrapper / .carousel-track / .carousel-slide).
 */
$img = get_template_directory_uri() . '/images/';
$capas = $img . 'capas/';

// Default images per slide
$default_images = array(
	1 => $img . 'hero-slide-1.jpg',
	2 => $img . 'hero-slide-2.jpg',
	3 => $img . 'hero-slide-3.jpg',
	4 => $img . 'hero-slide-4.jpg',
	5 => $img . 'hero-slide-5.jpg',
);

// Slide defaults
$slide_defaults = array(
	1 => array(
		'tagline'   => 'Formação · Pesquisa · Extensão',
		'title'     => 'Instituto Ítalo Brasileiro de Psicologia da Relação',
		'subtitle'  => 'Formação em psicomotricidade relacional psicodinâmica para profissionais de todas as áreas.',
		'cutout'    => $capas . 'hero-casal.webp',
		'desc'      => '',
		'cta_label' => 'Conheça o IIBPR',
		'cta_url'   => '/sobre',
		'sec_label' => 'Ver Cursos',
		'sec_url'   => '/cursos',
	),
	2 => array(
		'tagline'   => 'Inscrições abertas',
		'title'     => 'Formação em Psicomotricidade Relacional',
		'subtitle'  => 'Turmas presenciais e online, com certificado. Veja as próximas datas e faça a sua inscrição.',
		'cutout'    => $capas . 'pessoa-2850.webp',
		'desc'      => '',
		'cta_label' => 'Quero Garantir Minha Vaga',
		'cta_url'   => '/cursos',
		'sec_label' => 'Conheça os Cursos',
		'sec_url'   => '/cursos',
	),
	3 => array(
		'tagline'   => 'Coordenadora Acadêmica',
		'title'     => 'Dra. Fabiane Alves Crispim',
		'cutout'    => $capas . 'pessoa-2845.webp',
		'subtitle'  => '"O corpo é o primeiro instrumento de aprendizagem da criança."',
		'desc'      => '',
		'cta_label' => 'Conheça a Equipe',
		'cta_url'   => '/sobre',
		'sec_label' => 'Ver Cursos',
		'sec_url'   => '/cursos',
	),
	4 => array(
		'tagline'   => 'Diretor do IIBPR',
		'title'     => 'Prof. Augusto Parras Albuquerque',
		'cutout'    => $capas . 'pessoa-2819.webp',
		'subtitle'  => '"A psicomotricidade relacional transforma vidas através do corpo."',
		'desc'      => '',
		'cta_label' => 'Conheça a Equipe',
		'cta_url'   => '/sobre',
		'sec_label' => 'Ver Cursos',
		'sec_url'   => '/cursos',
	),
	5 => array(
		'tagline'   => 'Mais de 25 anos dedicados à PR',
		'title'     => 'Conheça Nossos Fundadores',
		'cutout'    => $capas . 'pessoa-2871.webp',
		'subtitle'  => 'Referência na formação de psicomotricistas no Brasil e no mundo.',
		'desc'      => '',
		'cta_label' => 'Sobre o IIBPR',
		'cta_url'   => '/sobre',
		'sec_label' => 'Ver Programação',
		'sec_url'   => '/eventos',
	),
);

// Collect active slides
$slides = array();
for ( $s = 1; $s <= 5; $s++ ) {
	$d     = isset( $slide_defaults[ $s ] ) ? $slide_defaults[ $s ] : array();
	$title = iibpr_get( "iibpr_hero_slide_{$s}_title", isset( $d['title'] ) ? $d['title'] : '' );
	if ( ! $title ) continue;
	$slides[] = array(
		'image'     => iibpr_get( "iibpr_hero_slide_{$s}_image", isset( $d['image'] ) ? $d['image'] : '' ) ?: ( isset( $default_images[ $s ] ) ? $default_images[ $s ] : $default_images[1] ),
		'tagline'   => iibpr_get( "iibpr_hero_slide_{$s}_tagline", isset( $d['tagline'] ) ? $d['tagline'] : '' ),
		'title'     => $title,
		'subtitle'  => iibpr_get( "iibpr_hero_slide_{$s}_subtitle", isset( $d['subtitle'] ) ? $d['subtitle'] : '' ),
		'desc'      => iibpr_get( "iibpr_hero_slide_{$s}_desc", isset( $d['desc'] ) ? $d['desc'] : '' ),
		'cta_label' => iibpr_get( "iibpr_hero_slide_{$s}_cta_label", isset( $d['cta_label'] ) ? $d['cta_label'] : '' ),
		'cta_url'   => iibpr_get( "iibpr_hero_slide_{$s}_cta_url", isset( $d['cta_url'] ) ? $d['cta_url'] : '' ),
		'sec_label' => iibpr_get( "iibpr_hero_slide_{$s}_sec_label", isset( $d['sec_label'] ) ? $d['sec_label'] : '' ),
		'sec_url'   => iibpr_get( "iibpr_hero_slide_{$s}_sec_url", isset( $d['sec_url'] ) ? $d['sec_url'] : '' ),
		'cutout'    => iibpr_get( "iibpr_hero_slide_{$s}_cutout", isset( $d['cutout'] ) ? $d['cutout'] : '' ),
	);
}
$iibpr_brand = get_template_directory_uri() . '/images/brand/';

$total    = count( $slides );
$autoplay = absint( iibpr_get( 'iibpr_hero_autoplay', 6000 ) );
?>

<style>
	.iibpr-hero-slide{min-height:clamp(420px,50vh,560px);}
	.iibpr-hero-bg{position:absolute;inset:0;z-index:0;background:#14602b url('<?php echo esc_url( $capas . 'hero-gradiente.jpg' ); ?>') center/cover;}
	.iibpr-hero-tex{position:absolute;inset:0;z-index:1;opacity:.45;background:url('<?php echo esc_url( $capas . 'hero-padrao.webp' ); ?>') center/cover;}
	.iibpr-hero-wave{display:none;position:absolute;z-index:2;left:-60px;right:-60px;bottom:54px;height:104px;opacity:.32;background-repeat:no-repeat;background-position:center;background-size:contain;pointer-events:none;}
	/* centered container with side margins */
	.iibpr-hero-inner{position:relative;z-index:4;width:100%;max-width:1180px;margin:0 auto;padding:0 40px;
		display:flex;align-items:center;min-height:clamp(420px,50vh,560px);}
	.iibpr-hero-cut{position:absolute;z-index:3;right:2%;bottom:0;height:calc(100% - 72px);width:auto;max-width:42%;
		object-fit:contain;object-position:bottom;}
	.hero-slide-title{font-family:'Playfair Display',ui-serif,Georgia,serif;font-weight:600;letter-spacing:-.01em;}
	.iibpr-hero-textcol{padding:80px 0 48px;}
	.iibpr-hero-content{max-width:560px;}
	@media (max-width:1023px){
		.iibpr-hero-inner{padding:0 24px;}
		.iibpr-hero-cut{opacity:1;max-width:38%;right:1%;}
		.hero-slide-title{font-size:clamp(28px,5vw,40px);}
		.iibpr-hero-content{max-width:100%;}
		.iibpr-hero-textcol{padding:96px 0 44px;}
		.iibpr-hero-wave{bottom:34px;height:82px;}
	}

	/* ==========================================================
	   HERO MOBILE (<=768px) — 100svh, TEXTO em cima (fundo verde
	   da marca) e FOTO/RECORTE sempre ABAIXO, sem sobreposicao.
	   Autossuficiente: nao depende do Custom CSS ao vivo.
	   ========================================================== */
	@media (max-width:768px){
		.hero-carousel .carousel-track{align-items:stretch;}
		.hero-carousel .carousel-slide{display:flex;flex-direction:column;
			height:100vh;height:100svh;min-height:0 !important;background:#0a3a38;}
		.iibpr-hero-slide{
			display:flex !important;flex-direction:column;align-items:stretch !important;
			flex:1 1 auto;height:100%;min-height:0 !important;
			background:linear-gradient(160deg,#0a3a38 0%,#14432a 46%,#2e7d32 100%);
		}
		/* metade superior: fundo verde da marca + textura */
		.iibpr-hero-bg{inset:0;bottom:52vh;bottom:52svh;
			background:linear-gradient(160deg,#0a3a38 0%,#14432a 46%,#2e7d32 100%);}
		.iibpr-hero-tex{inset:0;bottom:52vh;bottom:52svh;background-size:220px auto;}
		.iibpr-hero-wave{display:none;}

		/* bloco de texto: primeiro (topo) */
		.iibpr-hero-inner{order:1;flex:1 1 auto;min-height:0 !important;
			display:flex;flex-direction:column;justify-content:flex-start;
			padding:88px 20px 16px;max-width:100%;overflow:hidden;}
		.iibpr-hero-textcol{order:1;padding:0 !important;max-width:100%;}

		/* FOTO de fundo (hero-slide-N.jpg) vira bloco normal na metade inferior */
		.hero-carousel .carousel-slide img:not(.iibpr-hero-cut){
			position:relative !important;inset:auto !important;order:2;
			flex:0 0 auto;width:100% !important;min-height:0 !important;
			height:52vh !important;height:52svh !important;
			object-fit:cover !important;object-position:center top !important;
			opacity:1 !important;z-index:1;display:block;}

		/* RECORTE (cutout): deixa de ser absolute e vai para a metade inferior */
		img.iibpr-hero-cut{position:static !important;order:2;display:block;
			margin:auto auto 0 !important;align-self:center;
			height:auto !important;width:auto !important;
			max-width:86% !important;max-height:48vh !important;max-height:48svh !important;
			object-fit:contain;object-position:bottom;opacity:1 !important;
			filter:drop-shadow(0 14px 30px rgba(0,0,0,.35));}

		/* tipografia e CTAs compactos */
		.hero-slide-title{font-size:26px;line-height:1.2;margin-bottom:8px;}
		.hero-slide-subtitle{font-size:14px;line-height:1.45;margin-bottom:4px;}
		.hero-carousel .hero-cta-primary,
		.hero-carousel .hero-cta-secondary{padding:10px 18px;font-size:14px;width:auto;display:inline-block;}
		.hero-carousel .carousel-slide .flex.gap-4{flex-direction:row;flex-wrap:wrap;gap:10px;margin-top:14px;}

		/* dots dentro do hero, sem faixa morta; setas ocultas */
		.iibpr-hero-dots{bottom:16px;}
		.carousel-btn-prev,.carousel-btn-next{display:none !important;}
	}
</style>

<section id="home" class="hero-carousel -mt-[72px] relative overflow-hidden">

	<div class="carousel-wrapper" data-autoplay="<?php echo esc_attr( $autoplay ); ?>">

		<!-- Track -->
		<div class="carousel-track" style="width: <?php echo $total * 100; ?>%;">
			<?php foreach ( $slides as $idx => $slide ) : ?>
			<div class="carousel-slide" data-slide="<?php echo $idx + 1; ?>" style="flex-basis: <?php echo 100 / $total; ?>%; width: <?php echo 100 / $total; ?>%;">
				<div class="relative overflow-hidden flex items-center iibpr-hero-slide">

					<!-- Brand background: green gradient + monogram texture + wave -->
					<div class="iibpr-hero-bg" aria-hidden="true"></div>
					<div class="iibpr-hero-tex" aria-hidden="true" ></div>
					<div class="iibpr-hero-wave" aria-hidden="true" style="background-image:url('<?php echo esc_url( $iibpr_brand . 'line-white.png' ); ?>');"></div>

					<?php if ( empty( $slide['cutout'] ) && ! empty( $slide['image'] ) ) : ?>
						<img src="<?php echo esc_url( $slide['image'] ); ?>" alt="" class="absolute inset-0 w-full h-full object-cover opacity-40" aria-hidden="true">
					<?php endif; ?>

					<!-- Centered container -->
					<div class="iibpr-hero-inner">

						<?php if ( ! empty( $slide['cutout'] ) ) : ?>
							<img src="<?php echo esc_url( $slide['cutout'] ); ?>" alt="" class="iibpr-hero-cut" aria-hidden="true">
						<?php endif; ?>

						<!-- Content -->
						<div class="relative z-10 w-full iibpr-hero-textcol<?php echo ! empty( $slide['cutout'] ) ? ' iibpr-hero-content' : ''; ?>">

						<?php if ( $slide['tagline'] ) : ?>
						<div class="inline-block bg-white/20 backdrop-blur-sm px-5 py-1.5 rounded-full text-sm font-medium mb-6 tracking-wide">
							<span class="text-white hero-slide-tagline"><?php echo esc_html( $slide['tagline'] ); ?></span>
						</div>
						<?php endif; ?>

						<h2 class="text-3xl md:text-4xl lg:text-5xl font-extrabold leading-tight mb-4 text-white font-serif hero-slide-title">
							<?php echo wp_kses_post( $slide['title'] ); ?>
						</h2>

						<?php if ( $slide['subtitle'] ) : ?>
						<p class="text-lg md:text-xl text-white/90 mb-4 max-w-xl hero-slide-subtitle">
							<?php echo wp_kses_post( $slide['subtitle'] ); ?>
						</p>
						<?php endif; ?>

						<?php if ( $slide['desc'] ) : ?>
						<p class="text-sm md:text-base text-white/75 mb-7 max-w-xl hero-slide-desc">
							<?php echo wp_kses_post( $slide['desc'] ); ?>
						</p>
						<?php endif; ?>

						<?php if ( $slide['cta_label'] || $slide['sec_label'] ) : ?>
						<div class="flex flex-col sm:flex-row gap-4 <?php echo $slide['desc'] ? '' : 'mt-8'; ?>">
							<?php if ( $slide['cta_label'] ) : ?>
							<a href="<?php echo esc_url( $slide['cta_url'] ); ?>"
							   class="hero-cta-primary bg-white text-iibpr-green px-8 py-3 rounded-full text-base font-bold hover:bg-gray-100 shadow-2xl transition-all hover:-translate-y-1 text-center no-underline inline-block">
								<?php echo esc_html( $slide['cta_label'] ); ?>
							</a>
							<?php endif; ?>
							<?php if ( $slide['sec_label'] ) : ?>
							<a href="<?php echo esc_url( $slide['sec_url'] ); ?>"
							   class="hero-cta-secondary border-2 border-white/70 text-white px-8 py-3 rounded-full text-base font-semibold hover:bg-white/10 transition-all text-center no-underline inline-block">
								<?php echo esc_html( $slide['sec_label'] ); ?>
							</a>
							<?php endif; ?>
						</div>
						<?php endif; ?>

					</div>

				</div><!-- /iibpr-hero-inner -->

				</div>

			</div>
			<?php endforeach; ?>
		</div>

		<?php if ( $total > 1 ) : ?>
		<!-- Navigation arrows -->
		<button class="carousel-btn-prev absolute left-4 md:left-8 top-1/2 -translate-y-1/2 z-20 w-12 h-12 rounded-full bg-white/20 backdrop-blur-sm hover:bg-white/40 flex items-center justify-center text-white transition-all" aria-label="Slide anterior">
			<svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
		</button>
		<button class="carousel-btn-next absolute right-4 md:right-8 top-1/2 -translate-y-1/2 z-20 w-12 h-12 rounded-full bg-white/20 backdrop-blur-sm hover:bg-white/40 flex items-center justify-center text-white transition-all" aria-label="Próximo slide">
			<svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
		</button>

		<!-- Dots -->
		<div class="iibpr-hero-dots absolute bottom-8 left-1/2 -translate-x-1/2 z-20 flex gap-3">
			<?php for ( $d = 0; $d < $total; $d++ ) : ?>
			<button class="carousel-dot w-3 h-3 rounded-full transition-all <?php echo $d === 0 ? 'bg-white w-8' : 'bg-white/50'; ?>"
			        aria-label="Slide <?php echo $d + 1; ?>" aria-selected="<?php echo $d === 0 ? 'true' : 'false'; ?>"></button>
			<?php endfor; ?>
		</div>
		<?php endif; ?>

	</div>

</section>
