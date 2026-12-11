<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'FISAR_CDJ_THEME_VERSION', '1.6.187' );

require_once __DIR__ . '/inc/social-metadata.php';
require_once __DIR__ . '/inc/training-journey.php';
require_once __DIR__ . '/inc/search-preview.php';
require_once __DIR__ . '/inc/gallery-lightbox.php';

function fisar_cdj_theme_event_pagination_query_vars( array $vars ): array {
	$vars[] = 'eventi_futuri';
	$vars[] = 'eventi_conclusi';
	$vars[] = 'corsi_conclusi';
	return $vars;
}
add_filter( 'query_vars', 'fisar_cdj_theme_event_pagination_query_vars' );

/** Keep full rows in the Blog's two- and three-column archive layouts. */
function fisar_cdj_theme_blog_page_size( WP_Query $query ): void {
	if ( is_admin() || ! $query->is_main_query() || ! $query->is_home() || $query->is_feed() ) {
		return;
	}

	$filters = Fisar_CDJ_Archive_Filters::from_query( $query, 'blog' );
	$query->set( 'posts_per_page', $filters['per_page'] );
}
add_action( 'pre_get_posts', 'fisar_cdj_theme_blog_page_size' );

function fisar_cdj_theme_search_title( array $parts ): array {
	if ( is_search() && '' === trim( get_search_query( false ) ) ) {
		$parts['title'] = 'Cerca nel sito';
	}
	return $parts;
}
add_filter( 'document_title_parts', 'fisar_cdj_theme_search_title' );

function fisar_cdj_theme_setup(): void {
	load_theme_textdomain( 'fisar-cdj', get_template_directory() . '/languages' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'editor-styles' );
	add_editor_style( 'assets/css/main.css' );
	add_theme_support(
		'html5',
		array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' )
	);
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 96,
			'width'       => 240,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	register_nav_menus(
		array(
			'primary' => 'Navigazione principale',
			'footer'  => 'Navigazione nel footer',
			'social'  => 'Canali social',
		)
	);
}
add_action( 'after_setup_theme', 'fisar_cdj_theme_setup' );

/** Page heroes already render native excerpts; expose that field to editors. */
function fisar_cdj_theme_page_excerpts(): void {
	add_post_type_support( 'page', 'excerpt' );
}
add_action( 'init', 'fisar_cdj_theme_page_excerpts' );

function fisar_cdj_theme_gallery_style(): void {
	register_block_style( 'core/gallery', array( 'name' => 'fisar-photo-grid', 'label' => 'Griglia uniforme' ) );
}
add_action( 'init', 'fisar_cdj_theme_gallery_style' );

/** Keep the image box proportional inside a clipped square, including for the native lightbox. */
function fisar_cdj_theme_gallery_image_orientation( string $html, array $block ): string {
	if ( is_admin() || ! is_singular( 'post' ) || empty( $block['attrs']['id'] ) ) {
		return $html;
	}
	$metadata = wp_get_attachment_metadata( (int) $block['attrs']['id'] );
	if ( empty( $metadata['width'] ) || empty( $metadata['height'] ) ) {
		return $html;
	}
	$processor = new WP_HTML_Tag_Processor( $html );
	if ( $processor->next_tag( 'IMG' ) ) {
		$processor->add_class( $metadata['height'] > $metadata['width'] ? 'fisar-photo-portrait' : 'fisar-photo-landscape' );
	}
	return $processor->get_updated_html();
}
add_filter( 'render_block_core/image', 'fisar_cdj_theme_gallery_image_orientation', 20, 2 );

