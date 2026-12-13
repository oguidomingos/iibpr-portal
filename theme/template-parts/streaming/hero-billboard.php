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
<?php $capas_url = get_template_directory_uri() . '/images/capas/'; ?>
<style>.iibpr-billboard__pessoa{display:none;position:absolute;right:2rem;bottom:0;height:86%;max-height:86%;width:auto;max-width:45%;object-fit:contain;object-position:bottom right}@media(min-width:768px){.iibpr-billboard__pessoa{display:block}}</style>
<section class="iibpr-billboard relative rounded-2xl overflow-hidden min-h-[300px] sm:min-h-[380px] md:min-h-[460px] flex items-end"
         style="background:#0c3b1f url('<?php echo esc_url( $hero ? $hero : $capas_url . 'hero-gradiente.jpg' ); ?>') center/cover;">
    <?php if ( ! $hero ) : ?>
        <div class="absolute inset-0" style="opacity:.4;background:url('<?php echo esc_url( $capas_url . 'hero-padrao.webp' ); ?>') center/cover" aria-hidden="true"></div>
        <?php $cods = function_exists( 'iibpr_capa_recortes' ) ? iibpr_capa_recortes() : array(); $pes = (string) get_post_meta( $curso_id, '_iibpr_capa_pessoa', true ); if ( ! in_array( $pes, $cods, true ) && $cods ) { $pes = $cods[0]; } ?>
        <?php if ( $pes ) : ?><img src="<?php echo esc_url( $capas_url . 'pessoa-' . $pes . '.webp' ); ?>" alt="" class="iibpr-billboard__pessoa" aria-hidden="true"><?php endif; ?>
    <?php endif; ?>
    <div class="absolute inset-0" style="background:linear-gradient(100deg,rgba(0,0,0,.78) 0%,rgba(0,0,0,.4) 45%,rgba(0,0,0,0) 75%)" aria-hidden="true"></div>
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
