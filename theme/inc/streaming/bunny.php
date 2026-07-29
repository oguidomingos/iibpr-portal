<?php
/**
 * IIBPR Streaming — Integração Bunny Stream (embeds com token assinado).
 *
 * As chaves ficam no Customizer (não há acesso ao wp-config em produção).
 * Faça backup: theme_mods somem ao trocar de tema.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Registra a seção "Streaming" no Customizer com Library ID e Auth Key.
 */
function iibpr_bunny_customizer( $wp_customize ) {
    $wp_customize->add_section( 'iibpr_streaming', array(
        'title'       => __( 'Streaming (Bunny)', 'iibpr-theme' ),
        'priority'    => 160,
        'description' => __( 'Credenciais do Bunny Stream para a área de membros.', 'iibpr-theme' ),
    ) );

    $wp_customize->add_setting( 'iibpr_bunny_library_id', array(
        'default'           => '',
        'sanitize_callback' => 'sanitize_text_field',
    ) );
    $wp_customize->add_control( 'iibpr_bunny_library_id', array(
        'label'       => __( 'Bunny Library ID', 'iibpr-theme' ),
        'section'     => 'iibpr_streaming',
        'type'        => 'text',
    ) );

    $wp_customize->add_setting( 'iibpr_bunny_token_key', array(
        'default'           => '',
        'sanitize_callback' => 'sanitize_text_field',
    ) );
    $wp_customize->add_control( 'iibpr_bunny_token_key', array(
        'label'       => __( 'Bunny Token Authentication Key', 'iibpr-theme' ),
        'description' => __( 'Chave da library (Security → Token Authentication).', 'iibpr-theme' ),
        'section'     => 'iibpr_streaming',
        'type'        => 'password',
    ) );
}
add_action( 'customize_register', 'iibpr_bunny_customizer' );

/**
 * URL de embed assinada do Bunny Stream.
 *
 * Token = sha256( token_key + video_id + expiration ), conforme docs Bunny
 * (Embed View Token Authentication).
 *
 * @param string $video_id GUID do vídeo.
 * @param int    $expires  Validade em segundos (padrão 6h).
 * @return string URL do iframe (ou vazio se não configurado).
 */
function iibpr_bunny_signed_embed_url( $video_id, $expires = 21600 ) {
    $library = get_theme_mod( 'iibpr_bunny_library_id', '' );
    $key     = get_theme_mod( 'iibpr_bunny_token_key', '' );
    $video_id = sanitize_text_field( $video_id );

    if ( ! $library || ! $video_id ) {
        return '';
    }

    $base = 'https://iframe.mediadelivery.net/embed/' . rawurlencode( $library ) . '/' . rawurlencode( $video_id );

    // Sem token key configurada: embed simples (funciona se a library for pública).
    if ( ! $key ) {
        return $base . '?autoplay=false&preload=true';
    }

    $expiration = time() + (int) $expires;
    $token      = hash( 'sha256', $key . $video_id . $expiration );

    return add_query_arg( array(
        'token'    => $token,
        'expires'  => $expiration,
        'autoplay' => 'false',
        'preload'  => 'true',
    ), $base );
}