/** Derivatives affect rendered HTML only; native gallery blocks and lightbox sources stay intact. */
function fisar_cdj_theme_optimized_image_attributes( int $id, string $sizes ): array {
	if ( ! class_exists( 'Fisar_CDJ_Media_Variants' ) || ! Fisar_CDJ_Media_Variants::supported( $id ) ) { return array(); }
	$variants = Fisar_CDJ_Media_Variants::web( $id, false );
	if ( is_wp_error( $variants ) || ! $variants ) { return array(); }
	$default = $variants[ min( 2, count( $variants ) - 1 ) ];
	return array(
		'src' => $default['url'], 'width' => $default['width'], 'height' => $default['height'], 'sizes' => $sizes,
		'srcset' => implode( ', ', array_map( static fn( $image ) => $image['url'] . ' ' . $image['width'] . 'w', $variants ) ),
	);
}

/** Use the same responsive copies for covers, cards and other native attachment images. */
function fisar_cdj_theme_optimize_attachment( array $attributes, WP_Post $attachment ): array {
	if ( is_admin() || ( defined( 'REST_REQUEST' ) && REST_REQUEST ) || is_feed() ) { return $attributes; }
	$sizes = $attributes['sizes'] ?? '(max-width: 46rem) calc(100vw - 2rem), 46rem';
	return array_merge( $attributes, fisar_cdj_theme_optimized_image_attributes( $attachment->ID, $sizes ) );
}
add_filter( 'wp_get_attachment_image_attributes', 'fisar_cdj_theme_optimize_attachment', 20, 2 );

/** Stored blocks and links to original photographs remain untouched, including the lightbox. */
function fisar_cdj_theme_optimize_content_image( string $html, array $block ): string {
	$id = (int) ( $block['attrs']['id'] ?? 0 );
	if ( is_admin() || ( defined( 'REST_REQUEST' ) && REST_REQUEST ) || is_feed() || ! $id ) { return $html; }
	$processor = new WP_HTML_Tag_Processor( $html );
	if ( ! $processor->next_tag( 'IMG' ) ) { return $html; }
	$sizes = $processor->get_attribute( 'sizes' ) ?: '(max-width: 46rem) calc(100vw - 2rem), 46rem';
	foreach ( fisar_cdj_theme_optimized_image_attributes( $id, $sizes ) as $name => $value ) { $processor->set_attribute( $name, $value ); }
	return $processor->get_updated_html();
}
add_filter( 'render_block_core/image', 'fisar_cdj_theme_optimize_content_image', 25, 2 );

function fisar_cdj_theme_optimize_gallery( string $html, array $block ): string {
	if ( is_admin() || ! is_singular( 'post' ) ) { return $html; }
	$processor = new WP_HTML_Tag_Processor( $html );
	while ( $processor->next_tag( 'IMG' ) ) {
		if ( ! preg_match( '/\bwp-image-(\d+)\b/', $processor->get_attribute( 'class' ) ?? '', $match ) ) { continue; }
		$portrait = str_contains( $processor->get_attribute( 'class' ), 'fisar-photo-portrait' );
		$sizes = $portrait ? '(min-width: 48rem) 246px, (min-width: 38rem) 33vw, 50vw' : '(min-width: 48rem) 328px, (min-width: 38rem) 44vw, 67vw';
		foreach ( fisar_cdj_theme_optimized_image_attributes( (int) $match[1], $sizes ) as $name => $value ) { $processor->set_attribute( $name, $value ); }
		$processor->set_attribute( 'loading', 'lazy' );
		$processor->set_attribute( 'decoding', 'async' );
		$processor->remove_attribute( 'fetchpriority' );
	}
	return $processor->get_updated_html();
}
add_filter( 'render_block_core/gallery', 'fisar_cdj_theme_optimize_gallery', 30, 2 );

/** Match the editing canvas to each content template, not the admin interface. */
function fisar_cdj_theme_content_editor_styles(): void {
	$screen = get_current_screen();
	if ( ! $screen || 'post' !== $screen->base || ! class_exists( 'Fisar_CDJ_Post_Types' ) ) {
		return;
	}

	if ( in_array( $screen->post_type, array( Fisar_CDJ_Post_Types::EVENT, Fisar_CDJ_Post_Types::COURSE, 'post' ), true ) ) {
		add_editor_style( 'assets/css/editor-content.css' );
	}
}
add_action( 'enqueue_block_editor_assets', 'fisar_cdj_theme_content_editor_styles' );

