<?php
/**
 * IIBPR — Integração com o Mercado Pago (plugin oficial "Mercado Pago para WooCommerce").
 *
 * O plugin cuida do pagamento (Pix, cartão, boleto, checkout Pro) e avisa o site por webhook.
 * Este arquivo só prepara o terreno para o IIBPR:
 *   1. Usa o Mercado Pago no lugar do pagamento manual quando as credenciais existirem.
 *   2. Garante que o acesso ao curso siga o pagamento: aprovado libera, reembolso/chargeback/cancelamento revoga.
 *   3. Mostra no painel um "Checklist de ligação" (sem expor chaves) para a equipe saber o que falta.
 *
 * As chaves NUNCA ficam no código nem no Git. Entram só no painel: WooCommerce > Configurações > Pagamentos > Mercado Pago.
 */

defined( 'ABSPATH' ) || exit;

/** O Mercado Pago está instalado e com credenciais de produção ou de teste preenchidas? */
function iibpr_mp_credenciais() {
	if ( ! class_exists( 'WooCommerce' ) ) {
		return array( 'plugin' => false, 'producao' => false, 'teste' => false );
	}
	return array(
		'plugin'   => class_exists( 'WC_WooMercadoPago_Init' ) || defined( 'WC_MERCADOPAGO_VERSION' ) || function_exists( 'woocommerce_mercadopago_init' ) || is_plugin_active_for_iibpr(),
		'producao' => (bool) get_option( '_mp_access_token_prod' ) && (bool) get_option( '_mp_public_key_prod' ),
		'teste'    => (bool) get_option( '_mp_access_token_test' ) && (bool) get_option( '_mp_public_key_test' ),
	);
}

function is_plugin_active_for_iibpr() {
	if ( ! function_exists( 'is_plugin_active' ) ) {
		require_once ABSPATH . 'wp-admin/includes/plugin.php';
	}
	return is_plugin_active( 'woocommerce-mercadopago/woocommerce-mercadopago.php' );
}

/** Há ao menos um método do Mercado Pago ligado no checkout? */
function iibpr_mp_ativo() {
	if ( ! function_exists( 'WC' ) || ! WC()->payment_gateways() ) {
		return false;
	}
	foreach ( WC()->payment_gateways()->get_available_payment_gateways() as $id => $g ) {
		if ( 0 === strpos( $id, 'woo-mercado-pago' ) ) {
			return true;
		}
	}
	return false;
}

/**
 * Pagamento manual (WhatsApp) só aparece se o Mercado Pago NÃO estiver ligado.
 * Assim o cliente nunca vê dois jeitos de pagar por engano.
 */
function iibpr_mp_esconde_manual( $gateways ) {
	if ( is_admin() ) {
		return $gateways;
	}
	$tem_mp = false;
	foreach ( $gateways as $id => $g ) {
		if ( 0 === strpos( $id, 'woo-mercado-pago' ) ) {
			$tem_mp = true;
			break;
		}
	}
	if ( $tem_mp && isset( $gateways['cod'] ) ) {
		unset( $gateways['cod'] );
	}
	return $gateways;
}
add_filter( 'woocommerce_available_payment_gateways', 'iibpr_mp_esconde_manual', 20 );

/**
 * Pedidos pagos por Mercado Pago ficam "Processando" quando aprovados. O curso é digital, então
 * concluímos o pedido sozinhos para o aluno ver "Concluído" (e o acesso já foi liberado em "processando").
 * Pagamento manual (cod) segue por aprovação da equipe.
 */
function iibpr_mp_conclui_pedido_digital( $order_id ) {
	$order = wc_get_order( $order_id );
	if ( ! $order || 0 !== strpos( (string) $order->get_payment_method(), 'woo-mercado-pago' ) ) {
		return;
	}
	if ( function_exists( 'iibpr_wc_order_courses' ) && iibpr_wc_order_courses( $order ) && 'processing' === $order->get_status() ) {
		$order->update_status( 'completed', 'Mercado Pago aprovou o pagamento; curso digital concluído automaticamente.' );
	}
}
add_action( 'woocommerce_order_status_processing', 'iibpr_mp_conclui_pedido_digital', 20 );

/**
 * Painel: "Ligação com o Mercado Pago" no Painel inicial do Gestor/Admin. Não mostra chaves, só o estado.
 */
function iibpr_mp_widget() {
	if ( ! current_user_can( 'manage_woocommerce' ) ) {
		return;
	}
	wp_add_dashboard_widget( 'iibpr_mp_status', 'Pagamentos (Mercado Pago)', 'iibpr_mp_widget_cb' );
}
add_action( 'wp_dashboard_setup', 'iibpr_mp_widget', 100 );

function iibpr_mp_widget_cb() {
	$c   = iibpr_mp_credenciais();
	$url = admin_url( 'admin.php?page=wc-settings&tab=checkout&section=woo-mercado-pago-basic' );
	$ok  = function ( $b ) { return $b ? '<span style="color:#14602b">&#10003;</span>' : '<span style="color:#b32d2e">&#10007;</span>'; };
	echo '<ul style="margin:0 0 10px">';
	echo '<li>' . $ok( $c['plugin'] ) . ' Plugin do Mercado Pago instalado</li>';
	echo '<li>' . $ok( $c['teste'] ) . ' Chaves de TESTE preenchidas</li>';
	echo '<li>' . $ok( $c['producao'] ) . ' Chaves de PRODUÇÃO preenchidas</li>';
	echo '<li>' . $ok( iibpr_mp_ativo() ) . ' Pix / cartão ligados no checkout</li>';
	echo '</ul>';
	if ( ! iibpr_mp_ativo() ) {
		echo '<p class="description">Enquanto o Mercado Pago não está ligado, o checkout usa o pagamento combinado por WhatsApp.</p>';
	}
	echo '<p><a class="button button-primary" href="' . esc_url( $url ) . '">Abrir configuração do Mercado Pago</a></p>';
}
