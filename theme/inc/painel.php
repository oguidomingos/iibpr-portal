<?php
/**
 * Painel do cliente: papel "Gestor IIBPR", painel inicial limpo e menu em português claro.
 * Objetivo: quem edita o site não vê (nem quebra) o que é técnico.
 */

defined( 'ABSPATH' ) || exit;

/** Papel com tudo o que a equipe precisa, sem Plugins/Temas/Ferramentas/Configurações técnicas. */
function iibpr_registrar_papel_gestor() {
	if ( get_role( 'iibpr_gestor' ) ) {
		remove_role( 'iibpr_gestor' ); // recria com as permissões atuais (idempotente)
	}
	$base = get_role( 'editor' );
	$caps = $base ? $base->capabilities : array( 'read' => true );
	$caps = array_merge( $caps, array(
		'list_users' => true, 'edit_users' => true, 'create_users' => true, 'promote_users' => false, 'delete_users' => false,
		'edit_theme_options' => true,          // Personalizar (Customizer) e Menus
		'manage_woocommerce' => true, 'view_woocommerce_reports' => true,
		'edit_products' => true, 'edit_others_products' => true, 'publish_products' => true, 'read_private_products' => true,
		'edit_shop_orders' => true, 'edit_others_shop_orders' => true, 'publish_shop_orders' => true, 'read_private_shop_orders' => true,
		'read_shop_order' => true, 'edit_shop_order' => true, 'edit_published_shop_orders' => true, 'edit_private_shop_orders' => true,
		'upload_files' => true,
	) );
	add_role( 'iibpr_gestor', 'Gestor IIBPR', $caps );
}
add_action( 'init', 'iibpr_registrar_papel_gestor' );

/** URL da lista de pedidos, conforme o armazenamento do WooCommerce (clássico ou HPOS). */
function iibpr_url_pedidos() {
	$hpos = class_exists( '\\Automattic\\WooCommerce\\Utilities\\OrderUtil' ) && \Automattic\WooCommerce\Utilities\OrderUtil::custom_orders_table_usage_is_enabled();
	return $hpos ? admin_url( 'admin.php?page=wc-orders' ) : admin_url( 'edit.php?post_type=shop_order' );
}

/** Painel inicial enxuto: só atalhos do que a equipe faz no dia a dia. */
function iibpr_painel_limpo() {
	foreach ( array( 'dashboard_primary', 'dashboard_secondary', 'dashboard_quick_press', 'dashboard_site_health', 'dashboard_right_now',
		'dashboard_activity', 'woocommerce_dashboard_status', 'woocommerce_dashboard_recent_reviews', 'wc_admin_dashboard_setup' ) as $id ) {
		remove_meta_box( $id, 'dashboard', 'normal' );
		remove_meta_box( $id, 'dashboard', 'side' );
	}
	remove_action( 'welcome_panel', 'wp_welcome_panel' );
	wp_add_dashboard_widget( 'iibpr_atalhos', 'O que você quer fazer?', 'iibpr_painel_atalhos' );
}
add_action( 'wp_dashboard_setup', 'iibpr_painel_limpo', 99 );

function iibpr_painel_atalhos() {
	$itens = array(
		array( 'Publicar um artigo', admin_url( 'post-new.php' ), 'Texto e imagem destacada para o blog.' ),
		array( 'Cadastrar um curso', admin_url( 'post-new.php?post_type=iibpr_curso' ), 'Preço, carga horária, datas e capa.' ),
		array( 'Cadastrar um evento', admin_url( 'post-new.php?post_type=iibpr_evento' ), 'Data, local, programação e capa.' ),
		array( 'Adicionar aula ou conteúdo', admin_url( 'post-new.php?post_type=iibpr_aula' ), 'Vídeo, áudio, PDF, texto, slides, ao vivo ou quiz.' ),
		array( 'Montar uma trilha', admin_url( 'post-new.php?post_type=iibpr_trilha' ), 'Cursos em sequência.' ),
		array( 'Liberar curso para um aluno', admin_url( 'users.php' ), 'Abra o aluno e marque os cursos.' ),
		array( 'Ver pedidos', iibpr_url_pedidos(), 'Marque "Concluído" quando o pagamento chegar.' ),
		array( 'Editar textos e fotos do site', admin_url( 'customize.php' ), 'Home, rodapé, contatos e menus.' ),
	);
	echo '<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(230px,1fr));gap:10px">';
	foreach ( $itens as $i ) {
		echo '<a href="' . esc_url( $i[1] ) . '" style="display:block;padding:14px;border:1px solid #d7e6d0;border-radius:10px;text-decoration:none;background:#fafdf8"><strong style="display:block;color:#14602b;margin-bottom:4px">' . esc_html( $i[0] ) . '</strong><span style="color:#50575e;font-size:12px">' . esc_html( $i[2] ) . '</span></a>';
	}
	echo '</div>';
}

/** Menu: Gestor não vê itens técnicos; cursos e conteúdo ficam juntos no topo. */
function iibpr_menu_gestor() {
	if ( ! current_user_can( 'iibpr_gestor' ) && ! in_array( 'iibpr_gestor', (array) wp_get_current_user()->roles, true ) ) {
		return;
	}
	foreach ( array( 'plugins.php', 'tools.php', 'options-general.php', 'themes.php', 'edit-comments.php', 'wc-admin&path=/analytics/overview', 'wc-admin&path=/marketing' ) as $slug ) {
		remove_menu_page( $slug );
	}
	remove_submenu_page( 'themes.php', 'themes.php' );
}
add_action( 'admin_menu', 'iibpr_menu_gestor', 999 );

/** Ordem do menu: o que mais se usa primeiro. */
function iibpr_menu_ordem( $ordem ) {
	$topo = array( 'index.php', 'edit.php?post_type=iibpr_curso', 'edit.php?post_type=iibpr_evento', 'edit.php?post_type=iibpr_aula', 'edit.php?post_type=iibpr_trilha', 'edit.php', 'upload.php', 'edit.php?post_type=page' );
	return array_merge( $topo, array_diff( $ordem, $topo ) );
}
add_filter( 'custom_menu_order', '__return_true' );
add_filter( 'menu_order', 'iibpr_menu_ordem' );

/** Rodapé do painel: ajuda objetiva em vez de "Obrigado por criar com WordPress". */
add_filter( 'admin_footer_text', function () {
	return 'Precisa de ajuda? Veja o Manual do Site ou fale com a Expoente.';
} );
add_filter( 'update_footer', '__return_empty_string', 99 );

/**
 * Cursos, eventos, aulas e trilhas usam o editor clássico: todos os campos (preço, datas, tipo de conteúdo,
 * capa) ficam visíveis na própria página, sem caixas recolhidas. Artigos do blog seguem no editor de blocos.
 */
function iibpr_editor_classico( $usa_blocos, $post_type ) {
	if ( in_array( $post_type, array( 'iibpr_curso', 'iibpr_evento', 'iibpr_aula', 'iibpr_trilha', 'iibpr_depoimento', 'iibpr_equipe' ), true ) ) {
		return false;
	}
	return $usa_blocos;
}
add_filter( 'use_block_editor_for_post_type', 'iibpr_editor_classico', 10, 2 );
