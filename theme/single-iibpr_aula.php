<?php
/**
 * Player fullscreen da Aula (episódio) — estilo Netflix.
 *
 * O acesso já foi validado por iibpr_guard_lesson_access() (template_redirect).
 */
get_header(); ?>

<?php while ( have_posts() ) : the_post();
    $aula_id  = get_the_ID();
    $curso_id = (int) get_post_meta( $aula_id, '_iibpr_aula_curso_id', true );
    $video_id = get_post_meta( $aula_id, '_iibpr_aula_bunny_video_id', true );
    $material = get_post_meta( $aula_id, '_iibpr_aula_material_url', true );

    // O campo aceita um GUID do Bunny OU uma URL direta (mp4/webm ou embed).
    $is_url   = $video_id && preg_match( '#^https?://#i', $video_id );
    $is_file  = $is_url && preg_match( '#\.(mp4|webm|ogg)(\?.*)?$#i', $video_id );
    $embed    = ( $is_url && ! $is_file ) ? $video_id : ( $is_url ? '' : iibpr_bunny_signed_embed_url( $video_id ) );

    // Aulas do mesmo curso para navegação/sidebar.
    $lessons = $curso_id ? iibpr_get_course_lessons( $curso_id ) : array();
    $ids     = wp_list_pluck( $lessons, 'ID' );
    $pos     = array_search( $aula_id, $ids, true );
    $prev_id = ( false !== $pos && $pos > 0 ) ? $ids[ $pos - 1 ] : 0;
    $next_id = ( false !== $pos && $pos < count( $ids ) - 1 ) ? $ids[ $pos + 1 ] : 0;
?>