function fisar_cdj_theme_assets(): void {
	wp_enqueue_style( 'fisar-cdj-style', get_stylesheet_uri(), array(), FISAR_CDJ_THEME_VERSION );
	wp_enqueue_style( 'fisar-cdj-main', get_template_directory_uri() . '/assets/css/main.css', array( 'fisar-cdj-style' ), FISAR_CDJ_THEME_VERSION );
	wp_enqueue_script( 'fisar-cdj-navigation', get_template_directory_uri() . '/assets/js/navigation.js', array(), FISAR_CDJ_THEME_VERSION, true );
	if ( is_search() ) {
		wp_enqueue_style( 'fisar-cdj-search', get_template_directory_uri() . '/assets/css/search.css', array( 'fisar-cdj-main' ), FISAR_CDJ_THEME_VERSION );
	}
	if ( is_search() || is_home() || is_post_type_archive( array( Fisar_CDJ_Post_Types::EVENT, Fisar_CDJ_Post_Types::COURSE ) ) ) {
		wp_enqueue_script( 'fisar-cdj-archive-filters', get_template_directory_uri() . '/assets/js/archive-filters.js', array(), FISAR_CDJ_THEME_VERSION, true );
	}
	if ( is_page( 'diventare-sommelier' ) ) {
		wp_enqueue_style( 'fisar-cdj-training-journey', get_template_directory_uri() . '/assets/css/training-journey.css', array( 'fisar-cdj-main' ), FISAR_CDJ_THEME_VERSION );
		wp_enqueue_script( 'fisar-cdj-training-journey', get_template_directory_uri() . '/assets/js/training-journey.js', array(), FISAR_CDJ_THEME_VERSION, true );
	}
	if ( is_front_page() ) {
		wp_enqueue_style( 'fisar-cdj-follow-motion', get_template_directory_uri() . '/assets/css/follow-motion.css', array( 'fisar-cdj-main' ), FISAR_CDJ_THEME_VERSION );
		wp_enqueue_script( 'fisar-cdj-follow-motion', get_template_directory_uri() . '/assets/js/follow-motion.js', array(), FISAR_CDJ_THEME_VERSION, true );
		wp_enqueue_style( 'fisar-cdj-hero', get_template_directory_uri() . '/assets/css/hero-collage.css', array( 'fisar-cdj-main' ), FISAR_CDJ_THEME_VERSION );
		wp_enqueue_script( 'fisar-cdj-hero-wine', get_template_directory_uri() . '/assets/js/hero-wine.js', array(), FISAR_CDJ_THEME_VERSION, true );
		wp_enqueue_script( 'fisar-cdj-hero', get_template_directory_uri() . '/assets/js/hero-collage.js', array( 'fisar-cdj-hero-wine' ), FISAR_CDJ_THEME_VERSION, true );
	}
	if ( is_front_page() || is_post_type_archive( Fisar_CDJ_Post_Types::EVENT ) || is_post_type_archive( Fisar_CDJ_Post_Types::COURSE ) ) {
		wp_enqueue_script( 'fisar-cdj-event-dates', get_template_directory_uri() . '/assets/js/event-dates.js', array(), FISAR_CDJ_THEME_VERSION, true );
	}
}
add_action( 'wp_enqueue_scripts', 'fisar_cdj_theme_assets' );

/**
 * Precarica soltanto i font indispensabili above-the-fold.
 *
 * I file contengono soltanto il subset latino previsto dalla specifica,
 * evitando richieste a servizi esterni durante la navigazione.
 */
function fisar_cdj_theme_preload_fonts(): void {
	$font_base_url = get_template_directory_uri() . '/assets/fonts/';
	$fonts         = array(
		$font_base_url . 'poppins/poppins-latin-400.woff2',
	);

	foreach ( $fonts as $font_url ) {
		printf(
			'<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n",
			esc_url( $font_url )
		);
	}
}
add_action( 'wp_head', 'fisar_cdj_theme_preload_fonts', 1 );

