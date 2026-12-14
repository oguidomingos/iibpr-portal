<?php
/**
 * IIBPR Streaming — Controle de acesso aos cursos.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Cursos que o usuário possui.
 *
 * @param int $user_id ID do usuário.
 * @return int[] IDs de curso.
 */
function iibpr_get_user_courses( $user_id ) {
    $courses = get_user_meta( $user_id, '_iibpr_enrolled_courses', true );
    if ( ! is_array( $courses ) ) {
        return array();
    }
    return array_map( 'intval', $courses );
}

/**
 * O usuário tem acesso a este curso?
 *
 * Considera: administradores, matrícula direta (user meta) e, se WooCommerce
 * estiver ativo, compra concluída do produto vinculado.
 *
 * @param int $user_id  ID do usuário.
 * @param int $curso_id ID do curso.
 * @return bool
 */
function iibpr_user_has_course( $user_id, $curso_id ) {
    $user_id  = (int) $user_id;
    $curso_id = (int) $curso_id;
    if ( ! $user_id || ! $curso_id ) {
        return false;
    }

    if ( user_can( $user_id, 'manage_options' ) ) {
        return true;
    }

    if ( in_array( $curso_id, iibpr_get_user_courses( $user_id ), true ) ) {
        return true;
    }

    // Fallback: pedido pago no WooCommerce. Só vale pedido CONCLUÍDO, ou "processando" pago por gateway automático
    // (Mercado Pago). "Processando" do pagamento combinado (cod) NÃO libera: a equipe precisa marcar Concluído.
    if ( function_exists( 'wc_get_orders' ) ) {
        $product_id = (int) get_post_meta( $curso_id, '_iibpr_course_wc_product_id', true );
        if ( $product_id ) {
            $pedidos = wc_get_orders( array( 'customer_id' => $user_id, 'status' => array( 'completed', 'processing' ), 'limit' => 50 ) );
            foreach ( $pedidos as $pedido ) {
                $automatico = 'cod' !== $pedido->get_payment_method();
                if ( 'completed' !== $pedido->get_status() && ! $automatico ) {
                    continue;
                }
                foreach ( $pedido->get_items() as $item ) {
                    if ( (int) $item->get_product_id() === $product_id ) {
                        return true;
                    }
                }
            }
        }
    }

    return false;
}

/**
 * Concede acesso a um curso (matrícula direta).
 *
 * @param int $user_id  ID do usuário.
 * @param int $curso_id ID do curso.
 */
function iibpr_grant_course( $user_id, $curso_id ) {
    $courses = iibpr_get_user_courses( $user_id );
    $curso_id = (int) $curso_id;
    if ( ! in_array( $curso_id, $courses, true ) ) {
        $courses[] = $curso_id;
        update_user_meta( $user_id, '_iibpr_enrolled_courses', array_values( array_unique( $courses ) ) );
    }
}

/**
 * Revoga o acesso a um curso.
 *
 * @param int $user_id  ID do usuário.
 * @param int $curso_id ID do curso.
 */
function iibpr_revoke_course( $user_id, $curso_id ) {
    $courses  = iibpr_get_user_courses( $user_id );
    $curso_id = (int) $curso_id;
    $courses  = array_values( array_diff( $courses, array( $curso_id ) ) );
    update_user_meta( $user_id, '_iibpr_enrolled_courses', $courses );
}


/**
 * O curso tem ao menos uma aula de prévia gratuita?
 *
 * @param int $curso_id ID do curso.
 * @return bool
 */
function iibpr_course_has_free_preview( $curso_id ) {
    $ids = get_posts( array(
        'post_type'   => 'iibpr_aula',
        'numberposts' => 1,
        'fields'      => 'ids',
        'meta_query'  => array(
            array( 'key' => '_iibpr_aula_curso_id', 'value' => (int) $curso_id ),
            array( 'key' => '_iibpr_aula_free_preview', 'value' => '1' ),
        ),
    ) );
    return ! empty( $ids );
}

/**
 * URL da página "Área do Aluno" (template page-aluno.php), independente do slug.
 *
 * @return string URL ou vazio.
 */
function iibpr_aluno_page_url() {
    $pages = get_posts( array(
        'post_type'   => 'page',
        'meta_key'    => '_wp_page_template',
        'meta_value'  => 'page-aluno.php',
        'numberposts' => 1,
        'fields'      => 'ids',
    ) );
    if ( ! empty( $pages ) ) {
        return get_permalink( $pages[0] );
    }
    $by_path = get_page_by_path( 'aluno' );
    return $by_path ? get_permalink( $by_path ) : '';
}

/**
 * O usuário atual pode assistir esta aula?
 *
 * @param int $aula_id ID da aula.
 * @return bool
 */
function iibpr_can_watch_lesson( $aula_id ) {
    // Prévia gratuita libera para todos.
    if ( '1' === get_post_meta( $aula_id, '_iibpr_aula_free_preview', true ) ) {
        return true;
    }
    if ( ! is_user_logged_in() ) {
        return false;
    }
    $curso_id = (int) get_post_meta( $aula_id, '_iibpr_aula_curso_id', true );
    return iibpr_user_has_course( get_current_user_id(), $curso_id );
}

/**
 * Bloqueia o acesso direto a aulas sem permissão.
 */
function iibpr_guard_lesson_access() {
    if ( ! is_singular( 'iibpr_aula' ) ) {
        return;
    }
    $aula_id = get_queried_object_id();
    if ( iibpr_can_watch_lesson( $aula_id ) ) {
        return;
    }

    $curso_id = (int) get_post_meta( $aula_id, '_iibpr_aula_curso_id', true );

    if ( ! is_user_logged_in() ) {
        $aluno_url = iibpr_aluno_page_url();
        $redirect  = $aluno_url ? $aluno_url : wp_login_url( get_permalink( $aula_id ) );
        wp_safe_redirect( $redirect );
        exit;
    }

    // Logado mas sem acesso → página do curso (com CTA de compra).
    $redirect = $curso_id ? get_permalink( $curso_id ) : home_url( '/' );
    wp_safe_redirect( add_query_arg( 'acesso', 'negado', $redirect ) );
    exit;
}
add_action( 'template_redirect', 'iibpr_guard_lesson_access' );
