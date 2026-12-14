<?php
/**
 * IIBPR Streaming — Integração WooCommerce.
 *
 * - Vincula um produto Woo a um curso (campo no produto + espelho no curso).
 * - Libera o acesso ao curso quando o pedido é pago/concluído.
 * - Revoga o acesso em reembolso/cancelamento.
 *
 * Todo o arquivo é inerte se o WooCommerce não estiver ativo.
 */

defined( 'ABSPATH' ) || exit;

if ( ! class_exists( 'WooCommerce' ) ) {
    return;
}

/* --------------------------------------------------
   1. Campo "Curso vinculado" no produto
   -------------------------------------------------- */

/**
 * Adiciona o seletor de curso na aba "Geral" do produto.
 */
function iibpr_wc_product_field() {
    global $post;

    $cursos = get_posts( array(
        'post_type'      => 'iibpr_curso',
        'posts_per_page' => -1,
        'orderby'        => 'title',
        'order'          => 'ASC',
    ) );

    $options = array( '' => __( '— Nenhum (produto normal) —', 'iibpr-theme' ) );
    foreach ( $cursos as $c ) {
        $options[ $c->ID ] = $c->post_title;
    }

    woocommerce_wp_select( array(
        'id'          => '_iibpr_linked_curso_id',
        'label'       => __( 'Curso IIBPR liberado', 'iibpr-theme' ),
        'description' => __( 'Ao pagar este produto, o aluno recebe acesso a este curso na área de membros.', 'iibpr-theme' ),
        'desc_tip'    => true,
        'options'     => $options,
    ) );
}
add_action( 'woocommerce_product_options_general_product_data', 'iibpr_wc_product_field' );

/**
 * Salva o curso vinculado e espelha no meta do curso (_iibpr_course_wc_product_id).
 */
function iibpr_wc_save_product_field( $product_id ) {
    $curso_id = isset( $_POST['_iibpr_linked_curso_id'] ) ? (int) $_POST['_iibpr_linked_curso_id'] : 0;

    // Remove o espelho de um curso que estava vinculado antes, se mudou.
    $old = (int) get_post_meta( $product_id, '_iibpr_linked_curso_id', true );
    if ( $old && $old !== $curso_id ) {
        delete_post_meta( $old, '_iibpr_course_wc_product_id' );
    }

    if ( $curso_id ) {
        update_post_meta( $product_id, '_iibpr_linked_curso_id', $curso_id );
        update_post_meta( $curso_id, '_iibpr_course_wc_product_id', $product_id );
    } else {
        delete_post_meta( $product_id, '_iibpr_linked_curso_id' );
        if ( $old ) {
            delete_post_meta( $old, '_iibpr_course_wc_product_id' );
        }
    }
}
add_action( 'woocommerce_process_product_meta', 'iibpr_wc_save_product_field' );

/* --------------------------------------------------
   2. Concessão / revogação de acesso pelos pedidos
   -------------------------------------------------- */

/**
 * Percorre os itens de um pedido e aplica um callback (grant/revoke)
 * para cada curso vinculado ao produto comprado.
 *
 * @param int      $order_id ID do pedido.
 * @param callable $action   função( $user_id, $curso_id ).
 */
function iibpr_wc_apply_order_courses( $order_id, $action ) {
    $order = wc_get_order( $order_id );
    if ( ! $order ) {
        return;
    }

    $user_id = $order->get_user_id();
    if ( ! $user_id ) {
        return; // Compra sem conta: sem área de membros (F1/F2). Log futuro.
    }

    foreach ( $order->get_items() as $item ) {
        $product_id = $item->get_product_id();
        $curso_id   = (int) get_post_meta( $product_id, '_iibpr_linked_curso_id', true );
        if ( $curso_id ) {
            call_user_func( $action, $user_id, $curso_id );
        }
    }
}

/**
 * Libera acesso quando o pagamento é confirmado.
 * `woocommerce_payment_complete` cobre Pix/cartão (aprovação assíncrona);
 * `woocommerce_order_status_completed` cobre liberação manual/admin.
 */
function iibpr_wc_grant_access( $order_id ) {
    // Pagamento combinado (cod): só a equipe libera, marcando "Concluído". "Processando" sozinho não basta.
    $order = wc_get_order( $order_id );
    if ( $order && 'cod' === $order->get_payment_method() && 'completed' !== $order->get_status() ) {
        return;
    }
    iibpr_wc_apply_order_courses( $order_id, 'iibpr_grant_course' );
}
add_action( 'woocommerce_payment_complete', 'iibpr_wc_grant_access' );
add_action( 'woocommerce_order_status_completed', 'iibpr_wc_grant_access' );
add_action( 'woocommerce_order_status_processing', 'iibpr_wc_grant_access' );

/**
 * Revoga acesso em reembolso/cancelamento/estorno.
 */
function iibpr_wc_revoke_access( $order_id ) {
    iibpr_wc_apply_order_courses( $order_id, 'iibpr_revoke_course' );
}
add_action( 'woocommerce_order_status_refunded', 'iibpr_wc_revoke_access' );
add_action( 'woocommerce_order_status_cancelled', 'iibpr_wc_revoke_access' );

/* --------------------------------------------------
   3. Helpers de front (botão comprar)
   -------------------------------------------------- */

/**
 * URL de compra (add-to-cart) do curso, se houver produto vinculado.
 *
 * @param int $curso_id ID do curso.
 * @return string URL ou vazio.
 */
function iibpr_course_buy_url( $curso_id ) {
    $product_id = (int) get_post_meta( $curso_id, '_iibpr_course_wc_product_id', true );
    if ( ! $product_id || 'publish' !== get_post_status( $product_id ) ) {
        return '';
    }
    // Adiciona ao carrinho e envia direto ao checkout.
    return add_query_arg( 'add-to-cart', $product_id, wc_get_checkout_url() );
}

/**
 * Preço formatado do produto vinculado ao curso.
 *
 * @param int $curso_id ID do curso.
 * @return string HTML de preço ou vazio.
 */
function iibpr_course_price_html( $curso_id ) {
    $product_id = (int) get_post_meta( $curso_id, '_iibpr_course_wc_product_id', true );
    if ( ! $product_id ) {
        return '';
    }
    $product = wc_get_product( $product_id );
    return $product ? $product->get_price_html() : '';
}