function fisar_cdj_theme_admin_notice(): void {
	if ( current_user_can( 'activate_plugins' ) && ! class_exists( 'Fisar_CDJ_Post_Types' ) ) {
		echo '<div class="notice notice-warning"><p>Il tema FISAR Castelli di Jesi richiede il plugin <strong>FISAR Castelli di Jesi — Core</strong> per Eventi, Corsi e relative funzioni.</p></div>';
	}
}
add_action( 'admin_notices', 'fisar_cdj_theme_admin_notice' );

function fisar_cdj_theme_excerpt_length(): int {
	return 24;
}
add_filter( 'excerpt_length', 'fisar_cdj_theme_excerpt_length' );

function fisar_cdj_theme_excerpt_more(): string {
	return '…';
}
add_filter( 'excerpt_more', 'fisar_cdj_theme_excerpt_more' );

/**
 * Restituisce una piccola icona SVG appartenente al linguaggio visivo del tema.
 *
 * Le icone sono decorative: il nome accessibile rimane sempre nel testo
 * adiacente, così da non affidare mai il significato alla sola immagine.
 */
function fisar_cdj_theme_icon( string $name, string $class = '' ): string {
	$icons = array(
		'search'    => '<circle cx="10.5" cy="10.5" r="6.5"/><path d="m15.5 15.5 5 5"/>',
		'tag'       => '<path d="M3 3h8l10 10-8 8L3 11V3Z"/><circle cx="7.5" cy="7.5" r="1.25"/>',
		'whatsapp' => '<path d="M20.5 11.8a8.3 8.3 0 0 1-12.3 7.3L3.5 20.5l1.4-4.6A8.3 8.3 0 1 1 20.5 11.8Z"/><path d="M8.2 7.8c.2-.5.4-.5.8-.5h.5l1 2.3-.8 1c.8 1.7 2 2.8 3.7 3.6l1-.9 2.3 1.1v.5c0 .5-.1.8-.5 1.1-.6.5-1.5.7-2.3.5-3.7-1-6.5-3.8-7.4-7.4-.2-.5.2-1 .7-1.3Z"/>',
		'instagram' => '<rect x="3.5" y="3.5" width="17" height="17" rx="4"/><circle cx="12" cy="12" r="4"/><circle cx="17.4" cy="6.7" r=".8" class="icon__fill"/>',
		'facebook'  => '<path d="M13.7 20.5v-7.7h2.7l.4-3h-3.1V8c0-.9.3-1.5 1.6-1.5H17V3.8c-.8-.1-1.6-.2-2.4-.2-2.4 0-4.1 1.5-4.1 4.2v2H7.8v3h2.7v7.7"/>',
		'mail'      => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="m4 7 8 6 8-6"/>',
		'person'    => '<circle cx="12" cy="7" r="3.5"/><path d="M5 21v-3a7 7 0 0 1 14 0v3"/>',
		'building'  => '<path d="m3 9 9-6 9 6H3ZM3 21h18M5 18h14M6 9v9M12 9v9M18 9v9"/>',
		'calendar'  => '<rect x="4" y="5.5" width="16" height="15" rx="2"/><path d="M8 3.5v4M16 3.5v4M4 10h16"/><path d="M8 13h.01M12 13h.01M16 13h.01M8 17h.01M12 17h.01M16 17h.01" class="icon__dots"/>',
		'course'    => '<path d="m2.5 9 9.5-5 9.5 5-9.5 5-9.5-5Z"/><path d="M6.5 11.2v5.1c2.9 2.2 8.1 2.2 11 0v-5.1M21.5 9v6"/>',
		'members'   => '<circle cx="9" cy="8" r="3.2"/><path d="M3.5 20v-2.2c0-3 2.4-5.4 5.4-5.4s5.4 2.4 5.4 5.4V20"/><circle cx="17" cy="9" r="2.4"/><path d="M15.7 13.2c.5-.2 1-.3 1.5-.3 2.4 0 4.3 2 4.3 4.4V20h-4.8"/>',
		'heart'     => '<path d="M20.8 5.8a5.2 5.2 0 0 0-7.4 0L12 7.2l-1.4-1.4a5.2 5.2 0 0 0-7.4 7.4L12 22l8.8-8.8a5.2 5.2 0 0 0 0-7.4Z"/>',
		'leaf'      => '<path d="M12 21V9M12 16c-4.7.1-7.3-2.2-7.8-6.8 4.7-.2 7.3 2.1 7.8 6.8ZM12 12.8c.5-4.6 3.1-6.9 7.8-6.8-.5 4.6-3.1 6.9-7.8 6.8Z"/><path d="M12 18c-3.4 0-5.5 1.2-6.5 3M12 15.5c3.4 0 5.5 1.2 6.5 3"/>',
		'book'      => '<path d="M3.5 5.5c3.2-1.2 6-.5 8.5 1.6v13c-2.5-2.1-5.3-2.8-8.5-1.6v-13ZM20.5 5.5c-3.2-1.2-6-.5-8.5 1.6v13c2.5-2.1 5.3-2.8 8.5-1.6v-13Z"/>',
		'shield'    => '<path d="M12 2.8 20 6v5.8c0 4.8-3.3 8.1-8 9.4-4.7-1.3-8-4.6-8-9.4V6l8-3.2Z"/><path d="m8.5 12 2.2 2.2 4.8-5"/>',
		'compass'   => '<circle cx="12" cy="12" r="9"/><path d="m16 8-2.5 5.5L8 16l2.5-5.5L16 8Z"/>',
		'chat'      => '<path d="M21 11.5a8.5 8.5 0 0 1-8.5 8.5H4l1.8-4A8.5 8.5 0 1 1 21 11.5Z"/><path d="M8 9h8M8 13h5"/>',
		'idea'      => '<path d="M8.5 16c0-2.5-3-3.3-3-6.5a6.5 6.5 0 1 1 13 0c0 3.2-3 4-3 6.5h-7ZM9 19h6M10 22h4M12 16v-5M9.5 8.5 12 11l2.5-2.5"/>',
		'info'      => '<circle cx="12" cy="12" r="9"/><path d="M12 11v6M12 7h.01"/>',
	);

	if ( ! isset( $icons[ $name ] ) ) {
		return '';
	}

	return sprintf(
		'<svg class="site-icon %1$s" viewBox="0 0 24 24" aria-hidden="true" focusable="false">%2$s</svg>',
		esc_attr( $class ),
		$icons[ $name ]
	);
}

