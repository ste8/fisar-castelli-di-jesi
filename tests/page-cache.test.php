<?php
/** Local integration: actual cache files must disappear after metadata-only and editorial writes. */
if ( ! defined( 'WP_CLI' ) || ! WP_CLI || 'local' !== wp_get_environment_type() ) { throw new RuntimeException( 'Local WP-CLI only.' ); }
if ( ! function_exists( 'wp_cache_clear_cache' ) ) { throw new RuntimeException( 'Activate WP Super Cache locally first.' ); }
$ids = array();
$check = static function ( bool $ok, string $message ): void { if ( ! $ok ) { throw new RuntimeException( $message ); } };
$dir = WP_CONTENT_DIR . '/cache/supercache/fisar-local-cache-fixture/';
wp_mkdir_p( $dir );
$file = $dir . 'index.html';
$warm = static function () use ( $file, $dir ): void { wp_mkdir_p( $dir ); file_put_contents( $file, 'Old public page' ); };
try {
	foreach ( array( 'post', 'page', 'fisar_evento', 'fisar_corso' ) as $type ) {
		$id = wp_insert_post( array( 'post_title' => 'Cache fixture', 'post_type' => $type, 'post_status' => 'draft' ) ); $ids[] = $id;
		Fisar_CDJ_Page_Cache::flush();
		$warm();
		update_post_meta( $id, '_edit_lock', time() );
		Fisar_CDJ_Page_Cache::flush();
		$check( file_exists( $file ), 'Editor heartbeat does not continually flush public pages.' );
		foreach ( array( '_fisar_event_member_price', '_fisar_event_schedule_note', '_fisar_unlisted', '_fisar_course_calendar', '_thumbnail_id' ) as $key ) {
			$warm(); update_post_meta( $id, $key, 'New value' );
			$check( file_exists( $file ), 'Purge waits until all metadata writes finish.' );
			Fisar_CDJ_Page_Cache::flush();
			$check( ! file_exists( $file ), 'Metadata-only edits purge all dependent pages: ' . $key );
		}
		$warm(); wp_update_post( array( 'ID' => $id, 'post_title' => 'Updated cache fixture' ) );
		Fisar_CDJ_Page_Cache::flush();
		$check( ! file_exists( $file ), 'Title/content save invalidates page caches for ' . $type );
		$warm(); delete_post_meta( $id, '_thumbnail_id' ); Fisar_CDJ_Page_Cache::flush();
		$check( ! file_exists( $file ), 'Removing metadata also invalidates cached covers.' );
	}
	WP_CLI::success( 'Page cache: editorial and metadata-only writes invalidate dependent pages at request end; heartbeat ignored.' );
} finally {
	foreach ( $ids as $id ) { wp_delete_post( $id, true ); }
	wp_delete_file( $file ); @rmdir( $dir ); Fisar_CDJ_Page_Cache::flush();
}
