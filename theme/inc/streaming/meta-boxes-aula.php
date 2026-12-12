<?php
/**
 * IIBPR Streaming — Meta boxes da Aula e painel de Aulas no Curso.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Registra as meta boxes de streaming.
 */
function iibpr_register_streaming_meta_boxes() {
    add_meta_box( 'iibpr_aula_details', __( 'Vídeo da Aula', 'iibpr-theme' ), 'iibpr_aula_meta_box_cb', 'iibpr_aula', 'normal', 'high' );
    add_meta_box( 'iibpr_curso_streaming', __( 'Área de Membros (Streaming)', 'iibpr-theme' ), 'iibpr_curso_streaming_meta_box_cb', 'iibpr_curso', 'normal', 'default' );
    add_meta_box( 'iibpr_curso_aulas', __( 'Aulas deste Curso', 'iibpr-theme' ), 'iibpr_curso_aulas_meta_box_cb', 'iibpr_curso', 'side', 'default' );
}
add_action( 'add_meta_boxes', 'iibpr_register_streaming_meta_boxes' );

/**
 * Meta box da Aula: curso, módulo, Bunny ID, duração, preview, material.
 */
function iibpr_aula_meta_box_cb( $post ) {
    wp_nonce_field( 'iibpr_aula_nonce', 'iibpr_aula_nonce_field' );

    // Pré-preenche o curso quando vindo de "Adicionar aula" a partir do curso.
    $curso_id = (int) get_post_meta( $post->ID, '_iibpr_aula_curso_id', true );
    if ( ! $curso_id && isset( $_GET['iibpr_curso'] ) ) {
        $curso_id = (int) $_GET['iibpr_curso'];
    }

    $modulo    = get_post_meta( $post->ID, '_iibpr_aula_modulo', true );
    $bunny     = get_post_meta( $post->ID, '_iibpr_aula_bunny_video_id', true );
    $duracao   = get_post_meta( $post->ID, '_iibpr_aula_duracao', true );
    $preview   = get_post_meta( $post->ID, '_iibpr_aula_free_preview', true );
    $material  = get_post_meta( $post->ID, '_iibpr_aula_material_url', true );

    $cursos = get_posts( array( 'post_type' => 'iibpr_curso', 'posts_per_page' => -1, 'orderby' => 'title', 'order' => 'ASC' ) );

    $tipo   = function_exists( 'iibpr_lesson_type' ) ? iibpr_lesson_type( $post->ID ) : 'video';
    $quiz   = get_post_meta( $post->ID, '_iibpr_aula_quiz', true );
    $av_dt  = get_post_meta( $post->ID, '_iibpr_aula_aovivo_data', true );
    $av_rp  = get_post_meta( $post->ID, '_iibpr_aula_aovivo_replay', true );

    echo '<table class="form-table">';

    echo '<tr><th><label for="_iibpr_aula_tipo">Tipo de conteúdo</label></th><td>';
    echo '<select id="_iibpr_aula_tipo" name="_iibpr_aula_tipo">';
    foreach ( iibpr_lesson_types() as $slug => $info ) {
        echo '<option value="' . esc_attr( $slug ) . '" ' . selected( $tipo, $slug, false ) . '>' . esc_html( $info[0] ) . '</option>';
    }
    echo '</select><p class="description" id="iibpr-tipo-ajuda"></p></td></tr>';

    echo '<tr class="iibpr-tr-aovivo"><th><label for="_iibpr_aula_aovivo_data">Data e hora do encontro</label></th><td><input type="datetime-local" id="_iibpr_aula_aovivo_data" name="_iibpr_aula_aovivo_data" value="' . esc_attr( $av_dt ) . '"></td></tr>';
    echo '<tr class="iibpr-tr-aovivo"><th><label for="_iibpr_aula_aovivo_replay">Link da gravação</label></th><td><input type="url" id="_iibpr_aula_aovivo_replay" name="_iibpr_aula_aovivo_replay" value="' . esc_attr( $av_rp ) . '" class="regular-text" placeholder="https://youtu.be/..."><p class="description">Depois do encontro, cole aqui a gravação (YouTube, Vimeo ou MP4).</p></td></tr>';
    echo '<tr class="iibpr-tr-quiz"><th><label for="_iibpr_aula_quiz">Perguntas do quiz</label></th><td><textarea id="_iibpr_aula_quiz" name="_iibpr_aula_quiz" rows="6" class="large-text" placeholder="Qual é o foco da PRP?|O corpo em relação;Só a fala;Só exercícios|1">' . esc_textarea( $quiz ) . '</textarea><p class="description">Uma pergunta por linha: <code>Pergunta|Opção A;Opção B;Opção C|número da correta</code>. Nota mínima: 70%.</p></td></tr>';

    echo '<tr><th><label for="_iibpr_aula_curso_id">Curso</label></th><td>';
    echo '<select id="_iibpr_aula_curso_id" name="_iibpr_aula_curso_id" class="regular-text">';
    echo '<option value="">— Selecione o curso —</option>';
    foreach ( $cursos as $c ) {
        echo '<option value="' . esc_attr( $c->ID ) . '" ' . selected( $curso_id, $c->ID, false ) . '>' . esc_html( $c->post_title ) . '</option>';
    }
    echo '</select></td></tr>';

    echo '<tr><th><label for="_iibpr_aula_modulo">Módulo / Temporada</label></th><td>';
    echo '<input type="text" id="_iibpr_aula_modulo" name="_iibpr_aula_modulo" value="' . esc_attr( $modulo ) . '" class="regular-text" placeholder="Ex: Módulo 1 — Fundamentos">';
    echo '<p class="description">Deixe vazio para agrupar em "Aulas". A ordem dos episódios usa o campo <strong>Ordem</strong> (Atributos da Página).</p></td></tr>';

    echo '<tr class="iibpr-tr-conteudo"><th><label for="_iibpr_aula_bunny_video_id">Conteúdo (vídeo, áudio, PDF ou slides)</label></th><td>';
    echo '<input type="text" id="_iibpr_aula_bunny_video_id" name="_iibpr_aula_bunny_video_id" value="' . esc_attr( $bunny ) . '" class="regular-text" placeholder="GUID do vídeo no Bunny Stream">';
    echo '<p class="description">Cole o GUID do vídeo (aba Bunny Stream → vídeo → GUID). Para enviar um arquivo (MP4, MP3 ou PDF) direto do computador, use o botão <strong>Enviar arquivo</strong> ao lado.</p></td></tr>';

    echo '<tr><th><label for="_iibpr_aula_duracao">Duração</label></th><td>';
    echo '<input type="text" id="_iibpr_aula_duracao" name="_iibpr_aula_duracao" value="' . esc_attr( $duracao ) . '" class="regular-text" placeholder="Ex: 12:45">';
    echo '</td></tr>';

    $materiais = get_post_meta( $post->ID, '_iibpr_aula_materiais', true );
    echo '<tr><th><label for="_iibpr_aula_materiais">Materiais de apoio</label></th><td>';
    echo '<textarea id="_iibpr_aula_materiais" name="_iibpr_aula_materiais" rows="4" class="large-text" placeholder="Apostila do módulo|https://.../apostila.pdf' . "\n" . 'Slides da aula|https://.../slides.pptx">' . esc_textarea( $materiais ) . '</textarea>';
    echo '<p class="description">Um material por linha, no formato <code>Título|URL</code>. Envie os arquivos pela <a href="' . esc_url( admin_url( 'media-new.php' ) ) . '" target="_blank">Biblioteca de Mídia</a> e cole a URL aqui. Aceita PDF, DOCX, PPTX, XLSX, ZIP etc.</p>';
    echo '</td></tr>';

    echo '<tr><th><label for="_iibpr_aula_material_url">Material (URL única — legado)</label></th><td>';
    echo '<input type="url" id="_iibpr_aula_material_url" name="_iibpr_aula_material_url" value="' . esc_attr( $material ) . '" class="regular-text" placeholder="https://... (use o campo acima de preferência)">';
    echo '</td></tr>';

    echo '<tr><th><label for="_iibpr_aula_free_preview">Prévia gratuita</label></th><td>';
    echo '<input type="checkbox" id="_iibpr_aula_free_preview" name="_iibpr_aula_free_preview" value="1" ' . checked( $preview, '1', false ) . '>';
    echo ' <span class="description">Liberar esta aula como trailer, mesmo sem compra.</span></td></tr>';

    echo '</table>';
}

