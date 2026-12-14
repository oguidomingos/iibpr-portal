<?php
/** Página da trilha: lista de cursos em ordem, com o andamento do aluno. */
get_header();
while ( have_posts() ) : the_post();
	$tid    = get_the_ID();
	$cursos = iibpr_trilha_cursos( $tid );
	$uid    = get_current_user_id();
	?>
	<main id="main" class="site-main">
	<?php get_template_part( 'template-parts/page-hero', null, array(
		'id' => 'trilha-hero', 'modelo' => 'texto', 'etiqueta' => 'Trilha de formação',
		'titulo' => get_the_title(), 'subtitulo' => has_excerpt() ? get_the_excerpt() : '',
	) ); ?>
		<section class="section-padding bg-warm-white">
			<div class="container-narrow max-w-3xl mx-auto">
				<?php if ( get_the_content() ) : ?><div class="prose max-w-none mb-10"><?php the_content(); ?></div><?php endif; ?>
				<?php if ( ! $cursos ) : ?>
					<p class="text-center text-gray-500">Esta trilha ainda não tem cursos.</p>
				<?php else : ?>
				<ol class="iibpr-trilha space-y-4" style="list-style:none;padding:0;margin:0">
					<?php foreach ( $cursos as $i => $cid ) :
						$tem  = $uid && iibpr_user_has_course( $uid, $cid );
						$pct  = $tem ? iibpr_curso_percentual( $uid, $cid ) : 0;
						$est  = ! $tem ? 'a-fazer' : ( $pct >= 100 ? 'concluido' : 'andamento' );
						$rot  = array( 'a-fazer' => 'A fazer', 'andamento' => 'Em andamento', 'concluido' => 'Concluído' );
						$cor  = array( 'a-fazer' => '#8a94a0', 'andamento' => '#6CB350', 'concluido' => '#14602b' );
						?>
					<li class="flex gap-4 items-stretch">
						<div class="flex flex-col items-center">
							<span class="flex items-center justify-center w-10 h-10 rounded-full text-white font-bold" style="background:<?php echo esc_attr( $cor[ $est ] ); ?>"><?php echo 'concluido' === $est ? '✓' : (int) ( $i + 1 ); ?></span>
							<?php if ( $i < count( $cursos ) - 1 ) : ?><span class="flex-1 w-0.5 mt-1" style="background:#cfe3c4"></span><?php endif; ?>
						</div>
						<a href="<?php echo esc_url( get_permalink( $cid ) ); ?>" class="flex-1 block bg-white rounded-2xl p-5 shadow-sm hover:shadow-lg transition-shadow no-underline">
							<div class="flex items-center justify-between gap-3">
								<h2 class="text-lg font-bold text-gray-900" style="font-family:'Playfair Display',serif"><?php echo esc_html( get_the_title( $cid ) ); ?></h2>
								<span class="text-xs font-semibold px-3 py-1 rounded-full text-white whitespace-nowrap" style="background:<?php echo esc_attr( $cor[ $est ] ); ?>"><?php echo esc_html( $rot[ $est ] ); ?></span>
							</div>
							<?php if ( has_excerpt( $cid ) ) : ?><p class="text-sm text-gray-600 mt-2"><?php echo esc_html( get_the_excerpt( $cid ) ); ?></p><?php endif; ?>
							<?php if ( $tem ) : ?><div class="mt-3 h-1.5 rounded-full bg-gray-100 overflow-hidden"><div style="width:<?php echo (int) $pct; ?>%;height:100%;background:#6CB350"></div></div><p class="text-xs text-gray-500 mt-1"><?php echo (int) $pct; ?>% concluído</p><?php endif; ?>
						</a>
					</li>
					<?php endforeach; ?>
				</ol>
				<?php endif; ?>
			</div>
		</section>
	</main>
<?php endwhile;
get_footer();
