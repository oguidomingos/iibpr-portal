<?php
/**
 * Hero billboard estilo Netflix. Args:
 *   'curso_id'   => int
 *   'resume_url' => string  URL para "continuar assistindo" (opcional).
 */
$h = wp_parse_args( $args ?? array(), array( 'curso_id' => 0, 'resume_url' => '' ) );
$curso_id = (int) $h['curso_id'];
if ( ! $curso_id ) {
    return;
}
$hero = get_post_meta( $curso_id, '_iibpr_course_hero_img', true );
if ( ! $hero && has_post_thumbnail( $curso_id ) ) {
    $hero = get_the_post_thumbnail_url( $curso_id, 'full' );
}
$excerpt = get_the_excerpt( $curso_id );
?>
<section class="iibpr-billboard relative rounded-2xl overflow-hidden min-h-[300px] sm:min-h-[380px] md:min-h-[460px] flex items-end"
         style="background-image:linear-gradient(100deg,rgba(0,0,0,0.92) 0%,rgba(0,0,0,0.6) 45%,rgba(0,0,0,0.15) 75%,rgba(0,0,0,0.05) 100%),linear-gradient(0deg,rgba(0,0,0,0.85) 0%,rgba(0,0,0,0) 45%)<?php echo $hero ? ",url('" . esc_url( $hero ) . "')" : ''; ?>;background-size:cover;background-position:center;">
    <div class="relative z-10 p-6 sm:p-10 md:p-14 max-w-2xl">
        <span class="inline-flex items-center gap-1.5 mb-3 text-[11px] font-bold uppercase tracking-widest text-iibpr-light">
            <?php echo $h['resume_url'] ? 'Continue assistindo' : 'Em destaque'; ?>
        </span>
        <h1 class="iibpr-billboard-title text-3xl sm:text-4xl md:text-5xl font-bold text-white mb-4 leading-[1.1]"><?php echo esc_html( get_the_title( $curso_id ) ); ?></h1>
        <?php if ( $excerpt ) : ?>
            <p class="text-neutral-200/90 mb-7 line-clamp-3 max-w-xl text-[15px] md:text-base"><?php echo esc_html( $excerpt ); ?></p>
        <?php endif; ?>
        <div class="flex flex-wrap gap-3">
            <a href="<?php echo esc_url( $h['resume_url'] ? $h['resume_url'] : get_permalink( $curso_id ) ); ?>"
               class="inline-flex items-center gap-2 px-6 py-3 rounded-lg bg-iibpr-green hover:bg-iibpr-green-dark text-white font-semibold no-underline transition-colors shadow-lg shadow-black/30">
                <?php iibpr_icon( 'play', 'w-5 h-5', array( 'fill' => 'currentColor' ) ); ?> <?php echo $h['resume_url'] ? 'Continuar assistindo' : 'Assistir agora'; ?>
            </a>
            <a href="<?php echo esc_url( get_permalink( $curso_id ) ); ?>"
               class="inline-flex items-center gap-2 px-6 py-3 rounded-lg bg-white/10 hover:bg-white/20 text-white no-underline backdrop-blur transition-colors border border-white/20">
                Detalhes
            </a>
        </div>
    </div>
</section>
