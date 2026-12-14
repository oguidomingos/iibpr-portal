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
		'headphones'    => '<path d="M3 14h3a2 2 0 0 1 2 2v3a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-7a9 9 0 0 1 18 0v7a2 2 0 0 1-2 2h-1a2 2 0 0 1-2-2v-3a2 2 0 0 1 2-2h3"/>',
		'radio'         => '<path d="M4.9 19.1C1 15.2 1 8.8 4.9 4.9"/><path d="M7.8 16.2c-2.3-2.3-2.3-6.1 0-8.5"/><circle cx="12" cy="12" r="2"/><path d="M16.2 7.8c2.3 2.3 2.3 6.1 0 8.5"/><path d="M19.1 4.9C23 8.8 23 15.1 19.1 19"/>',
		'check-circle'  => '<path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><path d="m9 11 3 3L22 4"/>',
		'check'         => '<path d="M20 6 9 17l-5-5"/>',
		'log-out'       => '<path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" x2="9" y1="12" y2="12"/>',
		'home'          => '<path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/>',
		'layout-grid'   => '<rect width="7" height="7" x="3" y="3" rx="1"/><rect width="7" height="7" x="14" y="3" rx="1"/><rect width="7" height="7" x="14" y="14" rx="1"/><rect width="7" height="7" x="3" y="14" rx="1"/>',
		'list-video'    => '<rect width="10" height="14" x="12" y="2" rx="2"/><path d="m18 7-4 2.5v-5L18 7z" fill="currentColor" stroke="none"/><path d="M3 6h6"/><path d="M3 12h6"/><path d="M3 18h6"/>',
		'library'       => '<path d="m16 6 4 14"/><path d="M12 6v14"/><path d="M8 8v12"/><path d="M4 4v16"/>',
		'clock'         => '<circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>',
		'lock'          => '<rect width="18" height="11" x="3" y="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/>',
		'book-open'     => '<path d="M12 7v14"/><path d="M3 18a1 1 0 0 1-1-1V4a1 1 0 0 1 1-1h5a4 4 0 0 1 4 4 4 4 0 0 1 4-4h5a1 1 0 0 1 1 1v13a1 1 0 0 1-1 1h-6a3 3 0 0 0-3 3 3 3 0 0 0-3-3z"/>',
		'file-text'     => '<path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"/><path d="M14 2v4a2 2 0 0 0 2 2h4"/><path d="M10 9H8"/><path d="M16 13H8"/><path d="M16 17H8"/>',
		'presentation'  => '<path d="M2 3h20"/><path d="M21 3v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V3"/><path d="m7 21 5-5 5 5"/>',
		'file'          => '<path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"/><path d="M14 2v4a2 2 0 0 0 2 2h4"/>',
		'sheet'         => '<rect width="18" height="18" x="3" y="3" rx="2" ry="2"/><line x1="3" x2="21" y1="9" y2="9"/><line x1="3" x2="21" y1="15" y2="15"/><line x1="9" x2="9" y1="9" y2="21"/><line x1="15" x2="15" y1="9" y2="21"/>',
		'image'         => '<rect width="18" height="18" x="3" y="3" rx="2" ry="2"/><circle cx="9" cy="9" r="2"/><path d="m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21"/>',
		'shopping-cart' => '<circle cx="8" cy="21" r="1"/><circle cx="19" cy="21" r="1"/><path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12"/>',
		'party-popper'  => '<path d="M5.8 11.3 2 22l10.7-3.79"/><path d="M4 3h.01"/><path d="M22 8h.01"/><path d="M15 2h.01"/><path d="M22 20h.01"/><path d="m22 2-2.24.75a2.9 2.9 0 0 0-1.96 3.12c.1.86-.57 1.63-1.45 1.63h-.38c-.86 0-1.6.6-1.76 1.44L14 10"/><path d="m22 13-.82-.33c-.86-.34-1.82.2-1.98 1.11c-.11.7-.72 1.22-1.43 1.22H17"/><path d="m11 2 .33.82c.34.86-.2 1.82-1.11 1.98C9.52 4.9 9 5.52 9 6.23V7"/><path d="M11 13c1.93 1.93 2.83 4.17 2 5-.83.83-3.07-.07-5-2-1.93-1.93-2.83-4.17-2-5 .83-.83 3.07.07 5 2Z"/>',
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