/**
 * Separa la nota editoriale sull'ambito locale per mostrarla nel riquadro informativo.
 * Il payoff e il documento restano nel corpo, senza modificare i dati salvati.
 */
function fisar_cdj_theme_values_content_parts( string $content ): array {
	$parts  = array( 'note' => '', 'body' => $content );
	$blocks = parse_blocks( $content );
	$first  = $blocks[0] ?? array();
	$classes = preg_split( '/\s+/', trim( $first['attrs']['className'] ?? '' ) );
	if ( 'core/paragraph' !== ( $first['blockName'] ?? '' ) || ! in_array( 'values-scope-note', $classes, true ) ) {
		return $parts;
	}

	$parts['note'] = render_block( array_shift( $blocks ) );
	$parts['body']  = serialize_blocks( $blocks );
	return $parts;
}

/**
 * Decora i capitoli della Carta senza salvare SVG nei blocchi editoriali.
 * Le ancore rimangono stabili anche quando cambia il testo di un titolo.
 */
function fisar_cdj_theme_values_heading( string $block_content, array $block ): string {
	if ( is_admin() || ! is_page( 'carta-dei-valori' ) || ! in_the_loop() || ! is_main_query() ) {
		return $block_content;
	}

	$icons = array(
		'chi-siamo'                 => 'heart',
		'persone-e-modo-di-lavorare' => 'leaf',
		'curiosita-e-apertura'       => 'compass',
		'vino-con-consapevolezza'   => 'shield',
		'semplicita-e-informalita'   => 'chat',
		'inclusione-e-accoglienza'   => 'members',
		'ognuno-puo-contribuire'     => 'idea',
	);
	$anchor = $block['attrs']['anchor'] ?? '';
	if ( 2 !== ( $block['attrs']['level'] ?? 2 ) || ! isset( $icons[ $anchor ] ) ) {
		return $block_content;
	}

	$heading = new WP_HTML_Tag_Processor( $block_content );
	if ( ! $heading->next_tag( 'H2' ) ) {
		return $block_content;
	}
	$heading->add_class( 'values-chapter-heading' );
	$icon = fisar_cdj_theme_icon( $icons[ $anchor ], 'values-chapter-heading__icon' );

	return preg_replace_callback(
		'/(<h2\b[^>]*>)(.*?)(<\/h2>)/is',
		static fn( array $match ): string => $match[1] . $icon . '<span>' . $match[2] . '</span>' . $match[3],
		$heading->get_updated_html(),
		1
	) ?? $block_content;
}
add_filter( 'render_block_core/heading', 'fisar_cdj_theme_values_heading', 10, 2 );

