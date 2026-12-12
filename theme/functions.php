<?php
/**
 * IIBPR Theme — functions.php
 *
 * Bootstraps o tema: suporte a recursos do WordPress, enqueue de estilos/scripts,
 * registro de menus, widgets, CPTs e customizer.
 */

defined( 'ABSPATH' ) || exit;

/* --------------------------------------------------
   1. SETUP DO TEMA
   -------------------------------------------------- */
function iibpr_theme_setup() {
    load_theme_textdomain( 'iibpr-theme', get_template_directory() . '/languages' );
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'custom-logo', array(
        'height'      => 80,
        'width'       => 240,
        'flex-width'  => true,
        'flex-height' => true,
    ) );
    add_theme_support( 'html5', array(
        'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'script', 'style',
    ) );
    add_theme_support( 'align-wide' );
    add_theme_support( 'responsive-embeds' );

    register_nav_menus( array(
        'primary' => esc_html__( 'Menu Principal', 'iibpr-theme' ),
        'footer'  => esc_html__( 'Menu Rodapé', 'iibpr-theme' ),
    ) );
}
add_action( 'after_setup_theme', 'iibpr_theme_setup' );

/* --------------------------------------------------
   2. ENQUEUE DE ESTILOS E SCRIPTS
   -------------------------------------------------- */
function iibpr_scripts() {
    // Tailwind CSS compilado
    wp_enqueue_style( 'iibpr-tailwind', get_template_directory_uri() . '/style.css', array(), filemtime( get_template_directory() . '/style.css' ) );

    // Fontes Google — Inter + Playfair Display
    wp_enqueue_style( 'iibpr-fonts',
        'https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Playfair+Display:wght@400;500;600;700;800&display=swap',
        array(), null
    );

    // Estilo principal do tema
    wp_enqueue_style( 'iibpr-style', get_stylesheet_uri(), array( 'iibpr-tailwind' ), filemtime( get_stylesheet_directory() . '/style.css' ) );

    // Script principal
    wp_enqueue_script( 'iibpr-app', get_template_directory_uri() . '/js/script.min.js', array(), '3.2.0', true );

    // Streaming: só nas páginas da área de membros / player.
    if ( is_singular( 'iibpr_aula' ) || is_singular( 'iibpr_curso' ) || is_page_template( 'page-aluno.php' ) ) {
        wp_enqueue_script( 'iibpr-playerjs', 'https://assets.mediadelivery.net/playerjs/player-0.1.0.min.js', array(), null, true );
        wp_enqueue_script( 'iibpr-streaming', get_template_directory_uri() . '/js/streaming.min.js', array( 'iibpr-playerjs' ), '1.0.0', true );

        $stream_cfg = array(
            'restUrl'  => esc_url_raw( rest_url( 'iibpr/v1/progress' ) ),
            'nonce'    => wp_create_nonce( 'wp_rest' ),
            'courseId' => 0,
            'aulaId'   => 0,
            'resumeAt' => 0,
        );
        if ( is_singular( 'iibpr_aula' ) && is_user_logged_in() ) {
            $aula_id  = get_queried_object_id();
            $stream_cfg['aulaId']   = $aula_id;
            $stream_cfg['courseId'] = (int) get_post_meta( $aula_id, '_iibpr_aula_curso_id', true );
            $prog = iibpr_get_lesson_progress( get_current_user_id(), $aula_id );
            $stream_cfg['resumeAt'] = isset( $prog['seconds'] ) ? (float) $prog['seconds'] : 0;
        }
        wp_localize_script( 'iibpr-streaming', 'iibprStream', $stream_cfg );
        wp_enqueue_script( 'iibpr-aula-front', get_template_directory_uri() . '/js/aula-front.js', array( 'iibpr-streaming' ), filemtime( get_template_directory() . '/js/aula-front.js' ), true );
    }
}
add_action( 'wp_enqueue_scripts', 'iibpr_scripts' );

/** Editor de Aula: Biblioteca de Mídia + alternância de campos por tipo. */
function iibpr_admin_aula_assets( $hook ) {
    if ( ! in_array( $hook, array( 'post.php', 'post-new.php' ), true ) ) {
        return;
    }
    $screen = get_current_screen();
    if ( ! $screen || 'iibpr_aula' !== $screen->post_type ) {
        return;
    }
    wp_enqueue_media();
    wp_enqueue_script( 'iibpr-admin-aula', get_template_directory_uri() . '/js/admin-aula.js', array(), filemtime( get_template_directory() . '/js/admin-aula.js' ), true );
    $ajuda = array();
    foreach ( iibpr_lesson_types() as $slug => $info ) {
        $ajuda[ $slug ] = $info[2];
    }
    wp_localize_script( 'iibpr-admin-aula', 'iibprAula', array( 'ajuda' => $ajuda ) );
}
add_action( 'admin_enqueue_scripts', 'iibpr_admin_aula_assets' );

