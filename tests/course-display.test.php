<?php
/** Local integration: chronological groups must be ordered before the home limit. */
if ( ! defined( 'WP_CLI' ) || ! WP_CLI || 'local' !== wp_get_environment_type() ) {
	throw new RuntimeException( 'Run only in local WordPress with WP-CLI.' );
}
$created = array();
$original_post = $GLOBALS['post'] ?? null;
$keep = in_array( 'fixtures', $args ?? array(), true );
$check = static function ( bool $condition, string $message ): void {
	if ( ! $condition ) { throw new RuntimeException( $message ); }
};
$date = static fn( string $change ): string => current_datetime()->modify( $change )->format( 'Y-m-d' );
$make = static function ( string $title, string $start, array $extra = array() ) use ( &$created, $date ): int {
	$id = wp_insert_post( array( 'post_type' => 'fisar_corso', 'post_status' => 'publish', 'post_title' => $title,
		'meta_input' => array_merge( array( '_fisar_course_start_date' => $start, '_fisar_course_end_date' => $date( '+1 year' ), '_fisar_course_level' => '2', '_fisar_course_city' => 'Falconara Marittima', '_fisar_course_province' => 'AN', '_fisar_course_title_mode' => 'automatic' ), $extra ),
	), true );
	if ( is_wp_error( $id ) ) { throw new RuntimeException( $id->get_error_message() ); }
	$created[] = $id;
	return $id;
};
$isolate = static function ( WP_Query $query ) use ( &$created ): void {
	if ( 'fisar_corso' === $query->get( 'post_type' ) ) { $query->set( 'post__in', $created ); }
};
$render = static function ( int $id, array $context = array() ): string {
	$GLOBALS['post'] = get_post( $id ); setup_postdata( $GLOBALS['post'] );
	ob_start(); get_template_part( 'template-parts/course-card', null, $context ); return ob_get_clean();
};
try {
	$ongoing = $make( 'Fixture corso già iniziato', $date( '-2 months' ) );
	$later = $make( 'Fixture corso futuro lontano', $date( '+2 months' ) );
	$soon = $make( 'Fixture corso futuro vicino', $date( '+1 month' ) );
	$tie = $make( 'Fixture corso stessa data', $date( '+1 month' ) );
	$today = $make( 'Fixture corso inizio oggi', fisar_cdj_today() );
	$hidden = $make( 'Fixture corso non elencato', $date( '+1 day' ), array( '_fisar_course_unlisted' => '1' ) );
	$cancelled = $make( 'Fixture corso annullato', $date( '+2 days' ), array( '_fisar_course_cancelled' => '1' ) );
	$archived = $make( 'Fixture corso archiviato', $date( '+3 days' ), array( '_fisar_course_archived' => '1' ) );
	add_action( 'pre_get_posts', $isolate );
	$check( array( $soon, $tie, $later, $ongoing, $today ) === wp_list_pluck( fisar_cdj_get_active_courses()->posts, 'ID' ), 'Future courses precede started courses, with ascending dates and stable same-date order; excluded courses stay excluded.' );
	$check( array( $soon ) === wp_list_pluck( fisar_cdj_get_active_courses( 1 )->posts, 'ID' ), 'Home LIMIT is applied after prioritising future courses.' );
	foreach ( array( array(), array( 'context' => 'home' ) ) as $context ) {
		foreach ( array( $soon => 'In programma', $ongoing => 'Già iniziato', $today => 'Già iniziato', $archived => 'In archivio' ) as $id => $label ) {
			$html = $render( $id, $context );
			$doc = new DOMDocument(); @$doc->loadHTML( '<?xml encoding="utf-8" ?>' . $html ); $xpath = new DOMXPath( $doc );
			$tag = $xpath->query( '//span[contains(@class,"status")]' );
			$check( 1 === $tag->length && $label === trim( $tag->item( 0 )->textContent ), 'Archive and home label the date boundary correctly, without duplicate statuses.' );
			$check( 1 === $xpath->query( '//div[contains(@class,"course-card__heading")]/h3/a' )->length, 'Both contexts preserve the linked title heading.' );
			if ( empty( $context ) ) { $check( 1 === $xpath->query( '//div[contains(@class,"course-card__heading")]/span[contains(@class,"status")]' )->length, 'Archive status shares the title row.' ); }
		}
	}
	$check( $date( '-2 months' ) === get_post_meta( $ongoing, '_fisar_course_start_date', true ) && '1' === get_post_meta( $hidden, '_fisar_course_unlisted', true ), 'Display and ordering do not rewrite dates or visibility.' );
	WP_CLI::success( 'Course display: future-first ordering, home limit, same-date ties, start-day labels, archive and visibility passed.' );
	if ( $keep ) { WP_CLI::log( 'Local fixtures: ' . implode( ' ', $created ) ); }
} finally {
	remove_action( 'pre_get_posts', $isolate );
	if ( ! $keep ) { foreach ( $created as $id ) { wp_delete_post( $id, true ); } }
	$GLOBALS['post'] = $original_post; wp_reset_postdata();
}