/**
 * Identifica un canale social dal testo configurato nel menu WordPress.
 */
function fisar_cdj_theme_social_network( string $title ): string {
	$normalized = strtolower( remove_accents( wp_strip_all_tags( $title ) ) );

	if ( str_contains( $normalized, 'whatsapp' ) ) {
		return 'whatsapp';
	}
	if ( str_contains( $normalized, 'instagram' ) ) {
		return 'instagram';
	}
	if ( str_contains( $normalized, 'facebook' ) ) {
		return 'facebook';
	}

	return '';
}

/**
 * Aggiunge l'icona del canale mantenendo la label testuale del menu.
 */
function fisar_cdj_theme_social_menu_title( string $title, WP_Post $item, stdClass $args, int $depth ): string {
	if ( 'social' !== ( $args->theme_location ?? '' ) ) {
		return $title;
	}

	$network = fisar_cdj_theme_social_network( $title );
	$label   = esc_html( wp_strip_all_tags( $title ) );

	if ( 'topbar-social' === ( $args->menu_id ?? '' ) && 'Gruppo WhatsApp' === wp_strip_all_tags( $title ) ) {
		$label = '<span class="social-link__prefix">Gruppo </span>WhatsApp';
	}

	return $network ? fisar_cdj_theme_icon( $network, 'social-link__icon' ) . '<span>' . $label . '</span>' : $label;
}
add_filter( 'nav_menu_item_title', 'fisar_cdj_theme_social_menu_title', 10, 4 );

/**
 * Restituisce i canali configurati per il componente "Come seguirci".
 */
