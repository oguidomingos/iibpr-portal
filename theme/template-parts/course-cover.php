<?php
/**
 * Template Part: Capa IIBPR — dois modelos aprovados, 3:2 (600x400).
 *
 * Modelo C (cursos, eventos, produtos): pessoa recortada à direita sobre a capa-base verde.
 * Modelo B (posts e geral): foto inteira sobre fundo desfocado da própria foto + véu verde.
 *
 * O editor só preenche texto. A capa se escolhe sozinha:
 *   - 'pessoa' (código do recorte, ex. 2819 ou URL)  -> modelo C
 *   - 'photo'  (URL da imagem destacada)              -> modelo B
 *   - nenhum dos dois                                 -> modelo C com a capa-base limpa
 *
 * Uso:
 * get_template_part( 'template-parts/course-cover', null, array(
 *     'title'  => get_the_title(),
 *     'type'   => 'Online',          // etiqueta (modalidade / tipo)
 *     'level'  => 'Pós-Graduação',   // opcional, entra na etiqueta
 *     'date'   => '12 Mar 2027',     // opcional, linha acima da etiqueta
 *     'photo'  => $url,              // opcional -> modelo B
 *     'pessoa' => '2819',            // opcional -> modelo C
 * ) );
 *
 * @package iibpr_main
 */

$args = wp_parse_args( $args, array(
	'title'      => '',
	'level'      => '',
	'type'       => '',
	'photo'      => '',
	'pessoa'     => '',
	'kicker'     => '',
	'aspect'     => '',     // '' = card 3:2 ; 'hero' = faixa larga (página do curso)
	'show_title' => true,   // false = só logo centralizado
	'date'       => '',
) );

$title      = (string) $args['title'];
$level      = (string) $args['level'];
$type       = (string) $args['type'];
$photo      = (string) $args['photo'];
$pessoa     = (string) $args['pessoa'];
$aspect     = (string) $args['aspect'];
$show_title = (bool) $args['show_title'];
$date       = (string) $args['date'];

if ( ! $title ) {
	return;
}

$capas = get_template_directory_uri() . '/images/capas/';
$logo  = get_template_directory_uri() . '/images/iibpr-logo.svg';

// Recorte: aceita URL completa ou o código (arquivo pessoa-CODIGO.webp). Sem escolha, alterna de forma estável pelo título.
if ( $pessoa && 0 === strpos( $pessoa, 'http' ) ) {
	$pessoa_url = $pessoa;
} else {
	$codigos = function_exists( 'iibpr_capa_recortes' ) ? iibpr_capa_recortes() : array( '2819' );
	if ( ! $pessoa || ! in_array( $pessoa, $codigos, true ) ) {
		$pessoa = $codigos[ abs( crc32( $title ) ) % count( $codigos ) ];
	}
	$pessoa_url = $capas . 'pessoa-' . $pessoa . '.webp';
}

$modelo = $photo ? 'b' : 'c';
// Maior palavra do título define o tamanho: palavras longas (ex.: "Psicomotricidade") cabem sem quebrar no meio.
$maior = 0;
foreach ( preg_split( '/\s+/u', $title ) as $palavra ) {
	$maior = max( $maior, mb_strlen( $palavra ) );
}
$escala = $maior >= 16 ? 4.6 : ( $maior >= 13 ? 5.2 : ( $maior >= 11 ? 5.8 : 6.4 ) );
$etiqueta = trim( $level . ( ( $level && $type ) ? ' · ' : '' ) . $type );