/**
 * Meta box do Curso: ativa streaming + vincula produto WooCommerce + hero.
 */
function iibpr_curso_streaming_meta_box_cb( $post ) {
    wp_nonce_field( 'iibpr_curso_streaming_nonce', 'iibpr_curso_streaming_nonce_field' );

    $is_streaming = get_post_meta( $post->ID, '_iibpr_course_is_streaming', true );
    $wc_product   = (int) get_post_meta( $post->ID, '_iibpr_course_wc_product_id', true );
    $hero         = get_post_meta( $post->ID, '_iibpr_course_hero_img', true );

    echo '<table class="form-table">';

    echo '<tr><th><label for="_iibpr_course_is_streaming">Ativar área de membros</label></th><td>';
    echo '<input type="checkbox" id="_iibpr_course_is_streaming" name="_iibpr_course_is_streaming" value="1" ' . checked( $is_streaming, '1', false ) . '>';
    echo ' <span class="description">Este curso tem aulas em vídeo (Netflix).</span></td></tr>';

    echo '<tr><th><label for="_iibpr_course_wc_product_id">Produto WooCommerce (ID)</label></th><td>';
    echo '<input type="number" id="_iibpr_course_wc_product_id" name="_iibpr_course_wc_product_id" value="' . esc_attr( $wc_product ?: '' ) . '" class="small-text" placeholder="0">';
    echo '<p class="description">ID do produto Woo que libera este curso na compra. (Fase de vendas.)</p></td></tr>';

    echo '<tr><th><label for="_iibpr_course_hero_img">Imagem de destaque (hero)</label></th><td>';
    echo '<input type="url" id="_iibpr_course_hero_img" name="_iibpr_course_hero_img" value="' . esc_attr( $hero ) . '" class="regular-text" placeholder="https://... (1440x475)">';
    echo '</td></tr>';

    $materiais = get_post_meta( $post->ID, '_iibpr_course_materiais', true );
    echo '<tr><th><label for="_iibpr_course_materiais">Materiais do curso</label></th><td>';
    echo '<textarea id="_iibpr_course_materiais" name="_iibpr_course_materiais" rows="4" class="large-text" placeholder="Apostila completa|https://.../apostila.pdf' . "\n" . 'Cronograma|https://.../cronograma.docx">' . esc_textarea( $materiais ) . '</textarea>';
    echo '<p class="description">Materiais gerais do curso (um por linha, <code>Título|URL</code>). Os materiais de cada aula são cadastrados na própria aula.</p>';
    echo '</td></tr>';

    echo '</table>';
}