function fisar_cdj_theme_follow_channels( string $newsletter_url ): array {
	$definitions = array(
		'whatsapp' => array(
			'title'       => 'WhatsApp',
			'description' => 'Il modo più semplice e immediato per ricevere le novità della Delegazione.',
			'cta'         => 'Unisciti al gruppo WhatsApp',
		),
		'instagram' => array(
			'title'       => 'Instagram',
			'description' => 'Novità, foto e racconti delle attività della Delegazione.',
			'cta'         => 'Seguici su Instagram',
		),
		'facebook' => array(
			'title'       => 'Facebook',
			'description' => 'Novità, foto e racconti delle attività della Delegazione.',
			'cta'         => 'Seguici su Facebook',
		),
	);
	$urls        = array();
	$locations   = get_nav_menu_locations();
	$menu_id     = isset( $locations['social'] ) ? (int) $locations['social'] : 0;
	$menu_items  = $menu_id ? wp_get_nav_menu_items( $menu_id ) : array();

	foreach ( $menu_items ?: array() as $item ) {
		if ( (int) $item->menu_item_parent > 0 ) {
			continue;
		}
		$network = fisar_cdj_theme_social_network( $item->title );
		if ( $network && isset( $definitions[ $network ] ) && ! isset( $urls[ $network ] ) ) {
			$urls[ $network ] = $item->url;
		}
	}

	$channels = array();
	foreach ( $definitions as $network => $definition ) {
		if ( ! isset( $urls[ $network ] ) ) {
			continue;
		}
		$channels[] = array_merge(
			$definition,
			array(
				'key'  => $network,
				'icon' => $network,
				'url'  => $urls[ $network ],
			)
		);
	}

	$channels[] = array(
		'key'         => 'newsletter',
		'icon'        => 'mail',
		'title'       => 'Newsletter',
		'description' => 'Un riepilogo periodico con le novità più importanti.',
		'cta'         => 'Iscriviti alla newsletter',
		'url'         => $newsletter_url,
	);

	return $channels;
}

function fisar_cdj_theme_page_url( string $slug ): string {
	$page = get_page_by_path( $slug );

	return $page ? get_permalink( $page ) : home_url( '/' . trim( $slug, '/' ) . '/' );
}

function fisar_cdj_theme_archive_url( string $post_type, string $fallback ): string {
	$url = get_post_type_archive_link( $post_type );

	return $url ?: home_url( '/' . trim( $fallback, '/' ) . '/' );
}

function fisar_cdj_theme_logo( bool $on_dark = false, bool $for_header = false ): void {
	if ( ! $on_dark && has_custom_logo() ) {
		the_custom_logo();
		return;
	}

	$file = $on_dark ? 'logo-verticale-on-dark.svg' : 'logo-orizzontale.svg';
	if ( $for_header && ! $on_dark ) {
		$file = 'logo-orizzontale-header.svg';
	}
	$alt  = 'FISAR Castelli di Jesi';
	printf(
		'<a class="site-logo%1$s" href="%2$s" rel="home"><img src="%3$s" alt="%4$s" width="%5$d" height="%6$d"></a>',
		$on_dark ? ' site-logo--footer' : '',
		esc_url( home_url( '/' ) ),
		esc_url( get_template_directory_uri() . '/assets/images/' . $file ),
		esc_attr( $alt ),
		$on_dark ? 160 : ( $for_header ? 290 : 240 ),
		$on_dark ? 188 : 96
	);
}

/** Generic illustrations by course type, only without an editorial cover. */
function fisar_cdj_theme_course_image( int $course_id, string $class, bool $informative = false, string $loading = 'lazy' ): void {
	if ( get_post_thumbnail_id( $course_id ) ) {
		fisar_cdj_theme_post_image( $course_id, $class, $informative, $loading );
		return;
	}
	$default = match ( get_post_meta( $course_id, '_fisar_course_type', true ) ) {
		'introductory' => array(
			'file' => 'course-default-introductory-fisar.webp',
			'width' => 800,
			'height' => 534,
			'alt' => 'Fotografia rappresentativa di una lezione FISAR con docente e partecipanti.',
		),
		'', 'sommelier' => array(
			'file' => 'course-default-sommelier.webp',
			'width' => 800,
			'height' => 534,
			'alt' => 'Immagine rappresentativa dei corsi Sommelier FISAR',
		),
		default => null,
	};
	if ( null === $default ) {
		return;
	}
	printf(
		'<img class="%1$s course-image--default" src="%2$s" alt="%3$s" width="%4$d" height="%5$d" loading="%6$s" decoding="async">',
		esc_attr( $class ),
		esc_url( get_template_directory_uri() . '/assets/images/' . $default['file'] ),
		$informative ? esc_attr( $default['alt'] ) : '',
		$default['width'],
		$default['height'],
		esc_attr( $loading )
	);
}

