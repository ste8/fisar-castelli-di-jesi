<?php
/**
 * Plugin Name: FISAR Castelli di Jesi — Core
 * Description: Contenuti, campi, relazioni e logiche di dominio del sito FISAR Castelli di Jesi.
 * Version: 1.3.91
 * Requires at least: 6.7
 * Requires PHP: 8.1
 * Author: FISAR Castelli di Jesi
 * Text Domain: fisar-cdj-core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'FISAR_CDJ_CORE_VERSION', '1.3.91' );
define( 'FISAR_CDJ_CORE_FILE', __FILE__ );
define( 'FISAR_CDJ_CORE_DIR', plugin_dir_path( __FILE__ ) );
define( 'FISAR_CDJ_CORE_URL', plugin_dir_url( __FILE__ ) );

require_once FISAR_CDJ_CORE_DIR . 'src/class-post-types.php';
require_once FISAR_CDJ_CORE_DIR . 'src/class-content-visibility.php';
require_once FISAR_CDJ_CORE_DIR . 'src/class-editor-metadata.php';
require_once FISAR_CDJ_CORE_DIR . 'src/class-calendar-importer.php';
require_once FISAR_CDJ_CORE_DIR . 'src/class-meta-boxes.php';
require_once FISAR_CDJ_CORE_DIR . 'src/class-demo-content.php';
require_once FISAR_CDJ_CORE_DIR . 'src/functions.php';
require_once FISAR_CDJ_CORE_DIR . 'src/class-course-titles.php';
require_once FISAR_CDJ_CORE_DIR . 'src/class-content-slugs.php';
require_once FISAR_CDJ_CORE_DIR . 'src/class-event-whatsapp-message.php';
require_once FISAR_CDJ_CORE_DIR . 'src/class-event-reports.php';
require_once FISAR_CDJ_CORE_DIR . 'src/class-archive-filters.php';
require_once FISAR_CDJ_CORE_DIR . 'src/class-course-filters.php';
require_once FISAR_CDJ_CORE_DIR . 'src/class-global-search.php';
require_once FISAR_CDJ_CORE_DIR . 'src/class-event-calendar.php';
require_once FISAR_CDJ_CORE_DIR . 'src/class-event-calendar-editor.php';
require_once FISAR_CDJ_CORE_DIR . 'src/class-event-cancellation.php';
require_once FISAR_CDJ_CORE_DIR . 'src/class-event-cancellation-editor.php';
require_once FISAR_CDJ_CORE_DIR . 'src/class-buffer-client.php';
require_once FISAR_CDJ_CORE_DIR . 'src/class-social-settings.php';
require_once FISAR_CDJ_CORE_DIR . 'src/class-media-variants.php';
require_once FISAR_CDJ_CORE_DIR . 'src/class-media-optimization.php';
require_once FISAR_CDJ_CORE_DIR . 'src/class-page-cache.php';
require_once FISAR_CDJ_CORE_DIR . 'src/class-social-publishing.php';
require_once FISAR_CDJ_CORE_DIR . 'src/class-social-editor.php';

function fisar_cdj_core_boot(): void {
	Fisar_CDJ_Post_Types::init();
	Fisar_CDJ_Content_Visibility::init();
	Fisar_CDJ_Editor_Metadata::init();
	Fisar_CDJ_Meta_Boxes::init();
	Fisar_CDJ_Course_Titles::init();
	Fisar_CDJ_Content_Slugs::init();
	Fisar_CDJ_Event_WhatsApp_Message::init();
	Fisar_CDJ_Event_Reports::init();
	Fisar_CDJ_Archive_Filters::init();
	Fisar_CDJ_Course_Filters::init();
	Fisar_CDJ_Global_Search::init();
	Fisar_CDJ_Event_Calendar::init();
	Fisar_CDJ_Event_Cancellation::init();
	Fisar_CDJ_Event_Cancellation_Editor::init();
	Fisar_CDJ_Social_Editor::init();
	Fisar_CDJ_Media_Variants::init();
	Fisar_CDJ_Media_Optimization::init();
	Fisar_CDJ_Page_Cache::init();
	Fisar_CDJ_Demo_Content::init();
}
add_action( 'plugins_loaded', 'fisar_cdj_core_boot' );

/** Default only new News galleries; never rewrite stored blocks or single images. */
function fisar_cdj_core_news_editor_assets(): void {
	$screen = get_current_screen();
	if ( ! $screen || 'post' !== $screen->base || 'post' !== $screen->post_type ) {
		return;
	}

	wp_enqueue_script(
		'fisar-cdj-news-gallery',
		FISAR_CDJ_CORE_URL . 'assets/js/news-gallery.js',
		array( 'wp-blocks', 'wp-block-library', 'wp-dom-ready', 'wp-i18n' ),
		FISAR_CDJ_CORE_VERSION,
		true
	);
}
add_action( 'enqueue_block_editor_assets', 'fisar_cdj_core_news_editor_assets' );

function fisar_cdj_core_activate(): void {
	Fisar_CDJ_Post_Types::register();
	flush_rewrite_rules();
}
register_activation_hook( __FILE__, 'fisar_cdj_core_activate' );

function fisar_cdj_core_deactivate(): void {
	flush_rewrite_rules();
}
register_deactivation_hook( __FILE__, 'fisar_cdj_core_deactivate' );
