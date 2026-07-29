<?php
/**
 * Ícones Lucide (https://lucide.dev) como SVG inline.
 *
 * Sem CDN, sem webfont, sem dependência de JS: os paths oficiais ficam
 * num mapa interno e são impressos diretamente no HTML.
 *
 * @package IIBPR
 */

defined( 'ABSPATH' ) || exit;

/**
 * Retorna o conteúdo interno (paths) de um ícone Lucide.
 *
 * @param string $name Nome do ícone (kebab-case, igual ao Lucide).
 * @return string
 */
function iibpr_icon_paths( $name ) {
	$icons = array(
		'play'          => '<polygon points="6 3 20 12 6 21 6 3"/>',
		'chevron-left'  => '<path d="m15 18-6-6 6-6"/>',
		'chevron-right' => '<path d="m9 18 6-6-6-6"/>',
		'arrow-left'    => '<path d="m12 19-7-7 7-7"/><path d="M19 12H5"/>',
		'download'      => '<path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" x2="12" y1="15" y2="3"/>',
		'check'         => '<path d="M20 6 9 17l-5-5"/>',
		'log-out'       => '<path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" x2="9" y1="12" y2="12"/>',
		'home'          => '<path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/>',
		'layout-grid'   => '<rect width="7" height="7" x="3" y="3" rx="1"/><rect width="7" height="7" x="14" y="3" rx="1"/><rect width="7" height="7" x="14" y="14" rx="1"/><rect width="7" height="7" x="3" y="14" rx="1"/>',
		'list-video'    => '<rect width="10" height="14" x="12" y="2" rx="2"/><path d="m18 7-4 2.5v-5L18 7z" fill="currentColor" stroke="none"/><path d="M3 6h6"/><path d="M3 12h6"/><path d="M3 18h6"/>',
		'library'       => '<path d="m16 6 4 14"/><path d="M12 6v14"/><path d="M8 8v12"/><path d="M4 4v16"/>',
		'clock'         => '<circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>',
		'lock'          => '<rect width="18" height="11" x="3" y="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/>',
		'book-open'     => '<path d="M12 7v14"/><path d="M3 18a1 1 0 0 1-1-1V4a1 1 0 0 1 1-1h5a4 4 0 0 1 4 4 4 4 0 0 1 4-4h5a1 1 0 0 1 1 1v13a1 1 0 0 1-1 1h-6a3 3 0 0 0-3 3 3 3 0 0 0-3-3z"/>',
	);

	return isset( $icons[ $name ] ) ? $icons[ $name ] : '';
}

/**
 * Renderiza um ícone Lucide inline.
 *
 * @param string $name    Nome do ícone.
 * @param string $classes Classes CSS do <svg>.
 * @param array  $attrs   Atributos extras (ex.: array( 'fill' => 'currentColor' )).
 * @return string
 */
function iibpr_get_icon( $name, $classes = 'w-5 h-5', $attrs = array() ) {
	$paths = iibpr_icon_paths( $name );
	if ( ! $paths ) {
		return '';
	}

	$defaults = array(
		'xmlns'           => 'http://www.w3.org/2000/svg',
		'viewBox'         => '0 0 24 24',
		'fill'            => 'none',
		'stroke'          => 'currentColor',
		'stroke-width'    => '2',
		'stroke-linecap'  => 'round',
		'stroke-linejoin' => 'round',
		'class'           => $classes,
		'aria-hidden'     => 'true',
		'focusable'       => 'false',
	);

	// Ícone sólido (ex.: triângulo do play).
	if ( isset( $attrs['fill'] ) && 'none' !== $attrs['fill'] ) {
		$defaults['stroke'] = 'none';
	}

	$final = array_merge( $defaults, is_array( $attrs ) ? $attrs : array() );

	$html = '<svg';
	foreach ( $final as $key => $value ) {
		if ( '' === $value || null === $value ) {
			continue;
		}
		$html .= ' ' . esc_attr( $key ) . '="' . esc_attr( $value ) . '"';
	}
	$html .= '>' . $paths . '</svg>';

	return $html;
}

/**
 * Ecoa um ícone Lucide inline.
 *
 * @param string $name    Nome do ícone.
 * @param string $classes Classes CSS.
 * @param array  $attrs   Atributos extras.
 * @return void
 */
function iibpr_icon( $name, $classes = 'w-5 h-5', $attrs = array() ) {
	echo iibpr_get_icon( $name, $classes, $attrs ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- SVG interno já sanitizado.
}
