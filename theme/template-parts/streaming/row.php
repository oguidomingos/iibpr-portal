<?php
/**
 * Row horizontal estilo Netflix.
 *
 * Args:
 *   'title' => string
 *   'cards' => string HTML dos cards já renderizados.
 */
$row = wp_parse_args( $args ?? array(), array( 'title' => '', 'cards' => '' ) );
if ( '' === trim( $row['cards'] ) ) {
    return;
}
?>
<section class="iibpr-stream-row" data-iibpr-row>
    <div class="flex items-center justify-between gap-4 mb-3 md:mb-4">
        <h2 class="text-lg md:text-xl font-bold text-white tracking-tight"><?php echo esc_html( $row['title'] ); ?></h2>
        <div class="flex gap-2">
            <button type="button" data-iibpr-scroll="prev" aria-label="Anterior" class="iibpr-row-arrow w-9 h-9 rounded-full bg-neutral-800/90 backdrop-blur text-white flex items-center justify-center text-lg leading-none"><?php iibpr_icon( 'chevron-left', 'w-4 h-4' ); ?></button>
            <button type="button" data-iibpr-scroll="next" aria-label="Próximo" class="iibpr-row-arrow w-9 h-9 rounded-full bg-neutral-800/90 backdrop-blur text-white flex items-center justify-center text-lg leading-none"><?php iibpr_icon( 'chevron-right', 'w-4 h-4' ); ?></button>
        </div>
    </div>
    <div class="iibpr-row-viewport iibpr-row-edge-mask -mx-3 -my-3">
        <div class="iibpr-row-track flex gap-3 md:gap-4 overflow-x-auto scroll-smooth px-3 py-3 snap-x" data-iibpr-track>
            <?php echo $row['cards']; // phpcs:ignore — HTML já escapado nos cards. ?>
        </div>
    </div>
</section>
