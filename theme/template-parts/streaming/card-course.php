<?php
/**
 * Card de curso (catálogo). Args:
 *   'curso_id' => int
 *   'owned'    => bool  Usuário já possui o curso.
 *   'progress' => int   % de progresso (0-100), opcional.
 */
$c = wp_parse_args( $args ?? array(), array( 'curso_id' => 0, 'owned' => false, 'progress' => 0 ) );
$curso_id = (int) $c['curso_id'];
if ( ! $curso_id ) {
    return;
}
$hero = get_post_meta( $curso_id, '_iibpr_course_hero_img', true );
$thumb = has_post_thumbnail( $curso_id ) ? get_the_post_thumbnail_url( $curso_id, 'large' ) : $hero;
$link = get_permalink( $curso_id );
?>
<a href="<?php echo esc_url( $link ); ?>" class="iibpr-card group relative shrink-0 w-40 sm:w-48 md:w-56 snap-start no-underline">
    <div class="iibpr-card-frame relative aspect-[3/4] rounded-xl overflow-hidden bg-neutral-800 transition-transform duration-300 group-hover:scale-[1.045] group-hover:-translate-y-0.5 shadow-lg">
        <?php if ( ! $thumb && function_exists( 'iibpr_capa_args' ) ) : ?>
            <div class="absolute inset-0"><?php get_template_part( 'template-parts/course-cover', null, iibpr_capa_args( $curso_id, array( 'show_title' => false ) ) ); ?></div>
        <?php endif; ?>
        <?php if ( $thumb ) : ?>
            <img src="<?php echo esc_url( $thumb ); ?>" alt="<?php echo esc_attr( get_the_title( $curso_id ) ); ?>" loading="lazy" class="w-full h-full object-cover">
        <?php endif; ?>
        <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/10 to-transparent"></div>
        <div class="absolute bottom-0 left-0 right-0 p-3">
            <h3 class="text-sm font-semibold text-white leading-tight line-clamp-2"><?php echo esc_html( get_the_title( $curso_id ) ); ?></h3>
            <?php if ( $c['owned'] ) : ?>
                <span class="inline-flex items-center gap-1 mt-1.5 text-[11px] font-medium text-iibpr-light"><?php iibpr_icon( 'check', 'w-3.5 h-3.5' ); ?>Meu curso</span>
            <?php else :
                $price_html = function_exists( 'iibpr_course_price_html' ) ? iibpr_course_price_html( $curso_id ) : '';
                if ( $price_html ) : ?>
                    <span class="inline-block mt-1.5 text-[11px] font-semibold text-white"><?php echo wp_kses_post( $price_html ); ?></span>
                <?php else : ?>
                    <span class="inline-block mt-1.5 text-[11px] text-neutral-300">Ver detalhes</span>
                <?php endif;
            endif; ?>
        </div>
        <?php if ( $c['owned'] && $c['progress'] > 0 ) : ?>
            <div class="iibpr-progress-track absolute bottom-0 left-0 right-0 h-[3px]">
                <div class="iibpr-progress-fill h-full" style="width:<?php echo (int) $c['progress']; ?>%"></div>
            </div>
        <?php endif; ?>
    </div>
</a>
