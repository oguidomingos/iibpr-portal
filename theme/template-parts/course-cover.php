<?php
/**
 * Template Part: Course Cover — Branded cover for courses/events.
 *
 * Cohesive IIBPR cover model: organic green gradient + texture + concentric-ring
 * "movement" motif (Playfair Display title). Works as a graphic cover (no photo)
 * or as a photo cover (pass 'photo' => URL) with the brand gradient overlay.
 *
 * Usage:
 * get_template_part( 'template-parts/course-cover', null, array(
 *     'title' => get_the_title(),
 *     'level' => 'Básico',   // optional
 *     'type'  => 'Online',    // optional
 *     'photo' => $url,        // optional — switches to photo mode
 *     'kicker'=> 'Formação',  // optional eyebrow
 * ) );
 *
 * @package iibpr_main
 */

$args = wp_parse_args( $args, array(
	'title'  => '',
	'level'  => '',
	'type'   => '',
	'photo'  => '',
	'kicker' => '',
	'aspect' => '',  // '' = 3:2 card; 'hero' = wide short band
	'show_title' => true, // false = banner mode (centered logo, no title) for cards
	'date'  => '',  // linha de data/meta exibida sob o título
) );

$title  = (string) $args['title'];
$level  = (string) $args['level'];
$type   = (string) $args['type'];
$photo  = (string) $args['photo'];
$kicker = (string) $args['kicker'];
$aspect = (string) $args['aspect'];
$show_title = (bool) $args['show_title'];
$date   = (string) $args['date'];

if ( ! $title ) {
	return;
}

$img_base = get_template_directory_uri() . '/images/';
$texture  = $img_base . 'brand/texture-1.png';   // IIBPR monogram pattern
$wave     = $img_base . 'brand/line-white.png';  // brand movement wave
$logo     = $img_base . 'iibpr-logo.svg';        // brand logo (rendered white via CSS)

