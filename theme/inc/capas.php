<?php
/**
 * Sistema de capas IIBPR.
 *
 * - Lista os recortes de pessoa disponíveis (images/capas/pessoa-*.webp) para o campo "Pessoa na capa".
 * - Resolve os argumentos da capa a partir de um post (imagem destacada -> modelo B; pessoa -> modelo C).
 * - Normaliza a orientação EXIF no upload (fotos de celular chegam deitadas ou de cabeça para baixo).
 *
 * @package iibpr_main
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Códigos dos recortes disponíveis, derivados dos arquivos do tema. */
function iibpr_capa_recortes() {
	static $codigos = null;
	if ( null === $codigos ) {
		$codigos = array();
		foreach ( (array) glob( get_template_directory() . '/images/capas/pessoa-*.webp' ) as $arquivo ) {
			$codigos[] = substr( basename( $arquivo, '.webp' ), 7 );
		}
		sort( $codigos );
	}
	return $codigos;
}

/**
 * Monta os argumentos do template-parts/course-cover.php para um post.
 * Imagem destacada = modelo B (foto inteira). Sem imagem = modelo C com a pessoa escolhida.
 */
function iibpr_capa_args( $post_id, array $extra = array() ) {
	// Curso, evento, aula e trilha SEMPRE usam o modelo C (pessoa recortada sobre a capa-base verde), mesmo com imagem
	// destacada (costuma ser uma arte antiga e o véu do modelo B escurecia tudo). O modelo B fica para posts.
	$tipo = get_post_type( $post_id );
	$so_c = in_array( $tipo, array( 'iibpr_curso', 'iibpr_evento', 'iibpr_aula', 'iibpr_trilha' ), true );
	$foto = $so_c ? '' : get_the_post_thumbnail_url( $post_id, 'large' );
	return array_merge( array(
		'title'  => get_the_title( $post_id ),
		'photo'  => $foto ? $foto : '',
		'pessoa' => (string) get_post_meta( $post_id, '_iibpr_capa_pessoa', true ),
	), $extra );
}

/** Corrige a orientação EXIF da imagem enviada (rotaciona os pixels e zera a flag). */
function iibpr_normalizar_orientacao_upload( $file ) {
	if ( empty( $file['type'] ) || ! in_array( $file['type'], array( 'image/jpeg', 'image/jpg' ), true ) ) {
		return $file;
	}
	if ( ! function_exists( 'exif_read_data' ) || ! file_exists( $file['file'] ) ) {
		return $file;
	}
	$exif = @exif_read_data( $file['file'] ); // phpcs:ignore WordPress.PHP.NoSilencedErrors
	$ori  = is_array( $exif ) && isset( $exif['Orientation'] ) ? (int) $exif['Orientation'] : 1;
	if ( 1 === $ori ) {
		return $file;
	}
	$editor = wp_get_image_editor( $file['file'] );
	if ( is_wp_error( $editor ) ) {
		return $file;
	}
	$angulos = array( 3 => 180, 6 => -90, 8 => 90 );
	if ( isset( $angulos[ $ori ] ) ) {
		$editor->rotate( $angulos[ $ori ] );
		$editor->save( $file['file'] );
	}
	return $file;
}
add_filter( 'wp_handle_upload', 'iibpr_normalizar_orientacao_upload' );

/** Meta box "Capa" nos tipos que usam o template. */
function iibpr_capa_meta_box() {
	foreach ( array( 'iibpr_curso', 'iibpr_evento', 'post' ) as $tipo ) {
		add_meta_box( 'iibpr_capa', __( 'Capa do card', 'iibpr-theme' ), 'iibpr_capa_meta_box_cb', $tipo, 'side', 'default' );
	}
}
add_action( 'add_meta_boxes', 'iibpr_capa_meta_box' );

function iibpr_capa_meta_box_cb( $post ) {
	wp_nonce_field( 'iibpr_capa_nonce', 'iibpr_capa_nonce_field' );
	$atual = (string) get_post_meta( $post->ID, '_iibpr_capa_pessoa', true );
	$base  = get_template_directory_uri() . '/images/capas/pessoa-';
	echo '<p class="description">' . esc_html__( 'Com imagem destacada, a capa usa a foto inteira. Sem imagem destacada, usa a pessoa escolhida abaixo.', 'iibpr-theme' ) . '</p>';
	echo '<div style="display:grid;grid-template-columns:repeat(3,1fr);gap:6px;max-height:260px;overflow:auto">';
	echo '<label style="text-align:center;font-size:11px"><input type="radio" name="_iibpr_capa_pessoa" value=""' . checked( $atual, '', false ) . '><br>Automático</label>';
	foreach ( iibpr_capa_recortes() as $cod ) {
		echo '<label style="text-align:center"><input type="radio" name="_iibpr_capa_pessoa" value="' . esc_attr( $cod ) . '"' . checked( $atual, $cod, false ) . '><br>';
		echo '<img src="' . esc_url( $base . $cod . '.webp' ) . '" alt="" style="height:70px;width:auto;background:#2f8a3f;border-radius:4px"></label>';
	}
	echo '</div>';
}

