<?php
/**
 * Card de episódio (aula). Args:
 *   'aula_id'  => int
 *   'progress' => int  % (0-100), opcional.
 */
$e = wp_parse_args( $args ?? array(), array( 'aula_id' => 0, 'progress' => 0 ) );
$aula_id = (int) $e['aula_id'];
if ( ! $aula_id ) {
    return;
}
$dur   = get_post_meta( $aula_id, '_iibpr_aula_duracao', true );
$thumb = has_post_thumbnail( $aula_id ) ? get_the_post_thumbnail_url( $aula_id, 'large' ) : '';
?>
<a href="<?php echo esc_url( get_permalink( $aula_id ) ); ?>" class="iibpr-card group relative shrink-0 w-56 sm:w-64 md:w-72 snap-start no-underline">
    <div class="iibpr-card-frame relative aspect-video rounded-xl overflow-hidden bg-neutral-800 transition-transform duration-300 group-hover:scale-[1.045] group-hover:-translate-y-0.5 shadow-lg">
        <?php if ( $thumb ) : ?>
            <img src="<?php echo esc_url( $thumb ); ?>" alt="<?php echo esc_attr( get_the_title( $aula_id ) ); ?>" loading="lazy" class="w-full h-full object-cover">
        <?php else :
            $tipo_info = function_exists( 'iibpr_lesson_types' ) ? iibpr_lesson_types() : array();
            $tp = function_exists( 'iibpr_lesson_type' ) ? iibpr_lesson_type( $aula_id ) : 'video'; ?>
            <div class="absolute inset-0 flex flex-col items-center justify-center gap-1 text-white/90" style="background:linear-gradient(135deg,#0c3b1f,#2f8a3f)">
                <?php iibpr_icon( isset( $tipo_info[ $tp ] ) ? $tipo_info[ $tp ][1] : 'play', 'w-8 h-8' ); ?>
                <span class="text-[11px] uppercase tracking-wider"><?php echo esc_html( isset( $tipo_info[ $tp ] ) ? $tipo_info[ $tp ][0] : 'Aula' ); ?></span>
            </div>
        <?php endif; ?>
        <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/10 to-transparent"></div>
        <div class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity duration-200">
            <span class="w-12 h-12 rounded-full bg-white/95 text-neutral-900 flex items-center justify-center shadow-lg"><?php iibpr_icon( 'play', 'w-5 h-5 ml-0.5', array( 'fill' => 'currentColor' ) ); ?></span>
        </div>
        <?php if ( $e['progress'] > 0 ) : ?>
            <div class="iibpr-progress-track absolute bottom-0 left-0 right-0 h-[3px]">
                <div class="iibpr-progress-fill h-full" style="width:<?php echo (int) $e['progress']; ?>%"></div>
            </div>
        <?php endif; ?>
    </div>
    <div class="mt-2.5 px-0.5">
        <h3 class="text-sm text-white leading-tight line-clamp-1 group-hover:text-iibpr-light transition-colors"><?php echo esc_html( get_the_title( $aula_id ) ); ?></h3>
        <?php if ( $dur ) : ?><p class="inline-flex items-center gap-1 text-xs text-neutral-500 mt-0.5"><?php iibpr_icon( 'clock', 'w-3 h-3' ); ?><?php echo esc_html( $dur ); ?></p><?php endif; ?>
    </div>
</a>