/* --------------------------------------------------
   3. WIDGETS / SIDEBAR
   -------------------------------------------------- */
function iibpr_widgets_init() {
    register_sidebar( array(
        'name'          => esc_html__( 'Barra Lateral', 'iibpr-theme' ),
        'id'            => 'sidebar-1',
        'before_widget' => '<section id="%1$s" class="widget %2$s mb-8">',
        'after_widget'  => '</section>',
        'before_title'  => '<h2 class="widget-title text-lg font-bold mb-4 text-gray-800">',
        'after_title'   => '</h2>',
    ) );
    register_sidebar( array(
        'name'          => esc_html__( 'Rodapé — Coluna 1', 'iibpr-theme' ),
        'id'            => 'footer-1',
        'before_widget' => '<section id="%1$s" class="widget %2$s">',
        'after_widget'  => '</section>',
        'before_title'  => '<h3 class="text-sm font-semibold uppercase tracking-wider text-gray-400 mb-4">',
        'after_title'   => '</h3>',
    ) );
}
add_action( 'widgets_init', 'iibpr_widgets_init' );

/* --------------------------------------------------
   4. CUSTOMIZER PREVIEW JS
   -------------------------------------------------- */
add_action( 'customize_preview_init', function() {
    wp_enqueue_script( 'iibpr-customize-preview',
        get_template_directory_uri() . '/js/customize-preview.js',
        array( 'customize-preview', 'jquery' ), '1.0', true );
} );

/* --------------------------------------------------
   5. INCLUDES
   -------------------------------------------------- */
require __DIR__ . '/inc/customizer.php';
require __DIR__ . '/inc/cpt.php';
require __DIR__ . '/inc/meta-boxes.php';
require __DIR__ . '/inc/capas.php';

// Streaming / Área de membros (Netflix)
require __DIR__ . '/inc/streaming/icons.php';
require __DIR__ . '/inc/streaming/cpt-aula.php';
require __DIR__ . '/inc/streaming/tipos.php';
require __DIR__ . '/inc/streaming/trilhas.php';
require __DIR__ . '/inc/streaming/mercadopago.php';
require __DIR__ . '/inc/painel.php';
require __DIR__ . '/inc/streaming/access.php';
require __DIR__ . '/inc/streaming/bunny.php';
require __DIR__ . '/inc/streaming/progress.php';
require __DIR__ . '/inc/streaming/meta-boxes-aula.php';
require __DIR__ . '/inc/streaming/materials.php';
require __DIR__ . '/inc/streaming/woocommerce.php';
require __DIR__ . '/inc/streaming/checkout.php';

/* --------------------------------------------------
   5. FLUSH REWRITE RULES ON THEME SWITCH
   -------------------------------------------------- */
function iibpr_flush_rewrite_rules() {
    iibpr_register_post_types();
    iibpr_register_taxonomies();
    flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'iibpr_flush_rewrite_rules' );

/* --------------------------------------------------
   6. HELPERS
   -------------------------------------------------- */
if ( ! function_exists( 'iibpr_get' ) ) {
    function iibpr_get( $key, $default = '' ) {
        $val = get_theme_mod( $key, $default );
        return $val !== '' ? $val : $default;
    }
}

/**
 * Format a date string in Portuguese (pt-BR).
 */
if ( ! function_exists( 'iibpr_date_pt' ) ) {
    function iibpr_date_pt( $format, $timestamp = null ) {
        $longos = array(
            'January' => 'Janeiro', 'February' => 'Fevereiro', 'March' => 'Março',
            'April' => 'Abril', 'May' => 'Maio', 'June' => 'Junho',
            'July' => 'Julho', 'August' => 'Agosto', 'September' => 'Setembro',
            'October' => 'Outubro', 'November' => 'Novembro', 'December' => 'Dezembro',
        );
        $curtos = array(
            'Jan' => 'Jan', 'Feb' => 'Fev', 'Mar' => 'Mar', 'Apr' => 'Abr',
            'May' => 'Mai', 'Jun' => 'Jun', 'Jul' => 'Jul', 'Aug' => 'Ago',
            'Sep' => 'Set', 'Oct' => 'Out', 'Nov' => 'Nov', 'Dec' => 'Dez',
        );
        if ( $timestamp === null ) $timestamp = time();
        // Traduz o mês pelo token do formato (F = nome completo, M = abreviado), sem trocar texto solto.
        $f = strtr( $format, array( 'F' => '\\@\\L', 'M' => '\\@\\C' ) );
        $out = date( $f, $timestamp );
        $mes_longo = date( 'F', $timestamp );
        $mes_curto = date( 'M', $timestamp );
        $out = str_replace( '@L', $longos[ $mes_longo ], $out ); // nome do mês em português, capitalizado ("Maio")
        $out = str_replace( '@C', $curtos[ $mes_curto ], $out );
        return $out;
    }
}