/**
 * Meta box lateral no Curso: lista aulas e link para adicionar.
 */
function iibpr_curso_aulas_meta_box_cb( $post ) {
    $add_url = admin_url( 'post-new.php?post_type=iibpr_aula&iibpr_curso=' . $post->ID );

    if ( 'auto-draft' === $post->post_status ) {
        echo '<p class="description">Salve o curso primeiro para poder adicionar aulas.</p>';
        return;
    }

    $lessons = iibpr_get_course_lessons( $post->ID );
    if ( $lessons ) {
        echo '<ol style="margin-left:1.2em;">';
        foreach ( $lessons as $lesson ) {
            $mod  = get_post_meta( $lesson->ID, '_iibpr_aula_modulo', true );
            $edit = get_edit_post_link( $lesson->ID );
            echo '<li><a href="' . esc_url( $edit ) . '">' . esc_html( $lesson->post_title ) . '</a>';
            if ( $mod ) {
                echo ' <span class="description">(' . esc_html( $mod ) . ')</span>';
            }
            echo '</li>';
        }
        echo '</ol>';
    } else {
        echo '<p class="description">Nenhuma aula ainda.</p>';
    }

    echo '<p><a href="' . esc_url( $add_url ) . '" class="button button-primary">+ Adicionar aula</a></p>';
}

/**
 * Salva as metas de streaming.
 */
