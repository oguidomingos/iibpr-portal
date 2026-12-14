<?php
/**
 * Hero de página IIBPR (1440x475) — 3 modelos aprovados.
 *
 *   'casal'  : Home/Sobre. Casal recortado à direita (modelo institucional).
 *   'foto'   : Cursos, Eventos, Blog, Pesquisa. Foto lateral com degradê para o verde (qualquer orientação).
 *   'texto'  : Contato e páginas legais. Centralizado, sem imagem.
 *
 * O editor preenche: etiqueta, título, subtítulo, botão e (opcional) foto. O resto é template.
 *
 * Uso:
 * get_template_part( 'template-parts/page-hero', null, array(
 *     'id' => 'cursos-hero', 'modelo' => 'foto', 'etiqueta' => 'Cursos',
 *     'titulo' => '...', 'subtitulo' => '...', 'foto' => $url,
 *     'cta' => array( 'label' => 'Ver cursos', 'url' => '#cursos' ),
 * ) );
 *
 * @package iibpr_main
 */
$a = wp_parse_args( $args, array(
	'id' => '', 'modelo' => 'foto', 'etiqueta' => '', 'titulo' => '', 'subtitulo' => '',
	'foto' => '', 'cta' => array(), 'foto_foco' => '50% 30%',
) );
if ( ! $a['titulo'] ) {
	return;
}
$capas = get_template_directory_uri() . '/images/capas/';
$modelo = in_array( $a['modelo'], array( 'casal', 'foto', 'texto' ), true ) ? $a['modelo'] : 'foto';
if ( 'foto' === $modelo && ! $a['foto'] ) {
	$modelo = 'texto';  // sem foto não fica vazio: cai no modelo só texto.
}

static $iibpr_hero_css = false;
if ( ! $iibpr_hero_css ) :
	$iibpr_hero_css = true; ?>
	<style id="iibpr-page-hero-styles">
		.iibpr-hero{position:relative;overflow:hidden;color:#fff;margin-top:-72px;padding:72px 0 0;box-sizing:content-box;isolation:isolate;
			background:#14602b url('<?php echo esc_url( $capas . 'hero-gradiente.jpg' ); ?>') center/cover;font-family:"Inter",ui-sans-serif,system-ui,sans-serif}
		.iibpr-hero::before{content:"";position:absolute;inset:0;z-index:0;opacity:.45;background:url('<?php echo esc_url( $capas . 'hero-padrao.webp' ); ?>') center/cover}
		.iibpr-hero__in{position:relative;z-index:2;max-width:1024px;margin:0 auto;padding:56px 24px;min-height:331px;box-sizing:border-box;display:flex;flex-direction:column;justify-content:center;gap:14px}
		.iibpr-hero__tag{align-self:flex-start;font-size:14px;font-weight:500;background:rgba(255,255,255,.16);padding:8px 20px;border-radius:10px}
		.iibpr-hero__title{margin:0;max-width:720px;font-family:"Playfair Display",ui-serif,Georgia,serif;font-weight:600;font-size:clamp(28px,3.4vw,46px);line-height:1.1;letter-spacing:-.01em}
		.iibpr-hero__sub{margin:0;max-width:520px;font-size:clamp(16px,1.3vw,19px);line-height:1.45;opacity:.95}
		.iibpr-hero__cta{align-self:flex-start;margin-top:6px;display:inline-block;background:#fff;color:#14602b;font-weight:600;font-size:15px;padding:12px 28px;border-radius:99px;text-decoration:none}
		.iibpr-hero__cta:hover{background:#e9f5e4}
		.iibpr-hero__casal{position:absolute;z-index:1;right:max(24px,calc((100% - 1024px)/2 - 120px));bottom:0;height:calc(100% - 72px);width:auto}
		.iibpr-hero__foto{position:absolute;z-index:1;right:0;top:0;bottom:0;width:46%;height:100%;max-width:none;object-fit:cover;
			-webkit-mask-image:linear-gradient(to right,transparent 0,#000 38%);mask-image:linear-gradient(to right,transparent 0,#000 38%)}
		.iibpr-hero--texto .iibpr-hero__in{align-items:center;text-align:center}
		.iibpr-hero--texto .iibpr-hero__tag,.iibpr-hero--texto .iibpr-hero__cta{align-self:center}
		@media (max-width:767px){
			/* mobile: foto inteira no topo (proporção próxima da original, sem máscara) e texto abaixo, sobre o verde da marca */
			.iibpr-hero--foto{display:flex;flex-direction:column}
			.iibpr-hero--foto .iibpr-hero__foto{order:1;position:relative;width:calc(100% - 32px);height:230px;margin:14px 16px 0;border-radius:16px;
				-webkit-mask-image:none;mask-image:none;box-shadow:0 10px 30px rgba(0,0,0,.25)}
			.iibpr-hero--foto .iibpr-hero__in{order:2}
			.iibpr-hero__in{min-height:0;padding:26px 24px 36px;gap:12px}
			.iibpr-hero__title{font-size:30px}
			.iibpr-hero__sub{font-size:16px}
			.iibpr-hero--texto .iibpr-hero__in{padding-top:44px}
			.iibpr-hero__casal{position:relative;right:auto;display:block;height:280px;margin:-4px auto 0}
			.iibpr-hero--casal .iibpr-hero__in{padding-bottom:0}
		}
	</style>
<?php endif; ?>
<section <?php echo $a['id'] ? 'id="' . esc_attr( $a['id'] ) . '"' : ''; ?> class="iibpr-hero iibpr-hero--<?php echo esc_attr( $modelo ); ?>">
	<div class="iibpr-hero__in">
		<?php if ( $a['etiqueta'] ) : ?><span class="iibpr-hero__tag"><?php echo esc_html( $a['etiqueta'] ); ?></span><?php endif; ?>
		<h1 class="iibpr-hero__title page-hero-title"><?php echo esc_html( $a['titulo'] ); ?></h1>
		<?php if ( $a['subtitulo'] ) : ?><p class="iibpr-hero__sub page-hero-subtitle"><?php echo esc_html( $a['subtitulo'] ); ?></p><?php endif; ?>
		<?php if ( ! empty( $a['cta']['label'] ) && ! empty( $a['cta']['url'] ) ) : ?>
			<a class="iibpr-hero__cta" href="<?php echo esc_url( $a['cta']['url'] ); ?>"><?php echo esc_html( $a['cta']['label'] ); ?></a>
		<?php endif; ?>
	</div>
	<?php if ( 'casal' === $modelo ) : ?>
		<img class="iibpr-hero__casal" src="<?php echo esc_url( $capas . 'hero-casal.webp' ); ?>" alt="" loading="eager" decoding="async">
	<?php elseif ( 'foto' === $modelo ) : ?>
		<img class="iibpr-hero__foto" src="<?php echo esc_url( $a['foto'] ); ?>" alt="" style="object-position:<?php echo esc_attr( $a['foto_foco'] ); ?>" loading="eager" decoding="async">
	<?php endif; ?>
</section>