// CSS uma vez por request. Tudo em cqw: a capa escala igual em card, hero e mobile.
static $iibpr_cover_css_done = false;
if ( ! $iibpr_cover_css_done ) :
	$iibpr_cover_css_done = true;
	?>
	<style id="iibpr-cover-styles">
		.iibpr-cover{position:relative;width:100%;height:100%;aspect-ratio:3/2;overflow:hidden;color:#fff;
			isolation:isolate;border-radius:inherit;container-type:inline-size;background:#2f8a3f;
			font-family:"Inter",ui-sans-serif,system-ui,sans-serif;}
		.iibpr-cover>*{position:absolute}
		.iibpr-cover-fill{aspect-ratio:3/2;width:100%;overflow:hidden;}
		.iibpr-cover-fill .iibpr-cover{height:100%;aspect-ratio:auto;}
		.iibpr-cover--hero{aspect-ratio:auto;height:auto;min-height:clamp(300px,38vh,420px);}
		.iibpr-cover__logo{left:7cqw;top:6.5cqw;height:5.4cqw;width:auto;max-width:none;filter:brightness(0) invert(1);opacity:.95;z-index:6}
		.iibpr-cover__title{left:7cqw;bottom:21cqw;margin:0;z-index:6;font-family:"Playfair Display",ui-serif,Georgia,serif;
			font-weight:600;font-size:6.4cqw;line-height:1.1;color:#fff;overflow-wrap:normal;word-break:normal;hyphens:manual;
			display:-webkit-box;-webkit-line-clamp:4;-webkit-box-orient:vertical;overflow:hidden;text-shadow:0 .4cqw 2.4cqw rgba(0,0,0,.18)}
		.iibpr-cover__date{left:7cqw;max-width:49cqw;white-space:nowrap;bottom:14.5cqw;z-index:6;font-size:3.1cqw;font-weight:500;opacity:.95;line-height:1}
		.iibpr-cover__tag{left:7cqw;bottom:6.5cqw;z-index:6;font-size:3cqw;font-weight:500;line-height:1;background:rgba(255,255,255,.2);
			padding:.9cqw 2.6cqw;border-radius:99px;max-width:60cqw;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
		/* Modelo C */
		.iibpr-cover--c{background:#2f8a3f url('<?php echo esc_url( $capas . 'capa-base.jpg' ); ?>') center/cover}
		.iibpr-cover--c .iibpr-cover__title{width:49cqw;font-size:6cqw}
		.iibpr-cover__pessoa{right:3cqw;bottom:0;height:90%;width:auto;max-width:42cqw;object-fit:contain;object-position:bottom right;z-index:3}
		/* Modelo B */
		.iibpr-cover__bg{inset:-8%;width:116%;height:116%;object-fit:cover;filter:blur(16px) saturate(1.1);z-index:1}
		.iibpr-cover__fg{top:0;bottom:0;left:50%;transform:translateX(-50%);height:100%;width:auto;max-width:100%;object-fit:contain;z-index:2}
		.iibpr-cover__veu{inset:0;z-index:4;background:linear-gradient(to top,rgba(14,80,34,.96) 0%,rgba(30,120,48,.62) 48%,rgba(30,120,48,.10) 100%)}
		.iibpr-cover--b .iibpr-cover__title{right:7cqw}
		.iibpr-cover__center{inset:0;z-index:5;display:flex;align-items:center;justify-content:center}
		.iibpr-cover__center img{height:14cqw;width:auto;filter:brightness(0) invert(1);opacity:.95}
		/* faixa larga (hero da página do curso): unidades fixas, pois cqw de um banner de 1440px estoura */
		.iibpr-cover--hero{container-type:normal;padding-top:72px}
		.iibpr-cover--hero .iibpr-cover__logo{left:max(24px,calc((100% - 1024px)/2));top:104px;height:30px}
		.iibpr-cover--hero .iibpr-cover__title{left:max(24px,calc((100% - 1024px)/2));bottom:auto;top:152px;width:min(560px,56%);
			font-size:clamp(26px,3.2vw,40px);-webkit-line-clamp:3}
		.iibpr-cover--hero .iibpr-cover__date{left:max(24px,calc((100% - 1024px)/2));bottom:auto;top:auto;
			bottom:68px;font-size:15px;max-width:none}
		.iibpr-cover--hero .iibpr-cover__tag{left:max(24px,calc((100% - 1024px)/2));bottom:28px;font-size:14px;padding:6px 16px;max-width:none}
		.iibpr-cover--hero .iibpr-cover__pessoa{height:calc(100% - 72px);right:max(24px,calc((100% - 1024px)/2));bottom:0;max-width:none;width:auto}
		.iibpr-cover--hero.iibpr-cover--b .iibpr-cover__title{right:auto}
	</style>
	<?php
endif;
?>

<div class="iibpr-cover iibpr-cover--<?php echo esc_attr( $modelo ); ?><?php echo 'hero' === $aspect ? ' iibpr-cover--hero' : ''; ?>" role="img" aria-label="<?php echo esc_attr( $title ); ?>">

	<?php if ( 'b' === $modelo ) : ?>
		<img class="iibpr-cover__bg" src="<?php echo esc_url( $photo ); ?>" alt="" loading="lazy" decoding="async" aria-hidden="true">
		<img class="iibpr-cover__fg" src="<?php echo esc_url( $photo ); ?>" alt="" loading="lazy" decoding="async">
		<div class="iibpr-cover__veu"></div>
	<?php elseif ( $show_title ) : ?>
		<img class="iibpr-cover__pessoa" src="<?php echo esc_url( $pessoa_url ); ?>" alt="" loading="lazy" decoding="async">
	<?php endif; ?>

	<?php if ( $show_title ) : ?>
		<img class="iibpr-cover__logo" src="<?php echo esc_url( $logo ); ?>" alt="IIBPR">
		<h3 class="iibpr-cover__title" style="font-size:<?php echo esc_attr( $escala ); ?>cqw"><?php echo esc_html( $title ); ?></h3>
		<?php if ( $date ) : ?><div class="iibpr-cover__date"><?php echo esc_html( $date ); ?></div><?php endif; ?>
		<?php if ( $etiqueta ) : ?><div class="iibpr-cover__tag"><?php echo esc_html( $etiqueta ); ?></div><?php endif; ?>
	<?php else : ?>
		<div class="iibpr-cover__center"><img src="<?php echo esc_url( $logo ); ?>" alt="IIBPR"></div>
	<?php endif; ?>
</div>