function iibpr_save_streaming_meta( $post_id ) {
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) return;
    if ( ! current_user_can( 'edit_post', $post_id ) ) return;

    $post_type = get_post_type( $post_id );

    if ( 'iibpr_aula' === $post_type && isset( $_POST['iibpr_aula_nonce_field'] ) && wp_verify_nonce( $_POST['iibpr_aula_nonce_field'], 'iibpr_aula_nonce' ) ) {
        update_post_meta( $post_id, '_iibpr_aula_curso_id', isset( $_POST['_iibpr_aula_curso_id'] ) ? (int) $_POST['_iibpr_aula_curso_id'] : 0 );
        update_post_meta( $post_id, '_iibpr_aula_modulo', isset( $_POST['_iibpr_aula_modulo'] ) ? sanitize_text_field( $_POST['_iibpr_aula_modulo'] ) : '' );
        update_post_meta( $post_id, '_iibpr_aula_bunny_video_id', isset( $_POST['_iibpr_aula_bunny_video_id'] ) ? sanitize_text_field( $_POST['_iibpr_aula_bunny_video_id'] ) : '' );
        update_post_meta( $post_id, '_iibpr_aula_duracao', isset( $_POST['_iibpr_aula_duracao'] ) ? sanitize_text_field( $_POST['_iibpr_aula_duracao'] ) : '' );
        update_post_meta( $post_id, '_iibpr_aula_material_url', isset( $_POST['_iibpr_aula_material_url'] ) ? esc_url_raw( $_POST['_iibpr_aula_material_url'] ) : '' );
        update_post_meta( $post_id, '_iibpr_aula_materiais', isset( $_POST['_iibpr_aula_materiais'] ) ? sanitize_textarea_field( $_POST['_iibpr_aula_materiais'] ) : '' );
        $tipos_ok = array_keys( iibpr_lesson_types() );
        $tipo_in  = isset( $_POST['_iibpr_aula_tipo'] ) ? sanitize_key( $_POST['_iibpr_aula_tipo'] ) : 'video';
        update_post_meta( $post_id, '_iibpr_aula_tipo', in_array( $tipo_in, $tipos_ok, true ) ? $tipo_in : 'video' );
        update_post_meta( $post_id, '_iibpr_aula_quiz', isset( $_POST['_iibpr_aula_quiz'] ) ? sanitize_textarea_field( $_POST['_iibpr_aula_quiz'] ) : '' );
        update_post_meta( $post_id, '_iibpr_aula_aovivo_data', isset( $_POST['_iibpr_aula_aovivo_data'] ) ? sanitize_text_field( $_POST['_iibpr_aula_aovivo_data'] ) : '' );
        update_post_meta( $post_id, '_iibpr_aula_aovivo_replay', isset( $_POST['_iibpr_aula_aovivo_replay'] ) ? esc_url_raw( $_POST['_iibpr_aula_aovivo_replay'] ) : '' );
        update_post_meta( $post_id, '_iibpr_aula_free_preview', isset( $_POST['_iibpr_aula_free_preview'] ) ? '1' : '0' );
    }

    if ( 'iibpr_curso' === $post_type && isset( $_POST['iibpr_curso_streaming_nonce_field'] ) && wp_verify_nonce( $_POST['iibpr_curso_streaming_nonce_field'], 'iibpr_curso_streaming_nonce' ) ) {
        update_post_meta( $post_id, '_iibpr_course_is_streaming', isset( $_POST['_iibpr_course_is_streaming'] ) ? '1' : '0' );
        update_post_meta( $post_id, '_iibpr_course_wc_product_id', isset( $_POST['_iibpr_course_wc_product_id'] ) ? (int) $_POST['_iibpr_course_wc_product_id'] : 0 );
        update_post_meta( $post_id, '_iibpr_course_hero_img', isset( $_POST['_iibpr_course_hero_img'] ) ? esc_url_raw( $_POST['_iibpr_course_hero_img'] ) : '' );
        update_post_meta( $post_id, '_iibpr_course_materiais', isset( $_POST['_iibpr_course_materiais'] ) ? sanitize_textarea_field( $_POST['_iibpr_course_materiais'] ) : '' );
    }
}
add_action( 'save_post', 'iibpr_save_streaming_meta' );

/* --------------------------------------------------
   Concessão manual de acesso (F1) — no perfil do usuário
   -------------------------------------------------- */

/**
 * Campo no perfil do usuário: marcar cursos liberados manualmente.
 */
function iibpr_user_courses_field( $user ) {
    if ( ! current_user_can( 'edit_users' ) ) return;

    $enrolled = iibpr_get_user_courses( $user->ID );
    $cursos   = get_posts( array( 'post_type' => 'iibpr_curso', 'posts_per_page' => -1, 'orderby' => 'title', 'order' => 'ASC' ) );

    echo '<h2 id="iibpr-cursos-liberados">Cursos liberados (IIBPR)</h2>';
    wp_nonce_field( 'iibpr_user_courses_nonce', 'iibpr_user_courses_nonce_field' );
    echo '<table class="form-table"><tr><th>Acesso aos cursos</th><td>';
    if ( $cursos ) {
        foreach ( $cursos as $c ) {
            $checked = in_array( (int) $c->ID, $enrolled, true ) ? 'checked' : '';
            echo '<label style="display:block;margin-bottom:4px;"><input type="checkbox" name="iibpr_user_courses[]" value="' . esc_attr( $c->ID ) . '" ' . $checked . '> ' . esc_html( $c->post_title ) . '</label>';
        }
    } else {
        echo '<span class="description">Nenhum curso cadastrado.</span>';
    }
    echo '</td></tr></table>';
}
add_action( 'show_user_profile', 'iibpr_user_courses_field' );
add_action( 'edit_user_profile', 'iibpr_user_courses_field' );

/**
 * Salva os cursos liberados manualmente pelo admin.
 */
function iibpr_save_user_courses( $user_id ) {
    if ( ! current_user_can( 'edit_user', $user_id ) ) return;
    if ( ! isset( $_POST['iibpr_user_courses_nonce_field'] ) || ! wp_verify_nonce( $_POST['iibpr_user_courses_nonce_field'], 'iibpr_user_courses_nonce' ) ) return;

    $selected = isset( $_POST['iibpr_user_courses'] ) ? array_map( 'intval', (array) $_POST['iibpr_user_courses'] ) : array();
    update_user_meta( $user_id, '_iibpr_enrolled_courses', array_values( array_unique( $selected ) ) );
}
add_action( 'personal_options_update', 'iibpr_save_user_courses' );
add_action( 'edit_user_profile_update', 'iibpr_save_user_courses' );
