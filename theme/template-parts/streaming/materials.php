<?php
/**
 * Lista de materiais de apoio (download). Args:
 *   'items' => array de array( 'title', 'url', 'ext', 'aula'? )
 *   'title' => string Título da seção (opcional; vazio = sem cabeçalho).
 */
$m = wp_parse_args( $args ?? array(), array( 'items' => array(), 'title' => '' ) );
if ( empty( $m['items'] ) ) {
    return;
}
?>
<section class="iibpr-materials">
    <?php if ( $m['title'] ) : ?>
        <h2 class="text-lg md:text-xl font-bold text-white tracking-tight mb-4"><?php echo esc_html( $m['title'] ); ?></h2>
    <?php endif; ?>
    <ul class="grid sm:grid-cols-2 gap-2.5 list-none p-0 m-0">
        <?php foreach ( $m['items'] as $item ) :
            $type = iibpr_material_type( $item['ext'] );
        ?>
        <li>
            <a href="<?php echo esc_url( $item['url'] ); ?>" target="_blank" rel="noopener" download
               class="iibpr-material-item group flex items-center gap-3 p-3 rounded-xl bg-neutral-900 hover:bg-neutral-800 ring-1 ring-white/5 hover:ring-iibpr-green/40 no-underline transition-all">
                <span class="flex items-center justify-center w-10 h-10 rounded-lg bg-neutral-800 group-hover:bg-neutral-700 text-iibpr-light shrink-0 transition-colors">
                    <?php iibpr_icon( $type['icon'], 'w-5 h-5' ); ?>
                </span>
                <span class="min-w-0 flex-1">
                    <span class="block text-sm text-white truncate"><?php echo esc_html( $item['title'] ); ?></span>
                    <span class="block text-xs text-neutral-500 mt-0.5">
                        <?php echo esc_html( $type['label'] ); ?><?php if ( ! empty( $item['aula'] ) ) : ?> · <?php echo esc_html( $item['aula'] ); ?><?php endif; ?>
                    </span>
                </span>
                <span class="text-neutral-500 group-hover:text-iibpr-light transition-colors shrink-0">
                    <?php iibpr_icon( 'download', 'w-4 h-4' ); ?>
                </span>
            </a>
        </li>
        <?php endforeach; ?>
    </ul>
</section>
