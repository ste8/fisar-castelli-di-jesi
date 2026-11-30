<?php
/** Local integration: ASCII slugs, native uniqueness, REST saves and stable legacy URLs. */
if ( ! defined( 'WP_CLI' ) || ! WP_CLI || 'local' !== wp_get_environment_type() ) {
	throw new RuntimeException( 'Run only in local WordPress with WP-CLI.' );
}
$created = array();
$original_user = get_current_user_id();
$check = static function ( bool $condition, string $message ): void {
	if ( ! $condition ) { throw new RuntimeException( $message ); }
};
$make = static function ( string $type, array $values = array() ) use ( &$created ): int {
	$id = wp_insert_post( array_merge( array( 'post_type' => $type, 'post_status' => 'publish', 'post_title' => '🎄 SlugFixture Caffè, città e più!', 'post_content' => '<p>Testo con accenti ed emoji 🍷.</p>' ), $values ), true );
	if ( is_wp_error( $id ) ) { throw new RuntimeException( $id->get_error_message() ); }
	$created[] = $id;
	return $id;
};
try {
	wp_set_current_user( get_users( array( 'role' => 'administrator', 'number' => 1 ) )[0]->ID );
	foreach ( array( 'post', 'page', 'fisar_evento', 'fisar_corso' ) as $type ) {
		$id = $make( $type );
		$check( 'slugfixture-caffe-citta-e-piu' === get_post_field( 'post_name', $id ), 'Automatic ASCII slug: ' . $type );
		$check( '🎄 SlugFixture Caffè, città e più!' === get_the_title( $id ), 'The title stays intact.' );
		$duplicate = $make( $type );
		$check( 'slugfixture-caffe-citta-e-piu-2' === get_post_field( 'post_name', $duplicate ), 'Native collision handling after normalization: ' . $type );
		$draft = $make( $type, array( 'post_status' => 'draft' ) );
		$check( 'slugfixture-caffe-citta-e-piu' === get_post_field( 'post_name', $draft ), 'Drafts show the ASCII slug after saving.' );
		wp_update_post( array( 'ID' => $draft, 'post_status' => 'publish' ) );
		$check( 'slugfixture-caffe-citta-e-piu-3' === get_post_field( 'post_name', $draft ), 'Publishing a draft still checks uniqueness.' );
		wp_update_post( array( 'ID' => $id, 'post_title' => 'Un altro titolo 🍷', 'post_content' => '<p>Contenuto aggiornato.</p>' ) );
		$check( 'slugfixture-caffe-citta-e-piu' === get_post_field( 'post_name', $id ), 'Ordinary edits keep the URL stable.' );
		wp_update_post( array( 'ID' => $id, 'post_name' => '%f0%9f%8d%b7-D%C3%A9gustation__2026' ) );
		$check( 'degustation-2026' === get_post_field( 'post_name', $id ), 'Encoded custom slugs use ASCII and single hyphens.' );
	}
	$empty = $make( 'fisar_evento', array( 'post_title' => '🎄🍷' ) );
	$check( 'evento' === get_post_field( 'post_name', $empty ), 'Emoji-only titles get a non-empty fallback.' );
	$other_empty = $make( 'fisar_evento', array( 'post_title' => '🥂' ) );
	$check( 'evento-2' === get_post_field( 'post_name', $other_empty ), 'Fallbacks also remain unique.' );
	$long = $make( 'post', array( 'post_name' => str_repeat( 'lunga-', 60 ) . 'fine' ) );
	$check( strlen( get_post_field( 'post_name', $long ) ) <= 200, 'Slug respects the native column length.' );

	// Simulate an existing Unicode URL without changing any real content.
	remove_filter( 'wp_insert_post_data', array( Fisar_CDJ_Content_Slugs::class, 'prepare_slug' ), 20 );
	$legacy = $make( 'fisar_evento', array( 'post_name' => '🎄-slugfixture-storico' ) );
	add_filter( 'wp_insert_post_data', array( Fisar_CDJ_Content_Slugs::class, 'prepare_slug' ), 20, 2 );
	$old_slug = get_post_field( 'post_name', $legacy );
	$old_url = get_permalink( $legacy );
	wp_update_post( array( 'ID' => $legacy, 'post_content' => '<p>Modifica ordinaria.</p>' ) );
	$check( get_permalink( $legacy ) === $old_url, 'Legacy Unicode URL survives unrelated saves.' );
	$check( sanitize_title_for_query( '🎄-slugfixture-storico' ) === $old_slug, 'Query sanitization still resolves Unicode URLs.' );
	wp_update_post( array( 'ID' => $legacy, 'post_name' => 'slugfixture-storico' ) );
	$check( in_array( $old_slug, get_post_meta( $legacy, '_wp_old_slug' ), true ), 'Native redirect history retains the old slug.' );

	$request = new WP_REST_Request( 'POST', '/wp/v2/fisar_evento' );
	$request->set_body_params( array( 'title' => '🥂 SlugFixture perché è già Natale', 'status' => 'draft' ) );
	$response = rest_do_request( $request );
	$check( 201 === $response->get_status(), 'REST creation succeeds.' );
	$created[] = $response->get_data()['id'];
	$check( 'slugfixture-perche-e-gia-natale' === $response->get_data()['slug'], 'Native editor REST response contains the ASCII slug.' );
	WP_CLI::success( 'ASCII slugs: automatic/custom, accents/emoji, drafts, uniqueness, REST and legacy history verified.' );
} finally {
	add_filter( 'wp_insert_post_data', array( Fisar_CDJ_Content_Slugs::class, 'prepare_slug' ), 20, 2 );
	foreach ( array_reverse( $created ) as $id ) { wp_delete_post( $id, true ); }
	wp_set_current_user( $original_user );
}
