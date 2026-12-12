<?php
/**
 * IIBPR Streaming — Tipos de aula (todo tipo de conteúdo).
 *
 * Tipos: video, audio, pdf, texto, slides, aovivo, quiz, download.
 * Um único campo de "Conteúdo" (URL) + campos auxiliares por tipo.
 * O embed de vídeo aceita: GUID Bunny, MP4/WebM/OGG direto, YouTube, Vimeo, qualquer iframe https.
 */

defined( 'ABSPATH' ) || exit;

/** Lista de tipos: slug => [rótulo, ícone, ajuda]. */
function iibpr_lesson_types() {
	return array(
		'video'    => array( 'Vídeo', 'play', 'Bunny (GUID), MP4 enviado pelo painel, YouTube ou Vimeo.' ),
		'audio'    => array( 'Áudio / Podcast', 'headphones', 'MP3 enviado pelo painel ou link direto.' ),
		'pdf'      => array( 'PDF / Apostila (leitura)', 'file-text', 'PDF enviado pelo painel. O aluno lê na própria página.' ),
		'texto'    => array( 'Texto / Artigo', 'book-open', 'Use o editor de texto da aula (conteúdo escrito).' ),
		'slides'   => array( 'Slides', 'presentation', 'Link de embed do Google Slides ou PDF de slides.' ),
		'aovivo'   => array( 'Encontro ao vivo', 'radio', 'Link do Zoom, Meet ou YouTube Live + data e hora. Depois, o link da gravação.' ),
		'quiz'     => array( 'Quiz / Avaliação', 'check-circle', 'Perguntas de múltipla escolha, nota mínima 70%.' ),
		'download' => array( 'Materiais para baixar', 'download', 'Só arquivos de apoio (cadastrados em Materiais).' ),
	);
}

function iibpr_lesson_type( $aula_id ) {
	$t = get_post_meta( $aula_id, '_iibpr_aula_tipo', true );
	$types = iibpr_lesson_types();
	if ( $t && isset( $types[ $t ] ) ) {
		return $t;
	}
	// Compatibilidade: aulas antigas só tinham o campo de vídeo.
	return 'video';
}

/** Converte URL de YouTube/Vimeo em URL de embed; senão devolve '' . */
function iibpr_embed_from_url( $url ) {
	$url = trim( (string) $url );
	if ( preg_match( '#(?:youtube\.com/(?:watch\?v=|embed/|live/|shorts/)|youtu\.be/)([A-Za-z0-9_-]{6,15})#', $url, $m ) ) {
		return 'https://www.youtube-nocookie.com/embed/' . $m[1] . '?rel=0&modestbranding=1';
	}
	if ( preg_match( '#vimeo\.com/(?:video/)?(\d+)#', $url, $m ) ) {
		return 'https://player.vimeo.com/video/' . $m[1];
	}
	if ( preg_match( '#docs\.google\.com/presentation/d/([A-Za-z0-9_-]+)#', $url, $m ) ) {
		return 'https://docs.google.com/presentation/d/' . $m[1] . '/embed?start=false&loop=false&delayms=3000';
	}
	return '';
}

/** Perguntas do quiz: uma por linha "Pergunta|Opção A;Opção B;Opção C|2" (2 = alternativa correta, base 1). */
function iibpr_parse_quiz( $raw ) {
	$out = array();
	foreach ( array_filter( array_map( 'trim', explode( "\n", (string) $raw ) ) ) as $line ) {
		$p = array_map( 'trim', explode( '|', $line ) );
		if ( count( $p ) < 3 ) {
			continue;
		}
		$opts = array_values( array_filter( array_map( 'trim', explode( ';', $p[1] ) ) ) );
		$ok   = max( 1, (int) $p[2] );
		if ( count( $opts ) >= 2 && $ok <= count( $opts ) ) {
			$out[] = array( 'q' => $p[0], 'opts' => $opts, 'ok' => $ok - 1 );
		}
	}
	return $out;
}

/**
 * Renderiza o "palco" da aula conforme o tipo. Devolve HTML.
 */