function fisar_cdj_theme_post_image( int $post_id, string $class = '', bool $informative = false, string $loading = 'lazy' ): void {
	$attachment_id = get_post_thumbnail_id( $post_id );
	if ( ! $attachment_id ) {
		return;
	}

	$url = wp_get_attachment_url( $attachment_id );
	if ( ! $url ) {
		return;
	}

	$alt = '';
	if ( $informative ) {
		$alt = (string) get_post_meta( $attachment_id, '_wp_attachment_image_alt', true );
		if ( '' === $alt ) {
			$alt = get_the_title( $post_id );
		}
	}

	$sizes = '(min-width: 64rem) 34rem, calc(100vw - 2rem)';
	if ( 'editorial-image__asset' === $class ) { $sizes = '(min-width: 24rem) 336px, calc(100vw - 3rem)'; }
	if ( 'news-card__image' === $class ) { $sizes = is_home() || is_archive() || is_search() ? '(min-width: 38rem) 128px, calc(100vw - 2rem)' : '(min-width: 64rem) 24rem, (min-width: 38rem) 45vw, calc(100vw - 2rem)'; }
	$attributes = array( 'class' => $class, 'alt' => $alt, 'loading' => $loading, 'decoding' => 'async', 'sizes' => $sizes );
	echo wp_get_attachment_image( $attachment_id, 'large', false, $attributes ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Native WordPress image escaping.
}

/** Hide only an explicit Italian prefix in display text, never in stored data or URLs. */
function fisar_cdj_theme_format_whatsapp_reference( string $reference ): string {
	if ( ! preg_match( '/^(?:\+39|0039)(?=[\s().-]*\d)[0-9\s().-]+$/', $reference ) ) {
		return $reference;
	}
	return preg_replace( '/^(?:\+39|0039)[\s.-]*/', '', $reference );
}

/** Add the requested currency to bare amounts, preserving richer editorial copy. */
function fisar_cdj_theme_format_event_fee( string $fee ): string {
	$fee = trim( $fee );
	if ( preg_match( '/^[0-9]+(?:[.,][0-9]+)*$/', $fee ) ) {
		return $fee . "\u{00A0}€";
	}

	return $fee;
}

/** Add currency only to a bare course amount; rich pricing conditions stay intact. */
function fisar_cdj_theme_format_course_fee( string $fee ): string {
	$fee = trim( $fee );
	if ( preg_match( '/^<p>\s*([0-9]+(?:[.,][0-9]+)*)\s*<\/p>$/', $fee, $matches ) ) {
		return '<p>' . fisar_cdj_theme_format_event_fee( $matches[1] ) . '</p>';
	}
	return fisar_cdj_theme_format_event_fee( $fee );
}

function fisar_cdj_theme_format_date( string $date ): string {
	if ( '' === $date ) {
		return '';
	}
	$timestamp = strtotime( $date );

	return $timestamp ? wp_date( 'j F Y', $timestamp ) : '';
}

function fisar_cdj_theme_format_date_with_day( string $date ): string {
	if ( '' === $date ) {
		return '';
	}
	$timestamp = strtotime( $date );

	return $timestamp ? wp_date( 'l j F Y', $timestamp ) : '';
}

function fisar_cdj_theme_format_date_compact( string $date, bool $abbreviate_month = true ): string {
	if ( '' === $date ) {
		return '';
	}
	$timestamp = strtotime( $date );

	$format = $abbreviate_month ? 'D j M Y' : 'D j F Y';

	return $timestamp ? strtoupper( wp_date( $format, $timestamp ) ) : '';
}

function fisar_cdj_theme_reading_time( int $post_id ): int {
	$content = wp_strip_all_tags( (string) get_post_field( 'post_content', $post_id ) );
	$words   = str_word_count( $content );

	return max( 1, (int) ceil( $words / 210 ) );
}