function iibpr_capa_salvar( $post_id ) {
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! isset( $_POST['iibpr_capa_nonce_field'] ) || ! wp_verify_nonce( $_POST['iibpr_capa_nonce_field'], 'iibpr_capa_nonce' ) ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	$valor = isset( $_POST['_iibpr_capa_pessoa'] ) ? sanitize_text_field( wp_unslash( $_POST['_iibpr_capa_pessoa'] ) ) : '';
	if ( '' !== $valor && ! in_array( $valor, iibpr_capa_recortes(), true ) ) {
		$valor = '';
	}
	update_post_meta( $post_id, '_iibpr_capa_pessoa', $valor );
}
add_action( 'save_post', 'iibpr_capa_salvar' );


/** Galeria de fotos do evento (usa a Biblioteca de Mídia). IDs separados por vírgula. */
function iibpr_evento_galeria_box() {
	add_meta_box( 'iibpr_evento_galeria', 'Fotos do evento (galeria)', 'iibpr_evento_galeria_cb', 'iibpr_evento', 'normal', 'default' );
}
add_action( 'add_meta_boxes', 'iibpr_evento_galeria_box' );

function iibpr_evento_galeria_cb( $post ) {
	wp_nonce_field( 'iibpr_galeria_nonce', 'iibpr_galeria_nonce_field' );
	$ids = (string) get_post_meta( $post->ID, '_iibpr_event_gallery', true );
	echo '<p class="description">Depois que o evento acontece, adicione as fotos aqui. Elas aparecem na página do evento.</p>';
	echo '<input type="hidden" id="iibpr_event_gallery" name="_iibpr_event_gallery" value="' . esc_attr( $ids ) . '">';
	echo '<div id="iibpr-gal-prev" style="display:flex;flex-wrap:wrap;gap:6px;margin:8px 0"></div>';
	echo '<button type="button" class="button" id="iibpr-gal-btn">Escolher fotos</button>';
	?>
	<script>
	(function(){
		var inp=document.getElementById('iibpr_event_gallery'),prev=document.getElementById('iibpr-gal-prev'),btn=document.getElementById('iibpr-gal-btn');
		function mostrar(urls){prev.innerHTML='';urls.forEach(function(u){var i=document.createElement('img');i.src=u;i.style.cssText='width:72px;height:72px;object-fit:cover;border-radius:6px';prev.appendChild(i);});}
		btn.addEventListener('click',function(){
			var f=wp.media({title:'Fotos do evento',button:{text:'Usar estas fotos'},multiple:true,library:{type:'image'}});
			f.on('select',function(){var sel=f.state().get('selection').toJSON();inp.value=sel.map(function(a){return a.id}).join(',');mostrar(sel.map(function(a){return (a.sizes&&a.sizes.thumbnail?a.sizes.thumbnail.url:a.url)}));});
			f.open();
		});
	})();
	</script>
	<?php
}

function iibpr_evento_galeria_salvar( $post_id ) {
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) { return; }
	if ( ! isset( $_POST['iibpr_galeria_nonce_field'] ) || ! wp_verify_nonce( $_POST['iibpr_galeria_nonce_field'], 'iibpr_galeria_nonce' ) || ! current_user_can( 'edit_post', $post_id ) ) { return; }
	$ids = isset( $_POST['_iibpr_event_gallery'] ) ? implode( ',', array_filter( array_map( 'absint', explode( ',', wp_unslash( $_POST['_iibpr_event_gallery'] ) ) ) ) ) : '';
	update_post_meta( $post_id, '_iibpr_event_gallery', $ids );
}
add_action( 'save_post_iibpr_evento', 'iibpr_evento_galeria_salvar' );

/** Carrega a Biblioteca de Mídia no editor de eventos. */
add_action( 'admin_enqueue_scripts', function ( $hook ) {
	$s = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
	if ( $s && 'iibpr_evento' === $s->post_type && in_array( $hook, array( 'post.php', 'post-new.php' ), true ) ) {
		wp_enqueue_media();
	}
} );