function iibpr_render_lesson_stage( $aula_id ) {
	$tipo    = iibpr_lesson_type( $aula_id );
	$conteudo = trim( (string) get_post_meta( $aula_id, '_iibpr_aula_bunny_video_id', true ) );
	$is_url  = $conteudo && preg_match( '#^https?://#i', $conteudo );
	ob_start();

	switch ( $tipo ) {
		case 'audio':
			if ( $is_url ) {
				echo '<div class="iibpr-stage-audio rounded-xl bg-neutral-900 ring-1 ring-white/10 p-6 md:p-10">';
				echo '<div class="flex items-center gap-4 mb-6"><span class="inline-flex w-14 h-14 rounded-full bg-iibpr-green/15 text-iibpr-green items-center justify-center">';
				iibpr_icon( 'headphones', 'w-7 h-7' );
				echo '</span><div><p class="text-sm text-neutral-400">Áudio</p><p class="font-semibold text-white">' . esc_html( get_the_title( $aula_id ) ) . '</p></div></div>';
				echo '<audio id="iibpr-player-video" controls preload="metadata" class="w-full"><source src="' . esc_url( $conteudo ) . '"></audio>';
				echo '<div class="flex gap-2 mt-4 text-sm"><span class="text-neutral-400 mr-1 self-center">Velocidade</span>';
				foreach ( array( '0.75', '1', '1.25', '1.5', '2' ) as $s ) {
					echo '<button type="button" data-iibpr-speed="' . esc_attr( $s ) . '" class="px-3 py-1 rounded-md bg-neutral-800 hover:bg-neutral-700 text-neutral-200">' . esc_html( $s ) . 'x</button>';
				}
				echo '</div></div>';
			} else {
				iibpr_stage_empty( 'Áudio ainda não configurado para esta aula.' );
			}
			break;

		case 'pdf':
			if ( $is_url ) {
				echo '<div class="rounded-xl overflow-hidden ring-1 ring-white/10 bg-neutral-900">';
				echo '<iframe src="' . esc_url( $conteudo ) . '#toolbar=1&navpanes=0&view=FitH" title="' . esc_attr( get_the_title( $aula_id ) ) . '" class="w-full" style="height:min(78vh,820px);border:0;background:#fff"></iframe>';
				echo '<div class="flex flex-wrap items-center justify-between gap-3 p-3 text-sm text-neutral-300 border-t border-white/10"><span>Leitura na página. Prefere baixar?</span>';
				echo '<a class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-iibpr-green text-white no-underline" href="' . esc_url( $conteudo ) . '" download>Baixar PDF</a></div></div>';
			} else {
				iibpr_stage_empty( 'PDF ainda não configurado para esta aula.' );
			}
			break;

		case 'slides':
			$emb = $is_url ? iibpr_embed_from_url( $conteudo ) : '';
			if ( $emb ) {
				echo '<div class="aspect-video rounded-xl overflow-hidden ring-1 ring-white/10 bg-black"><iframe src="' . esc_url( $emb ) . '" class="w-full h-full" style="border:0" allowfullscreen loading="lazy"></iframe></div>';
			} elseif ( $is_url && preg_match( '#\.pdf(\?.*)?$#i', $conteudo ) ) {
				echo '<div class="rounded-xl overflow-hidden ring-1 ring-white/10"><iframe src="' . esc_url( $conteudo ) . '#toolbar=0&view=Fit" class="w-full" style="height:min(70vh,720px);border:0;background:#fff"></iframe></div>';
			} else {
				iibpr_stage_empty( 'Slides ainda não configurados para esta aula.' );
			}
			break;

		case 'aovivo':
			$quando = get_post_meta( $aula_id, '_iibpr_aula_aovivo_data', true );
			$replay = trim( (string) get_post_meta( $aula_id, '_iibpr_aula_aovivo_replay', true ) );
			$ts     = $quando ? strtotime( $quando ) : 0;
			$emb    = $replay ? iibpr_embed_from_url( $replay ) : '';
			if ( $emb ) {
				echo '<div class="aspect-video rounded-xl overflow-hidden ring-1 ring-white/10 bg-black"><iframe src="' . esc_url( $emb ) . '" class="w-full h-full" style="border:0" allowfullscreen loading="lazy"></iframe></div>';
				echo '<p class="mt-3 text-sm text-neutral-400">Gravação do encontro.</p>';
			} elseif ( $replay && preg_match( '#\.(mp4|webm)(\?.*)?$#i', $replay ) ) {
				echo '<video id="iibpr-player-video" controls playsinline preload="metadata" class="w-full rounded-xl bg-black"><source src="' . esc_url( $replay ) . '"></video>';
			} else {
				echo '<div class="rounded-xl bg-neutral-900 ring-1 ring-white/10 p-8 md:p-12 text-center">';
				echo '<span class="inline-flex w-14 h-14 rounded-full bg-iibpr-green/15 text-iibpr-green items-center justify-center mb-4">';
				iibpr_icon( 'radio', 'w-7 h-7' );
				echo '</span><h2 class="text-xl md:text-2xl font-bold text-white mb-2">Encontro ao vivo</h2>';
				if ( $ts ) {
					echo '<p class="text-neutral-300 mb-1">' . esc_html( wp_date( 'd/m/Y \à\s H:i', $ts ) ) . '</p>';
					echo '<p class="text-iibpr-light font-semibold mb-6" data-iibpr-countdown="' . esc_attr( $ts ) . '"></p>';
				}
				if ( $is_url ) {
					echo '<a href="' . esc_url( $conteudo ) . '" target="_blank" rel="noopener" class="inline-flex items-center gap-2 px-6 py-3 rounded-lg bg-iibpr-green text-white font-semibold no-underline">Entrar na sala</a>';
				}
				echo '<p class="text-sm text-neutral-500 mt-5">Depois do encontro, a gravação aparece aqui.</p></div>';
			}
			break;

		case 'quiz':
			$qs = iibpr_parse_quiz( get_post_meta( $aula_id, '_iibpr_aula_quiz', true ) );
			if ( $qs ) {
				echo '<form class="iibpr-quiz rounded-xl bg-neutral-900 ring-1 ring-white/10 p-6 md:p-8 space-y-7" data-min="70" data-total="' . count( $qs ) . '" data-ok="' . esc_attr( wp_json_encode( wp_list_pluck( $qs, 'ok' ) ) ) . '">';
				foreach ( $qs as $i => $q ) {
					echo '<fieldset><legend class="font-semibold text-white mb-3">' . ( $i + 1 ) . '. ' . esc_html( $q['q'] ) . '</legend><div class="space-y-2">';
					foreach ( $q['opts'] as $j => $o ) {
						echo '<label class="flex items-center gap-3 p-3 rounded-lg bg-neutral-800 hover:bg-neutral-700 cursor-pointer text-neutral-100"><input type="radio" name="q' . (int) $i . '" value="' . (int) $j . '" class="accent-green-500"> ' . esc_html( $o ) . '</label>';
					}
					echo '</div></fieldset>';
				}
				echo '<div class="flex flex-wrap items-center gap-4"><button type="submit" class="px-6 py-3 rounded-lg bg-iibpr-green text-white font-semibold">Enviar respostas</button><p class="iibpr-quiz-result text-neutral-300" role="status" aria-live="polite"></p></div></form>';
			} else {
				iibpr_stage_empty( 'Quiz ainda não configurado para esta aula.' );
			}
			break;

		case 'texto':
		case 'download':
			// O texto vem do editor (the_content) e/ou dos materiais, renderizados fora do palco.
			echo '<div class="rounded-xl bg-neutral-900 ring-1 ring-white/10 p-6 md:p-8 flex items-center gap-4"><span class="inline-flex w-12 h-12 rounded-full bg-iibpr-green/15 text-iibpr-green items-center justify-center">';
			iibpr_icon( 'texto' === $tipo ? 'book-open' : 'download', 'w-6 h-6' );
			echo '</span><p class="text-neutral-300">' . esc_html( 'texto' === $tipo ? 'Leia o conteúdo abaixo e marque como concluída.' : 'Baixe os materiais abaixo e marque como concluída.' ) . '</p></div>';
			break;

		case 'video':
		default:
			$is_file = $is_url && preg_match( '#\.(mp4|webm|ogg)(\?.*)?$#i', $conteudo );
			$emb     = $is_url ? iibpr_embed_from_url( $conteudo ) : '';
			if ( ! $emb && $is_url && ! $is_file ) {
				$emb = $conteudo;
			} elseif ( ! $is_url && $conteudo ) {
				$emb = iibpr_bunny_signed_embed_url( $conteudo );
			}
			echo '<div class="aspect-video bg-black rounded-xl overflow-hidden shadow-2xl ring-1 ring-white/10">';
			if ( $is_file ) {
				$vt = preg_match( '#\.webm#i', $conteudo ) ? 'video/webm' : ( preg_match( '#\.ogg#i', $conteudo ) ? 'video/ogg' : 'video/mp4' );
				echo '<video id="iibpr-player-video" controls playsinline preload="metadata" class="w-full h-full" style="background:#000"><source src="' . esc_url( $conteudo ) . '" type="' . esc_attr( $vt ) . '"></video>';
			} elseif ( $emb ) {
				echo '<iframe id="iibpr-player" src="' . esc_url( $emb ) . '" loading="lazy" style="border:0;width:100%;height:100%" allow="accelerometer;gyroscope;autoplay;encrypted-media;picture-in-picture;" allowfullscreen></iframe>';
			} else {
				echo '<div class="flex items-center justify-center h-full text-neutral-400 text-center p-8">Vídeo ainda não configurado para esta aula.</div>';
			}
			echo '</div>';
	}

	// Aulas que não têm player com "ended": botão de concluir.
	if ( in_array( $tipo, array( 'pdf', 'texto', 'slides', 'download', 'aovivo' ), true ) ) {
		$done = is_user_logged_in() ? iibpr_get_lesson_progress( get_current_user_id(), $aula_id ) : array( 'done' => false );
		echo '<div class="mt-4"><button type="button" class="iibpr-mark-done inline-flex items-center gap-2 px-5 py-2.5 rounded-lg ' . ( ! empty( $done['done'] ) ? 'bg-neutral-800 text-iibpr-light' : 'bg-iibpr-green text-white' ) . ' font-medium" data-aula="' . (int) $aula_id . '">';
		echo ! empty( $done['done'] ) ? 'Aula concluída' : 'Marcar como concluída';
		echo '</button></div>';
	}

	return ob_get_clean();
}

function iibpr_stage_empty( $msg ) {
	echo '<div class="flex items-center justify-center rounded-xl bg-neutral-900 ring-1 ring-white/10 text-neutral-400 text-center p-10 min-h-[220px]">' . esc_html( $msg ) . '</div>';
}
