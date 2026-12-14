<?php
/**
 * IIBPR Streaming — CPT Aula (episódio) + taxonomia Módulo (temporada)
 *
 * Uma "aula" é um episódio com permalink próprio (página de player fullscreen).
 * Os "módulos" agrupam aulas como temporadas via taxonomia hierárquica.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Registra o CPT iibpr_aula e a taxonomia iibpr_modulo.
 */
function iibpr_register_aula_cpt() {

    register_post_type( 'iibpr_aula', array(
        'labels' => array(
            'name'               => __( 'Aulas', 'iibpr-theme' ),
            'singular_name'      => __( 'Aula', 'iibpr-theme' ),
            'add_new'            => __( 'Adicionar Aula', 'iibpr-theme' ),
            'add_new_item'       => __( 'Adicionar Nova Aula', 'iibpr-theme' ),
            'edit_item'          => __( 'Editar Aula', 'iibpr-theme' ),
            'new_item'           => __( 'Nova Aula', 'iibpr-theme' ),
            'view_item'          => __( 'Ver Aula', 'iibpr-theme' ),
            'search_items'       => __( 'Buscar Aulas', 'iibpr-theme' ),
            'not_found'          => __( 'Nenhuma aula encontrada', 'iibpr-theme' ),
            'not_found_in_trash' => __( 'Nenhuma aula na lixeira', 'iibpr-theme' ),
            'all_items'          => __( 'Todas as Aulas', 'iibpr-theme' ),
        ),
        'public'              => false,
        'publicly_queryable'  => true,
        'exclude_from_search' => true,
        'show_ui'             => true,
        'has_archive'         => false,
        'rewrite'             => array( 'slug' => 'aula' ),
        'menu_icon'           => 'dashicons-video-alt3',
        'supports'     => array( 'title', 'editor', 'thumbnail', 'page-attributes', 'custom-fields' ),
        'show_in_rest' => true,
    ) );

    // Módulo = "temporada". Não público, só organiza no admin.
    register_taxonomy( 'iibpr_modulo', array( 'iibpr_aula' ), array(
        'labels' => array(
            'name'          => __( 'Módulos', 'iibpr-theme' ),
            'singular_name' => __( 'Módulo', 'iibpr-theme' ),
            'add_new_item'  => __( 'Adicionar Módulo', 'iibpr-theme' ),
        ),
        'public'            => false,
        'show_ui'           => true,
        'show_admin_column' => true,
        'hierarchical'      => true,
        'show_in_rest'      => true,
    ) );
}
add_action( 'init', 'iibpr_register_aula_cpt' );

/**
 * Registra as metas da aula e do curso (streaming) para REST + save.
 */
function iibpr_register_aula_rest_meta() {
    $aula_fields = array(
        '_iibpr_aula_curso_id'      => 'integer',
        '_iibpr_aula_modulo'        => 'string',
        '_iibpr_aula_bunny_video_id'=> 'string',
        '_iibpr_aula_duracao'       => 'string',
        '_iibpr_aula_free_preview'  => 'string',
        '_iibpr_aula_material_url'  => 'string',
        '_iibpr_aula_materiais'     => 'string',
        '_iibpr_aula_tipo'          => 'string',
        '_iibpr_aula_quiz'          => 'string',
        '_iibpr_aula_aovivo_data'   => 'string',
        '_iibpr_aula_aovivo_replay' => 'string',
    );
    foreach ( $aula_fields as $key => $type ) {
        register_post_meta( 'iibpr_aula', $key, array(
            'show_in_rest'  => true,
            'single'        => true,
            'type'          => $type,
            'auth_callback' => function() { return current_user_can( 'edit_posts' ); },
        ) );
    }

    $curso_stream_fields = array(
        '_iibpr_course_wc_product_id' => 'integer',
        '_iibpr_course_hero_img'      => 'string',
        '_iibpr_course_is_streaming'  => 'string',
        '_iibpr_course_materiais'     => 'string',
    );
    foreach ( $curso_stream_fields as $key => $type ) {
        register_post_meta( 'iibpr_curso', $key, array(
            'show_in_rest'  => true,
            'single'        => true,
            'type'          => $type,
            'auth_callback' => function() { return current_user_can( 'edit_posts' ); },
        ) );
    }
}
add_action( 'init', 'iibpr_register_aula_rest_meta' );

/**
 * Retorna as aulas de um curso, ordenadas por módulo e menu_order.
 *
 * @param int $curso_id ID do curso.
 * @return WP_Post[] Lista de aulas.
 */
function iibpr_get_course_lessons( $curso_id ) {
    $q = new WP_Query( array(
        'post_type'      => 'iibpr_aula',
        'posts_per_page' => -1,
        'orderby'        => 'menu_order',
        'order'          => 'ASC',
        'meta_query'     => array(
            array(
                'key'   => '_iibpr_aula_curso_id',
                'value' => (int) $curso_id,
            ),
        ),
    ) );
    return $q->posts;
}

/**
 * Agrupa as aulas de um curso por módulo (temporada).
 *
 * @param int $curso_id ID do curso.
 * @return array Mapa: nome do módulo => WP_Post[].
 */
function iibpr_get_course_modules( $curso_id ) {
    $lessons = iibpr_get_course_lessons( $curso_id );
    $modules = array();
    foreach ( $lessons as $lesson ) {
        $mod = get_post_meta( $lesson->ID, '_iibpr_aula_modulo', true );
        if ( '' === $mod ) {
            $mod = __( 'Aulas', 'iibpr-theme' );
        }
        $modules[ $mod ][] = $lesson;
    }
    return $modules;
}
