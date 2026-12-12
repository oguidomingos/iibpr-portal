<?php
/**
 * IIBPR Streaming — Fluxo de checkout WooCommerce.
 *
 * Declara suporte do tema ao Woo e transforma a página de "pedido recebido"
 * numa confirmação que leva o aluno direto pro curso comprado.
 */

defined( 'ABSPATH' ) || exit;

if ( ! class_exists( 'WooCommerce' ) ) {
    return;
}

/**
 * Suporte do tema ao WooCommerce (templates de loja/checkout).
 */
function iibpr_wc_theme_support() {
    add_theme_support( 'woocommerce' );
}
add_action( 'after_setup_theme', 'iibpr_wc_theme_support' );

/**
 * Cursos comprados num pedido.
 *
 * @param WC_Order $order Pedido.
 * @return int[] IDs de curso.
 */
function iibpr_wc_order_courses( $order ) {
    $cursos = array();
    foreach ( $order->get_items() as $item ) {
        $curso_id = (int) get_post_meta( $item->get_product_id(), '_iibpr_linked_curso_id', true );
        if ( $curso_id ) {
            $cursos[] = $curso_id;
        }
    }
    return array_unique( $cursos );
}

/**
 * Banner de confirmação na página "pedido recebido": leva direto pro curso.
 * Prioridade 1 = antes do resumo padrão do Woo.
 */
function iibpr_wc_thankyou_banner( $order_id ) {
    $order = wc_get_order( $order_id );
    if ( ! $order || $order->has_status( array( 'failed', 'cancelled' ) ) ) {
        return;
    }

    $cursos = iibpr_wc_order_courses( $order );
    if ( empty( $cursos ) ) {
        return;
    }

    $aluno_url = function_exists( 'iibpr_aluno_page_url' ) ? iibpr_aluno_page_url() : '';
    $paid      = $order->is_paid() || $order->has_status( array( 'processing', 'completed' ) );
    ?>
    <div class="iibpr-thankyou rounded-2xl overflow-hidden mb-10 bg-neutral-950 text-white">
        <div class="p-8 md:p-10 text-center">
            <span class="inline-flex items-center justify-center w-14 h-14 rounded-full bg-iibpr-green/15 text-iibpr-green mb-4">
                <?php iibpr_icon( $paid ? 'party-popper' : 'clock', 'w-7 h-7' ); ?>
            </span>
            <h2 class="text-2xl md:text-3xl font-bold mb-2 text-white">
                <?php echo $paid ? 'Matrícula confirmada!' : 'Pedido recebido!'; ?>
            </h2>
            <p class="text-neutral-300 mb-6 max-w-xl mx-auto">
                <?php echo $paid
                    ? 'Seu acesso já está liberado. Bons estudos!'
                    : 'Assim que o pagamento for confirmado, seu acesso será liberado automaticamente na Área do Aluno.'; ?>
            </p>
            <div class="flex flex-col sm:flex-row gap-3 justify-center">
                <?php if ( $paid ) : foreach ( $cursos as $cid ) : ?>
                    <a href="<?php echo esc_url( get_permalink( $cid ) ); ?>"
                       class="inline-flex items-center justify-center gap-2 px-6 py-3 rounded-lg bg-iibpr-green hover:bg-iibpr-green-dark text-white font-semibold no-underline transition-colors">
                        <?php iibpr_icon( 'play', 'w-4 h-4', array( 'fill' => 'currentColor', 'stroke' => 'none' ) ); ?>
                        Começar: <?php echo esc_html( get_the_title( $cid ) ); ?>
                    </a>
                <?php endforeach; endif; ?>
                <?php if ( $aluno_url ) : ?>
                    <a href="<?php echo esc_url( $aluno_url ); ?>"
                       class="inline-flex items-center justify-center gap-2 px-6 py-3 rounded-lg bg-neutral-800 hover:bg-neutral-700 text-white font-medium no-underline transition-colors">
                        <?php iibpr_icon( 'layout-grid', 'w-4 h-4' ); ?>
                        Ir para a Área do Aluno
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <?php
}
add_action( 'woocommerce_before_thankyou', 'iibpr_wc_thankyou_banner', 1 );

/**
 * Ao adicionar curso ao carrinho, remove outros itens? Não — permitimos
 * múltiplos cursos. Mas pulamos a página de carrinho: o botão "Comprar"
 * já envia direto ao checkout (iibpr_course_buy_url).
 * Aqui só garantimos que "continuar comprando" volte pro catálogo.
 */
function iibpr_wc_empty_cart_redirect_url( $url ) {
    $aluno_url = function_exists( 'iibpr_aluno_page_url' ) ? iibpr_aluno_page_url() : '';
    return $aluno_url ? $aluno_url : $url;
}
add_filter( 'woocommerce_return_to_shop_redirect', 'iibpr_wc_empty_cart_redirect_url' );

/**
 * Curso é vendido uma vez por pessoa: produto vinculado a curso nunca passa de 1 unidade no carrinho
 * (o link de compra faz add-to-cart a cada acesso e a quantidade crescia ao recarregar a página).
 */
function iibpr_wc_curso_individual( $individually, $product ) {
    if ( $product && (int) get_post_meta( $product->get_id(), '_iibpr_linked_curso_id', true ) ) {
        return true;
    }
    return $individually;
}
add_filter( 'woocommerce_is_sold_individually', 'iibpr_wc_curso_individual', 10, 2 );

/** Público do IIBPR é brasileiro: o país de cobrança já vem preenchido. */
function iibpr_wc_pais_padrao( $country ) {
    return $country ? $country : 'BR';
}
add_filter( 'default_checkout_billing_country', 'iibpr_wc_pais_padrao' );
add_filter( 'default_checkout_shipping_country', 'iibpr_wc_pais_padrao' );

/**
 * Pagamento combinado com o IIBPR (PIX, boleto ou cartão enviados por WhatsApp):
 * o pedido fica "aguardando" e o acesso só é liberado quando a equipe marca "Concluído".
 * Sem isso, o WooCommerce coloca o pedido em "processando", que libera o curso sem pagamento.
 */
function iibpr_wc_pagamento_manual_aguarda( $status, $order = null ) {
	return 'on-hold';
}
add_filter( 'woocommerce_cod_process_payment_order_status', 'iibpr_wc_pagamento_manual_aguarda', 10, 2 );
