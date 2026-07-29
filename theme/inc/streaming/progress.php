<?php
/**
 * IIBPR Streaming — Rastreio de progresso ("continuar assistindo").
 */

defined( 'ABSPATH' ) || exit;

/**
 * Chave da user meta de progresso de um curso.
 */
function iibpr_progress_meta_key( $curso_id ) {
    return '_iibpr_progress_' . (int) $curso_id;
}

/**
 * Retorna o progresso do usuário num curso.
 *
 * @return array Mapa aula_id => {seconds, pct, done} + _last_aula, _updated.
 */
function iibpr_get_progress( $user_id, $curso_id ) {
    $data = get_user_meta( $user_id, iibpr_progress_meta_key( $curso_id ), true );
    return is_array( $data ) ? $data : array();
}

/**
 * Progresso de uma aula específica.
 */
function iibpr_get_lesson_progress( $user_id, $aula_id ) {
    $curso_id = (int) get_post_meta( $aula_id, '_iibpr_aula_curso_id', true );
    $data     = iibpr_get_progress( $user_id, $curso_id );
    return isset( $data[ $aula_id ] ) ? $data[ $aula_id ] : array( 'seconds' => 0, 'pct' => 0, 'done' => false );
}

/**
 * Registra a rota REST de progresso.
 */
function iibpr_register_progress_rest() {
    register_rest_route( 'iibpr/v1', '/progress', array(
        array(
            'methods'             => 'POST',
            'callback'            => 'iibpr_rest_save_progress',
            'permission_callback' => 'iibpr_rest_progress_permission',
            'args'                => array(
                'aula_id' => array( 'required' => true, 'sanitize_callback' => 'absint' ),
                'seconds' => array( 'required' => false, 'sanitize_callback' => 'floatval' ),
                'pct'     => array( 'required' => false, 'sanitize_callback' => 'floatval' ),
            ),
        ),
        array(
            'methods'             => 'GET',
            'callback'            => 'iibpr_rest_get_progress',
            'permission_callback' => function() { return is_user_logged_in(); },
            'args'                => array(
                'curso_id' => array( 'required' => true, 'sanitize_callback' => 'absint' ),
            ),
        ),
    ) );
}
add_action( 'rest_api_init', 'iibpr_register_progress_rest' );

/**
 * Permissão: logado e com acesso à aula.
 */
function iibpr_rest_progress_permission( $request ) {
    if ( ! is_user_logged_in() ) {
        return false;
    }
    $aula_id = absint( $request['aula_id'] );
    return iibpr_can_watch_lesson( $aula_id );
}

/**
 * POST: grava o progresso de uma aula.
 */
function iibpr_rest_save_progress( $request ) {
    $user_id  = get_current_user_id();
    $aula_id  = absint( $request['aula_id'] );
    $curso_id = (int) get_post_meta( $aula_id, '_iibpr_aula_curso_id', true );
    $seconds  = max( 0, (float) $request['seconds'] );
    $pct      = min( 100, max( 0, (float) $request['pct'] ) );

    $data = iibpr_get_progress( $user_id, $curso_id );
    $data[ $aula_id ] = array(
        'seconds' => $seconds,
        'pct'     => $pct,
        'done'    => $pct >= 90,
    );
    $data['_last_aula'] = $aula_id;
    $data['_updated']   = time();

    update_user_meta( $user_id, iibpr_progress_meta_key( $curso_id ), $data );

    return rest_ensure_response( array( 'ok' => true ) );
}

/**
 * GET: retorna o progresso de um curso.
 */
function iibpr_rest_get_progress( $request ) {
    $user_id  = get_current_user_id();
    $curso_id = absint( $request['curso_id'] );
    return rest_ensure_response( iibpr_get_progress( $user_id, $curso_id ) );
}

/**
 * Cursos com progresso, ordenados pelo mais recente ("continuar assistindo").
 *
 * @return array Lista de {curso_id, aula_id, updated}.
 */
function iibpr_get_continue_watching( $user_id, $limit = 10 ) {
    $items = array();
    foreach ( iibpr_get_user_courses( $user_id ) as $curso_id ) {
        $data = iibpr_get_progress( $user_id, $curso_id );
        if ( ! empty( $data['_last_aula'] ) ) {
            $items[] = array(
                'curso_id' => $curso_id,
                'aula_id'  => (int) $data['_last_aula'],
                'updated'  => isset( $data['_updated'] ) ? (int) $data['_updated'] : 0,
            );
        }
    }
    usort( $items, function( $a, $b ) { return $b['updated'] - $a['updated']; } );
    return array_slice( $items, 0, $limit );
}
