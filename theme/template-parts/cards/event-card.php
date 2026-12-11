<?php
/**
 * Template Part: Event Card
 */
$date_start = get_post_meta( get_the_ID(), '_iibpr_event_date_start', true );
$date_end   = get_post_meta( get_the_ID(), '_iibpr_event_date_end', true );
$location   = get_post_meta( get_the_ID(), '_iibpr_event_location', true );
$modality   = get_post_meta( get_the_ID(), '_iibpr_event_modality', true );
$event_type = get_post_meta( get_the_ID(), '_iibpr_event_type', true );
$cta_url    = get_post_meta( get_the_ID(), '_iibpr_event_cta_url', true );

$date_display = '';
if ( $date_start ) {
    $date_display = iibpr_date_pt( 'd M Y', strtotime( $date_start ) );
    if ( $date_end && $date_end !== $date_start ) {
        $date_display .= ' — ' . iibpr_date_pt( 'd M Y', strtotime( $date_end ) );
    }
}
// Linha de data na capa: curta, para não invadir a pessoa recortada (ex.: "27–28 Set 2026").
$cover_date = $event_type;
if ( $date_start ) {
	$t1 = strtotime( $date_start );
	$t2 = $date_end ? strtotime( $date_end ) : 0;
	if ( $t2 && date( 'Y-m-d', $t2 ) !== date( 'Y-m-d', $t1 ) ) {
		$mesmo_mes = date( 'm/Y', $t1 ) === date( 'm/Y', $t2 );
		$cover_date = $mesmo_mes
			? date( 'j', $t1 ) . '–' . date( 'j', $t2 ) . ' ' . iibpr_date_pt( 'M Y', $t2 )
			: iibpr_date_pt( 'j M', $t1 ) . ' – ' . iibpr_date_pt( 'j M Y', $t2 );
	} else {
		$cover_date = iibpr_date_pt( 'j M Y', $t1 );
	}
}
?>
<article class="event-card bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-lg transition-all duration-300 h-full flex flex-col">

	<!-- Branded cover (logo + título + data), 3:2 uniforme -->
	<a href="<?php the_permalink(); ?>" class="block relative aspect-[3/2] overflow-hidden flex-shrink-0 iibpr-cover-fill no-underline">
		<?php
		get_template_part(
			'template-parts/course-cover',
			null,
			iibpr_capa_args( get_the_ID(), array(
				'type' => trim( $event_type . ( $modality ? ' · ' . $modality : '' ) ),
				'date' => $cover_date,
			) )
		);
		?>
	</a>

	<!-- Content section -->
	<div class="p-5 flex flex-col flex-1">

		<?php if ( $location ) : ?>
		<p class="text-sm text-gray-500 mb-2 flex items-center gap-1">
			<svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
			<?php echo esc_html( $location ); ?><?php if ( $modality ) echo ' · ' . esc_html( $modality ); ?>
		</p>
		<?php endif; ?>

		<?php if ( has_excerpt() ) : ?>
		<p class="iibpr-card-excerpt text-gray-600 text-sm leading-relaxed flex-1"><?php echo esc_html( get_the_excerpt() ); ?></p>
		<?php endif; ?>

		<!-- CTA -->
		<div class="mt-4">
			<a href="<?php echo esc_url( $cta_url ?: get_the_permalink() ); ?>"
			   class="bg-iibpr-green text-white px-5 py-2 rounded-full text-sm font-bold hover:bg-iibpr-green-dark transition-colors no-underline inline-block">
				Saiba Mais
			</a>
		</div>

	</div>

</article>