<main id="main" class="iibpr-stream iibpr-stream-page bg-neutral-950 text-white min-h-screen">
    <div class="max-w-7xl mx-auto px-4 md:px-8 pt-6 md:pt-8">
        <?php get_template_part( 'template-parts/streaming/nav', null, array(
            'curso_id' => $curso_id,
            'aula'     => get_the_title(),
        ) ); ?>
    </div>
    <div class="max-w-7xl mx-auto px-4 md:px-8 pb-14 md:pb-20 grid lg:grid-cols-[1fr_360px] gap-10 lg:gap-10">

        <!-- Player + info -->
        <div>
            <div class="aspect-video bg-black rounded-xl overflow-hidden shadow-2xl ring-1 ring-white/10">
                <?php if ( $is_file ) : ?>
                    <?php
                    $vtype = 'video/mp4';
                    if ( preg_match( '#\.webm(\?.*)?$#i', $video_id ) ) { $vtype = 'video/webm'; }
                    elseif ( preg_match( '#\.ogg(\?.*)?$#i', $video_id ) ) { $vtype = 'video/ogg'; }
                    ?>
                    <video id="iibpr-player-video" controls playsinline preload="metadata"
                           class="w-full h-full" style="background:#000;">
                        <source src="<?php echo esc_url( $video_id ); ?>" type="<?php echo esc_attr( $vtype ); ?>">
                    </video>
                <?php elseif ( $embed ) : ?>
                    <iframe id="iibpr-player"
                            src="<?php echo esc_url( $embed ); ?>"
                            loading="lazy"
                            style="border:0;width:100%;height:100%;"
                            allow="accelerometer;gyroscope;autoplay;encrypted-media;picture-in-picture;"
                            allowfullscreen></iframe>
                <?php else : ?>
                    <div class="flex items-center justify-center h-full text-neutral-400 text-center p-8">
                        Vídeo ainda não configurado para esta aula.
                    </div>
                <?php endif; ?>
            </div>

            <div class="mt-6 md:mt-8">
                <?php if ( $curso_id ) : ?>
                    <a href="<?php echo esc_url( get_permalink( $curso_id ) ); ?>" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-neutral-800/70 hover:bg-neutral-700 text-sm text-neutral-200 no-underline hover:text-white transition-colors"><?php iibpr_icon( 'arrow-left', 'w-4 h-4' ); ?>Voltar ao curso</a>
                <?php endif; ?>
                <h1 class="text-2xl md:text-3xl font-bold mt-2 tracking-tight"><?php the_title(); ?></h1>
                <div class="prose prose-invert max-w-none mt-4 text-neutral-300"><?php the_content(); ?></div>

                <div class="flex flex-wrap gap-3 mt-7 pt-6 border-t border-white/10">
                    <?php if ( $prev_id ) : ?>
                        <a href="<?php echo esc_url( get_permalink( $prev_id ) ); ?>" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-lg bg-neutral-800/80 hover:bg-neutral-700 no-underline text-white text-sm font-medium transition-colors"><?php iibpr_icon( 'chevron-left', 'w-4 h-4' ); ?>Aula anterior</a>
                    <?php endif; ?>
                    <?php if ( $next_id ) : ?>
                        <a href="<?php echo esc_url( get_permalink( $next_id ) ); ?>" id="iibpr-next-lesson" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-lg bg-iibpr-green hover:bg-iibpr-green-dark no-underline text-white text-sm font-semibold transition-colors shadow-lg shadow-black/20">Próxima aula<?php iibpr_icon( 'chevron-right', 'w-4 h-4' ); ?></a>
                    <?php endif; ?>
                </div>

                <?php
                $lesson_materials = iibpr_get_lesson_materials( $aula_id );
                if ( $lesson_materials ) : ?>
                    <div class="mt-8">
                        <?php
                        get_template_part( 'template-parts/streaming/materials', null, array(
                            'items' => $lesson_materials,
                            'title' => 'Materiais desta aula',
                        ) );
                        ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Sidebar: episódios -->
        <aside class="iibpr-player-aside lg:border-l lg:border-white/10 lg:pl-6 lg:sticky lg:top-[88px] lg:self-start pt-6 border-t border-white/10 lg:pt-0 lg:border-t-0">
            <h2 class="text-sm font-semibold uppercase tracking-wider text-neutral-400 mb-4">Aulas do curso</h2>
            <div class="iibpr-lesson-list space-y-1.5 max-h-[min(70vh,620px)] overflow-y-auto pr-2 -mr-2">
                <?php foreach ( $lessons as $l ) :
                    $is_current = ( $l->ID === $aula_id );
                    $dur = get_post_meta( $l->ID, '_iibpr_aula_duracao', true );
                ?>
                    <a href="<?php echo esc_url( get_permalink( $l->ID ) ); ?>"
                       class="iibpr-lesson-item flex gap-3 items-center p-2 rounded-lg no-underline <?php echo $is_current ? 'is-current bg-neutral-800' : 'hover:bg-neutral-900'; ?>">
                        <div class="relative w-24 aspect-video rounded-md overflow-hidden bg-neutral-800 shrink-0">
                            <?php if ( has_post_thumbnail( $l->ID ) ) : echo get_the_post_thumbnail( $l->ID, 'medium', array( 'class' => 'w-full h-full object-cover' ) ); endif; ?>
                            <?php if ( $is_current ) : ?>
                                <span class="absolute inset-0 flex items-center justify-center bg-black/40 text-iibpr-light"><?php iibpr_icon( 'play', 'w-4 h-4', array( 'fill' => 'currentColor' ) ); ?></span>
                            <?php endif; ?>
                        </div>
                        <div class="min-w-0">
                            <p class="text-sm truncate <?php echo $is_current ? 'text-iibpr-light font-medium' : 'text-white'; ?>"><?php echo esc_html( $l->post_title ); ?></p>
                            <?php if ( $dur ) : ?><p class="inline-flex items-center gap-1 text-xs text-neutral-500 mt-0.5"><?php iibpr_icon( 'clock', 'w-3 h-3' ); ?><?php echo esc_html( $dur ); ?></p><?php endif; ?>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
        </aside>

    </div>
</main>

<?php endwhile; ?>
<?php get_footer(); ?>
