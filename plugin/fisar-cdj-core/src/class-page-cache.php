<?php
/** Invalidate this WordPress installation after complete editorial writes, including private metadata. */
final class Fisar_CDJ_Page_Cache {
	private static bool $pending = false;

	public static function init(): void {
		add_action( 'save_post', array( self::class, 'post_changed' ), 100, 2 );
		add_action( 'before_delete_post', array( self::class, 'post_changed' ), 10, 2 );
		foreach ( array( 'added_post_meta', 'updated_post_meta', 'deleted_post_meta' ) as $hook ) {
			add_action( $hook, array( self::class, 'meta_changed' ), 10, 3 );
		}
		foreach ( array( 'set_object_terms', 'created_term', 'edited_term', 'delete_term', 'switch_theme', 'upgrader_process_complete' ) as $hook ) {
			add_action( $hook, array( self::class, 'schedule' ) );
		}
		add_action( 'updated_option', array( self::class, 'option_changed' ) );
		add_action( 'shutdown', array( self::class, 'flush' ), PHP_INT_MAX );
	}

	public static function post_changed( int $id, WP_Post $post ): void {
		if ( wp_is_post_revision( $id ) || wp_is_post_autosave( $id ) || 'auto-draft' === $post->post_status ) { return; }
		if ( in_array( $post->post_type, array( 'post', 'page', 'fisar_evento', 'fisar_corso', 'attachment', 'nav_menu_item' ), true ) ) { self::schedule(); }
	}

	public static function meta_changed( mixed $meta_id, int $post_id, string $key ): void {
		if ( str_starts_with( $key, '_fisar_' ) || in_array( $key, array( '_thumbnail_id', '_wp_attachment_metadata', '_wp_attachment_image_alt' ), true ) ) { self::schedule(); }
	}

	public static function option_changed( string $name ): void {
		if ( str_starts_with( $name, 'theme_mods_' ) || in_array( $name, array( 'blogname', 'blogdescription', 'date_format', 'time_format', 'timezone_string', 'page_on_front', 'page_for_posts', 'show_on_front', 'blog_public' ), true ) ) { self::schedule(); }
	}

	public static function schedule(): void { self::$pending = true; }

	public static function flush(): void {
		if ( ! self::$pending || ! function_exists( 'wp_cache_clear_cache' ) ) { return; }
		self::$pending = false;
		// One purge at request end includes metadata saved after save_post and all dependent lists.
		wp_cache_clear_cache();
	}
}
