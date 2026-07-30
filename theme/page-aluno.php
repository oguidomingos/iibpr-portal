<?php
/**
 * Template Name: Área do Aluno
 * Template Post Type: page
 */
get_header(); ?>

<main id="main" class="site-main">

	<?php if ( ! is_user_logged_in() ) : ?>
	<!-- Hero (apenas deslogado) -->
	<?php $aluno_bg = iibpr_get( 'iibpr_aluno_hero_bg' ); ?>
	<section id="aluno-hero" class="py-20 px-4 md:px-8 text-white text-center -mt-[72px] pt-[92px] relative overflow-hidden"
	         style="background-image: linear-gradient(135deg, rgba(64,72,86,0.88) 0%, rgba(58,90,42,0.82) 100%), url('<?php echo $aluno_bg ? esc_url( $aluno_bg ) : esc_url( get_template_directory_uri() . '/images/acao-grupo-2.jpg' ); ?>'); background-size: cover; background-position: center;">
		<div class="max-w-4xl mx-auto relative z-10">
			<h1 class="text-4xl md:text-5xl font-extrabold mb-4 page-hero-title"><?php echo esc_html( iibpr_get( 'iibpr_aluno_hero_title', 'Área do Aluno' ) ); ?></h1>
			<p class="text-xl opacity-90 page-hero-subtitle"><?php echo esc_html( iibpr_get( 'iibpr_aluno_hero_subtitle', 'Acesse seus cursos e materiais.' ) ); ?></p>
		</div>
	</section>

	<section class="section-padding bg-warm-white">
		<div class="max-w-lg mx-auto">
			<!-- Login Form -->
			<div class="iibpr-login-card card-hover p-8 fade-up">
				<h2 class="text-2xl font-bold text-gray-900 mb-6 text-center">Entrar</h2>

				<?php
				wp_login_form( array(
				    'redirect'       => get_permalink(),
				    'label_username' => 'Email ou Usuário',
				    'label_password' => 'Senha',
				    'label_remember' => 'Lembrar-me',
				    'label_log_in'   => 'Entrar',
				) );
				?>

				<div class="iibpr-login-lost text-center mt-6 text-sm text-gray-500">
					<a href="<?php echo esc_url( wp_lostpassword_url( get_permalink() ) ); ?>" class="text-iibpr-green no-underline hover:text-iibpr-green-dark">
						Esqueceu a senha?
					</a>
				</div>
			</div>
		</div>
	</section>
	<?php endif; ?>

	<?php if ( is_user_logged_in() ) :
		$uid = get_current_user_id();

		// Cursos do aluno.
		$owned = iibpr_get_user_courses( $uid );

		// Continuar assistindo.
		$continue = iibpr_get_continue_watching( $uid );

		// Explorar: cursos de streaming que o aluno ainda não tem.
		$all_stream = get_posts( array(
			'post_type'      => 'iibpr_curso',
			'posts_per_page' => -1,
			'meta_key'       => '_iibpr_course_is_streaming',
			'meta_value'     => '1',
			'orderby'        => 'title',
			'order'          => 'ASC',
			'fields'         => 'ids',
		) );
		$explore = array_values( array_diff( $all_stream, $owned ) );

		// Curso destacado para o billboard: o mais recente em progresso, senão o primeiro possuído.
		$billboard_curso = 0;
		$resume_url      = '';
		if ( ! empty( $continue ) ) {
			$billboard_curso = $continue[0]['curso_id'];
			$resume_url      = get_permalink( $continue[0]['aula_id'] );
		} elseif ( ! empty( $owned ) ) {
			$billboard_curso = $owned[0];
		} elseif ( ! empty( $explore ) ) {
			$billboard_curso = $explore[0];
		}
	?>
	<section class="iibpr-stream iibpr-stream-page -mt-[72px] pt-[72px] bg-neutral-950 text-white pb-14 md:pb-20">
		<div class="max-w-7xl mx-auto px-4 md:px-8 pt-8 md:pt-10">

			<div class="flex items-center justify-between mb-8 md:mb-10 pb-5 border-b border-white/10">
				<h2 class="text-xl md:text-2xl font-bold text-white">Olá, <span class="text-iibpr-light"><?php echo esc_html( wp_get_current_user()->display_name ); ?></span></h2>
				<a href="<?php echo esc_url( wp_logout_url( home_url() ) ); ?>" class="inline-flex items-center gap-1.5 text-sm text-neutral-400 no-underline hover:text-white transition-colors">Sair<?php iibpr_icon( 'log-out', 'w-4 h-4' ); ?></a>
			</div>

			<div class="space-y-10 md:space-y-14">

			<?php
			if ( $billboard_curso ) {
				get_template_part( 'template-parts/streaming/hero-billboard', null, array(
					'curso_id'   => $billboard_curso,
					'resume_url' => $resume_url,
				) );
			}

			// Row: Continuar assistindo (episódios).
			if ( ! empty( $continue ) ) {
				$cards = '';
				foreach ( $continue as $item ) {
					$prog = iibpr_get_lesson_progress( $uid, $item['aula_id'] );
					ob_start();
					get_template_part( 'template-parts/streaming/card-episode', null, array(
						'aula_id'  => $item['aula_id'],
						'progress' => isset( $prog['pct'] ) ? (int) $prog['pct'] : 0,
					) );
					$cards .= ob_get_clean();
				}
				get_template_part( 'template-parts/streaming/row', null, array(
					'title' => 'Continuar assistindo',
					'cards' => $cards,
				) );
			}

			// Row: Meus cursos.
			if ( ! empty( $owned ) ) {
				$cards = '';
				foreach ( $owned as $cid ) {
					if ( 'iibpr_curso' !== get_post_type( $cid ) ) continue;
					ob_start();
					get_template_part( 'template-parts/streaming/card-course', null, array(
						'curso_id' => $cid,
						'owned'    => true,
					) );
					$cards .= ob_get_clean();
				}
				get_template_part( 'template-parts/streaming/row', null, array(
					'title' => 'Meus cursos',
					'cards' => $cards,
				) );
			}

			// Row: Explorar (comprar).
			if ( ! empty( $explore ) ) {
				$cards = '';
				foreach ( $explore as $cid ) {
					ob_start();
					get_template_part( 'template-parts/streaming/card-course', null, array(
						'curso_id' => $cid,
						'owned'    => false,
					) );
					$cards .= ob_get_clean();
				}
				get_template_part( 'template-parts/streaming/row', null, array(
					'title' => 'Explorar cursos',
					'cards' => $cards,
				) );
			}

			if ( empty( $owned ) && empty( $explore ) ) : ?>
				<div class="p-8 rounded-xl bg-neutral-900 text-center text-neutral-400">
					Nenhum curso disponível ainda. Volte em breve.
				</div>
			<?php endif; ?>

			</div>
		</div>
	</section>
	<?php endif; ?>

</main>

<?php get_footer(); ?>
