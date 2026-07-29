<?php
/**
 * Barra de navegação (breadcrumb) da área de membros.
 *
 * Args:
 *   'curso_id' => int    Curso atual (opcional).
 *   'aula'     => string Título da aula atual (opcional).
 *   'root'     => bool   Exibe apenas a raiz "Área do Aluno".
 */
$n = wp_parse_args( $args ?? array(), array( 'curso_id' => 0, 'aula' => '', 'root' => false ) );

$aluno_url = function_exists( 'iibpr_aluno_page_url' ) ? iibpr_aluno_page_url() : '';
if ( ! $aluno_url ) {
	return;
}

$curso_id  = (int) $n['curso_id'];
$sep_class = 'w-3.5 h-3.5 text-neutral-600 shrink-0';
?>
<nav class="iibpr-stream-nav flex items-center gap-1.5 flex-wrap text-sm mb-5 md:mb-6" aria-label="Navegação da área de membros">
	<a href="<?php echo esc_url( $aluno_url ); ?>"
	   class="inline-flex items-center gap-1.5 text-neutral-400 no-underline hover:text-white transition-colors">
		<?php iibpr_icon( 'layout-grid', 'w-4 h-4 shrink-0' ); ?>
		<span>Área do Aluno</span>
	</a>

	<?php if ( $curso_id ) : ?>
		<?php iibpr_icon( 'chevron-right', $sep_class ); ?>
		<?php if ( $n['aula'] ) : ?>
			<a href="<?php echo esc_url( get_permalink( $curso_id ) ); ?>"
			   class="block text-neutral-400 no-underline hover:text-white transition-colors max-w-[38vw] md:max-w-none truncate">
				<?php echo esc_html( get_the_title( $curso_id ) ); ?>
			</a>
			<?php iibpr_icon( 'chevron-right', $sep_class ); ?>
			<span class="block text-white font-medium max-w-[38vw] md:max-w-none truncate"><?php echo esc_html( $n['aula'] ); ?></span>
		<?php else : ?>
			<span class="block text-white font-medium max-w-[62vw] md:max-w-none truncate"><?php echo esc_html( get_the_title( $curso_id ) ); ?></span>
		<?php endif; ?>
	<?php endif; ?>
</nav>