// Print the cover CSS only once per request.
static $iibpr_cover_css_done = false;
if ( ! $iibpr_cover_css_done ) :
	$iibpr_cover_css_done = true;
	?>
	<style id="iibpr-cover-styles">
		.iibpr-cover{position:relative;width:100%;height:100%;min-height:0;aspect-ratio:3/2;
			overflow:hidden;display:flex;flex-direction:column;justify-content:flex-end;
			color:#fff;isolation:isolate;border-radius:inherit;
			font-family:"Inter",ui-sans-serif,system-ui,sans-serif;}
		/* media box: guaranteed 3:2 (não depende da classe Tailwind aspect-[3/2]) */
		.iibpr-cover-fill{aspect-ratio:3/2;width:100%;overflow:hidden;}
		.iibpr-cover-fill .iibpr-cover{height:100%;aspect-ratio:auto;}
		/* hero band: wide and short (single course/event page) */
		.iibpr-cover--hero{aspect-ratio:auto;height:auto;min-height:clamp(300px,38vh,420px);}
		/* base: diagonal organic gradient charcoal -> greens */
		.iibpr-cover__bg{position:absolute;inset:0;z-index:0;
			background:linear-gradient(135deg,#404856 0%,#3f5a35 42%,#5A9A42 74%,#6CB350 100%);}
		/* soft radial glow upper-left for depth */
		.iibpr-cover__glow{position:absolute;inset:0;z-index:1;
			background:radial-gradient(120% 90% at 12% 8%,rgba(166,209,108,.38),transparent 55%);}
		/* paper/organic texture */
		.iibpr-cover__texture{position:absolute;inset:0;z-index:2;mix-blend-mode:soft-light;
			opacity:.14;background-size:380px auto;background-position:center;background-repeat:repeat;}
		/* brand wave — "movimento em relação" */
		.iibpr-cover__wave{position:absolute;z-index:2;left:-30px;right:-30px;bottom:74px;height:96px;
			opacity:.5;background-repeat:no-repeat;background-size:contain;background-position:center;
			pointer-events:none;}
		/* photo mode */
		.iibpr-cover__photo{position:absolute;inset:0;z-index:1;background-size:cover;background-position:center;}
		.iibpr-cover__photo-overlay{position:absolute;inset:0;z-index:2;
			background:linear-gradient(135deg,rgba(64,72,86,.88) 0%,rgba(58,90,42,.82) 100%);}
		/* legibility scrim at bottom */
		.iibpr-cover__scrim{position:absolute;inset:0;z-index:3;
			background:linear-gradient(to top,rgba(34,40,32,.55) 0%,transparent 55%);}
		/* top row */
		.iibpr-cover__top{position:absolute;top:20px;left:22px;right:22px;z-index:5;
			display:flex;align-items:center;justify-content:space-between;gap:10px;}
		.iibpr-cover__brand{font-weight:800;letter-spacing:.3em;font-size:13px;color:rgba(255,255,255,.95);
			flex:0 0 auto;}
		/* brand logo (white) */
		.iibpr-cover__logo{height:24px;width:auto;flex:0 0 auto;filter:brightness(0) invert(1);opacity:.95;}
		/* banner mode: centered logo, no title */
		.iibpr-cover__center{position:absolute;inset:0;z-index:4;display:flex;align-items:center;justify-content:center;padding:18px;}
		.iibpr-cover__center img{height:clamp(40px,9vw,64px);width:auto;max-width:62%;filter:brightness(0) invert(1);opacity:.95;
			filter:brightness(0) invert(1) drop-shadow(0 2px 10px rgba(0,0,0,.35));}
		.iibpr-cover__badge{background:#A6D16C;color:#2b3320;font-weight:700;font-size:11px;
			letter-spacing:.02em;padding:5px 12px;border-radius:999px;white-space:nowrap;flex:0 1 auto;
			max-width:64%;overflow:hidden;text-overflow:ellipsis;box-shadow:0 2px 10px rgba(0,0,0,.18);}
		/* content */
		.iibpr-cover__content{position:relative;z-index:5;padding:14px 18px 20px;}
		.iibpr-cover__rule{width:36px;height:3px;border-radius:2px;background:#A6D16C;margin-bottom:8px;}
		.iibpr-cover__kicker{font-size:12px;font-weight:600;letter-spacing:.18em;text-transform:uppercase;
			color:rgba(255,255,255,.82);margin-bottom:8px;}
		.iibpr-cover__title{font-family:"Playfair Display",ui-serif,Georgia,serif;font-weight:800;
			font-size:clamp(17px,1.7vw,20px);line-height:1.25;color:#fff;margin:0;
			text-shadow:0 2px 14px rgba(0,0,0,.32);overflow-wrap:break-word;word-break:break-word;hyphens:auto;
			display:-webkit-box;-webkit-line-clamp:3;-webkit-box-orient:vertical;overflow:hidden;}
		.iibpr-cover__date{margin-top:10px;display:inline-flex;align-items:center;gap:7px;
			font-size:14px;font-weight:600;line-height:1.35;color:#dff0c9;text-shadow:0 1px 8px rgba(0,0,0,.4);}
		.iibpr-cover__date svg{width:16px;height:16px;flex:0 0 auto;opacity:.9;}
		.iibpr-cover__barline{position:absolute;left:0;right:0;bottom:0;height:6px;z-index:5;
			background:linear-gradient(90deg,#6CB350 0%,#A6D16C 50%,#6CB350 100%);}
	</style>
	<?php
endif;
?>

<div class="iibpr-cover<?php echo 'hero' === $aspect ? ' iibpr-cover--hero' : ''; ?>" role="img" aria-label="<?php echo esc_attr( $title ); ?>">

	<?php if ( $photo ) : ?>
		<div class="iibpr-cover__photo" style="background-image:url('<?php echo esc_url( $photo ); ?>');"></div>
		<div class="iibpr-cover__photo-overlay"></div>
	<?php else : ?>
		<div class="iibpr-cover__bg"></div>
		<div class="iibpr-cover__glow"></div>
		<div class="iibpr-cover__texture" style="background-image:url('<?php echo esc_url( $texture ); ?>');"></div>
		<div class="iibpr-cover__wave" style="background-image:url('<?php echo esc_url( $wave ); ?>');" aria-hidden="true"></div>
	<?php endif; ?>

	<div class="iibpr-cover__scrim"></div>

	<div class="iibpr-cover__top">
		<?php if ( $show_title ) : ?>
			<img class="iibpr-cover__logo" src="<?php echo esc_url( $logo ); ?>" alt="IIBPR" style="height:26px;width:auto;max-width:none;">
		<?php else : ?>
			<span></span>
		<?php endif; ?>
		<?php if ( $level || $type ) : ?>
			<span class="iibpr-cover__badge"><?php echo esc_html( trim( $level . ( ( $level && $type ) ? ' • ' : '' ) . $type ) ); ?></span>
		<?php endif; ?>
	</div>

	<?php if ( $show_title ) : ?>
	<div class="iibpr-cover__content">
		<div class="iibpr-cover__rule"></div>
		<?php if ( $kicker ) : ?>
			<div class="iibpr-cover__kicker"><?php echo esc_html( $kicker ); ?></div>
		<?php endif; ?>
		<h3 class="iibpr-cover__title"><?php echo esc_html( $title ); ?></h3>
		<?php if ( $date ) : ?>
		<div class="iibpr-cover__date">
			<svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
			<span><?php echo esc_html( $date ); ?></span>
		</div>
		<?php endif; ?>
	</div>
	<?php else : ?>
	<div class="iibpr-cover__center"><img src="<?php echo esc_url( $logo ); ?>" alt="IIBPR" style="height:clamp(40px,9vw,60px);width:auto;max-width:62%;"></div>
	<?php endif; ?>

	<div class="iibpr-cover__barline" aria-hidden="true"></div>
</div>
