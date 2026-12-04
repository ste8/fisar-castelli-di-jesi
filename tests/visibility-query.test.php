<?php
/** Local regression: optimized visibility matches native meta queries, including suppressed hooks. */
if ( ! defined( 'WP_CLI' ) || ! WP_CLI || 'local' !== wp_get_environment_type() ) {
	throw new RuntimeException( 'Run only in local WordPress with WP-CLI.' );
}
$created = array();
$original_user = get_current_user_id();
$original_screen = $GLOBALS['current_screen'] ?? null;
$original_request = $_POST;
$check = static function ( bool $ok, string $message ): void { if ( ! $ok ) { throw new RuntimeException( $message ); } };
$ids = static fn( WP_Query $query ): array => array_map( 'intval', wp_list_pluck( $query->posts, 'ID' ) );
try {
	$_POST = array(); wp_set_current_user( 0 ); $GLOBALS['current_screen'] = null;
	$listed = $hidden = array();
	foreach ( Fisar_CDJ_Content_Visibility::FIELDS as $type => $key ) {
		foreach ( array( 'missing' => array(), 'empty' => array( '' ), 'false' => array( '0' ), 'hidden' => array( '1' ), 'repeated' => array( '0', '0' ), 'conflicting' => array( '0', '1' ) ) as $state => $values ) {
			$id = wp_insert_post( array( 'post_type' => $type, 'post_status' => 'publish', 'post_title' => 'FisarVisibilityQueryFixture ' . $state ) );
			$created[] = $id;
			foreach ( $values as $value ) { add_post_meta( $id, $key, $value ); }
			for ( $i = 0; $i < 12; $i++ ) { add_post_meta( $id, '_visibility_fixture_extra_' . $i, 'Unrelated metadata' ); }
			add_post_meta( $id, '_visibility_fixture_group', 'included' );
			if ( 'hidden' === $state ) { $hidden[] = $id; } else { $listed[] = $id; }
		}
	}
	// An implicit/mixed query previously checked all three keys; preserve that scope.
	$foreign_flag = wp_insert_post( array( 'post_type' => 'post', 'post_status' => 'publish', 'post_title' => 'FisarVisibilityQueryFixture foreign flag', 'meta_input' => array( '_fisar_event_unlisted' => '1' ) ) );
	$created[] = $foreign_flag;
	$base = array( 'post__in' => $created, 'post_status' => 'publish', 'posts_per_page' => -1, 'orderby' => 'ID', 'order' => 'ASC' );
	foreach ( array( array(), array( 'post_type' => 'post' ), array( 'post_type' => array( 'post', 'fisar_evento', 'fisar_corso' ) ), array( 'post_type' => 'any', 's' => 'FisarVisibilityQueryFixture' ), array( 'post_type' => 'any', 'feed' => 'rss2' ) ) as $extra ) {
		$arguments = $extra + $base;
		$fast = new WP_Query( $arguments );
		$native = new WP_Query( $arguments + array( 'suppress_filters' => true ) );
		$check( $ids( $native ) === $ids( $fast ) && $native->found_posts === $fast->found_posts, 'Optimized and native visibility have identical results, totals and order.' );
		$check( ! array_intersect( $hidden, $ids( $fast ) ), 'Unlisted records remain excluded.' );
		$check( ! str_contains( $fast->request, 'JOIN' ), 'Visibility adds no joins to ordinary collections.' );
	}
	$all = new WP_Query( array( 'post_type' => 'any' ) + $base );
	$check( $listed === $ids( $all ), 'Missing, empty, repeated and conflicting flags preserve their existing collection behavior.' );
	$check( ! in_array( $foreign_flag, $ids( $all ), true ), 'Mixed queries preserve the legacy scope of visibility keys.' );
	$meta = array( 'relation' => 'OR', array( 'key' => '_visibility_fixture_group', 'value' => 'included' ), array( 'key' => '_visibility_fixture_missing', 'compare' => 'NOT EXISTS' ) );
	$seen = array();
	for ( $page = 1; $page <= 3; $page++ ) {
		$arguments = array( 'post_type' => 'any', 'posts_per_page' => 6, 'paged' => $page, 'meta_query' => $meta ) + $base;
		$fast = new WP_Query( $arguments );
		$native = new WP_Query( $arguments + array( 'suppress_filters' => true ) );
		$check( $ids( $native ) === $ids( $fast ) && 15 === $fast->found_posts && 3 === $fast->max_num_pages, 'Existing OR metadata conditions, counts and pagination are preserved.' );
		$seen = array_merge( $seen, $ids( $fast ) );
	}
	$check( $listed === $seen && 15 === count( array_unique( $seen ) ), 'Pagination has no missing or repeated records with dense metadata.' );
	$check( $listed === array_map( 'intval', wp_list_pluck( get_posts( array( 'post_type' => 'any' ) + $base ), 'ID' ) ), 'get_posts default suppression still excludes unlisted records.' );
	$query = new WP_Query( array( 'post_type' => 'any' ) + $base );
	$direct = $query->query( array( 'post_type' => 'post', 'p' => $foreign_flag ) );
	$check( array( $foreign_flag ) === array_map( 'intval', wp_list_pluck( $direct, 'ID' ) ), 'Reusing a query for direct access clears the collection filter.' );
	$check( ! in_array( 'fisar_content_visibility_keys', apply_filters( 'query_vars', array() ), true ), 'The internal SQL selector is not a public URL parameter.' );
	WP_CLI::success( 'Visibility query: native parity, implicit/mixed types, dense/repeated metadata, existing OR conditions, pagination, suppressed hooks and query reuse passed.' );
} finally {
	foreach ( $created as $id ) { wp_delete_post( $id, true ); }
	wp_set_current_user( $original_user ); $GLOBALS['current_screen'] = $original_screen; $_POST = $original_request;
}
