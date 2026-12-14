<?php
/**
 * IIBPR Streaming — Trilhas (sequências de cursos).
 *
 * Uma trilha reúne cursos em ordem (ex.: Sensibilização, Módulos 1 a 10, Seminários) e mostra ao aluno
 * onde ele está: concluído, em andamento ou a fazer. Cadastro no painel: Trilhas > Adicionar.
 */

defined( 'ABSPATH' ) || exit;

function iibpr_register_trilha_cpt() {
	register_post_type( 'iibpr_trilha', array(
		'labels' => array(
			'name' => 'Trilhas', 'singular_name' => 'Trilha', 'add_new' => 'Adicionar Trilha', 'add_new_item' => 'Adicionar Nova Trilha',
			'edit_item' => 'Editar Trilha', 'all_items' => 'Todas as Trilhas', 'not_found' => 'Nenhuma trilha encontrada',
		),
		'public' => true, 'show_ui' => true, 'has_archive' => false, 'exclude_from_search' => true,
		'rewrite' => array( 'slug' => 'trilha' ), 'menu_icon' => 'dashicons-randomize', 'menu_position' => 27,
		'supports' => array( 'title', 'editor', 'thumbnail', 'excerpt' ), 'show_in_rest' => true,
	) );
}
add_action( 'init', 'iibpr_register_trilha_cpt' );

/** IDs dos cursos da trilha, na ordem. */
function iibpr_trilha_cursos( $trilha_id ) {
	$ids = get_post_meta( $trilha_id, '_iibpr_trilha_cursos', true );
	if ( ! is_array( $ids ) ) {
		return array();
	}
	return array_values( array_filter( array_map( 'intval', $ids ), function ( $id ) { return 'iibpr_curso' === get_post_type( $id ); } ) );
}

/** % do curso concluído pelo usuário (aulas com done / total de aulas). */
function iibpr_curso_percentual( $user_id, $curso_id ) {
	$aulas = iibpr_get_course_lessons( $curso_id );
	if ( ! $aulas ) {
		return 0;
	}
	$prog = iibpr_get_progress( $user_id, $curso_id );
	$feitas = 0;
	foreach ( $aulas as $a ) {
		if ( ! empty( $prog[ $a->ID ]['done'] ) ) {
			$feitas++;
		}
	}
	return (int) round( $feitas / count( $aulas ) * 100 );
}

function iibpr_trilha_meta_box() {
	add_meta_box( 'iibpr_trilha_cursos', 'Cursos da trilha (na ordem)', 'iibpr_trilha_meta_box_cb', 'iibpr_trilha', 'normal', 'high' );
}
add_action( 'add_meta_boxes', 'iibpr_trilha_meta_box' );

function iibpr_trilha_meta_box_cb( $post ) {
	wp_nonce_field( 'iibpr_trilha_nonce', 'iibpr_trilha_nonce_field' );
	$sel   = iibpr_trilha_cursos( $post->ID );
	$todos = get_posts( array( 'post_type' => 'iibpr_curso', 'numberposts' => -1, 'orderby' => 'title', 'order' => 'ASC' ) );
	echo '<p class="description">Marque os cursos e use o número para definir a ordem (1 aparece primeiro). Cursos sem número ficam fora da trilha.</p>';
	echo '<table class="widefat striped" style="max-width:720px"><thead><tr><th style="width:70px">Ordem</th><th>Curso</th></tr></thead><tbody>';
	foreach ( $todos as $c ) {
		$pos = array_search( $c->ID, $sel, true );
		echo '<tr><td><input type="number" min="1" style="width:60px" name="iibpr_trilha_ordem[' . (int) $c->ID . ']" value="' . ( false === $pos ? '' : (int) $pos + 1 ) . '"></td><td>' . esc_html( $c->post_title ) . '</td></tr>';
	}
	echo '</tbody></table>';
}

function iibpr_trilha_salvar( $post_id ) {
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! isset( $_POST['iibpr_trilha_nonce_field'] ) || ! wp_verify_nonce( $_POST['iibpr_trilha_nonce_field'], 'iibpr_trilha_nonce' ) || ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	$ordem = isset( $_POST['iibpr_trilha_ordem'] ) ? (array) $_POST['iibpr_trilha_ordem'] : array();
	$map   = array();
	foreach ( $ordem as $cid => $n ) {
		if ( '' !== trim( (string) $n ) && (int) $n > 0 ) {
			$map[ (int) $cid ] = (int) $n;
		}
	}
	asort( $map );
	update_post_meta( $post_id, '_iibpr_trilha_cursos', array_keys( $map ) );
}
add_action( 'save_post_iibpr_trilha', 'iibpr_trilha_salvar' );
