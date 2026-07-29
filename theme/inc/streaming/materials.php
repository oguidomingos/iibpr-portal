<?php
/**
 * IIBPR Streaming — Materiais de apoio (PDF, DOCX, apresentações etc.).
 *
 * Formato dos campos (textarea, um material por linha): Título|URL
 * A URL pode vir da Biblioteca de Mídia do WP (upload pelo painel) ou externa.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Converte o textarea "Título|URL" em lista de materiais.
 *
 * @param string $raw Conteúdo do campo.
 * @return array Lista de array( 'title' => ..., 'url' => ..., 'ext' => ... ).
 */
function iibpr_parse_materials( $raw ) {
    if ( ! $raw ) {
        return array();
    }
    $items = array();
    foreach ( array_filter( array_map( 'trim', explode( "\n", $raw ) ) ) as $line ) {
        $parts = array_map( 'trim', explode( '|', $line, 2 ) );
        if ( count( $parts ) === 2 && preg_match( '#^https?://#i', $parts[1] ) ) {
            $title = $parts[0];
            $url   = $parts[1];
        } elseif ( preg_match( '#^https?://#i', $parts[0] ) ) {
            $url   = $parts[0];
            $title = urldecode( basename( parse_url( $url, PHP_URL_PATH ) ) );
        } else {
            continue;
        }
        $ext = strtolower( pathinfo( parse_url( $url, PHP_URL_PATH ), PATHINFO_EXTENSION ) );
        $items[] = array( 'title' => $title, 'url' => $url, 'ext' => $ext );
    }
    return $items;
}

/**
 * Ícone Lucide + rótulo do tipo de arquivo pela extensão.
 *
 * @param string $ext Extensão (sem ponto).
 * @return array array( 'icon' => nome do ícone, 'label' => rótulo curto ).
 */
function iibpr_material_type( $ext ) {
    switch ( $ext ) {
        case 'pdf':
            return array( 'icon' => 'file-text', 'label' => 'PDF' );
        case 'doc':
        case 'docx':
        case 'odt':
        case 'rtf':
            return array( 'icon' => 'file-text', 'label' => 'Documento' );
        case 'ppt':
        case 'pptx':
        case 'odp':
        case 'key':
            return array( 'icon' => 'presentation', 'label' => 'Apresentação' );
        case 'xls':
        case 'xlsx':
        case 'ods':
        case 'csv':
            return array( 'icon' => 'sheet', 'label' => 'Planilha' );
        case 'png':
        case 'jpg':
        case 'jpeg':
        case 'webp':
        case 'svg':
            return array( 'icon' => 'image', 'label' => 'Imagem' );
        case 'zip':
        case 'rar':
            return array( 'icon' => 'file', 'label' => 'Arquivo' );
        default:
            return array( 'icon' => 'file', 'label' => strtoupper( $ext ?: 'Link' ) );
    }
}

/**
 * Materiais de uma aula (novo campo + retrocompat. com o campo antigo de URL única).
 *
 * @param int $aula_id ID da aula.
 * @return array
 */
function iibpr_get_lesson_materials( $aula_id ) {
    $items = iibpr_parse_materials( get_post_meta( $aula_id, '_iibpr_aula_materiais', true ) );

    $legacy = get_post_meta( $aula_id, '_iibpr_aula_material_url', true );
    if ( $legacy && preg_match( '#^https?://#i', $legacy ) ) {
        $urls = wp_list_pluck( $items, 'url' );
        if ( ! in_array( $legacy, $urls, true ) ) {
            $ext     = strtolower( pathinfo( parse_url( $legacy, PHP_URL_PATH ), PATHINFO_EXTENSION ) );
            $items[] = array( 'title' => 'Material de apoio', 'url' => $legacy, 'ext' => $ext );
        }
    }
    return $items;
}

/**
 * Materiais do curso (gerais) + agregado das aulas.
 *
 * @param int  $curso_id       ID do curso.
 * @param bool $include_aulas  Incluir também os materiais de cada aula.
 * @return array Lista de materiais; itens de aula ganham a chave 'aula'.
 */
function iibpr_get_course_materials( $curso_id, $include_aulas = true ) {
    $items = iibpr_parse_materials( get_post_meta( $curso_id, '_iibpr_course_materiais', true ) );

    if ( $include_aulas ) {
        foreach ( iibpr_get_course_lessons( $curso_id ) as $lesson ) {
            foreach ( iibpr_get_lesson_materials( $lesson->ID ) as $m ) {
                $m['aula'] = $lesson->post_title;
                $items[]   = $m;
            }
        }
    }
    return $items;
}
