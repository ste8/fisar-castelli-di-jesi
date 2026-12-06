<?php
/** Progressive enhancement of native galleries; saved blocks and original links stay intact. */
if ( ! defined( 'ABSPATH' ) ) { exit; }

function fisar_cdj_gallery_is_frontend(): bool {
	return ! is_admin() && ! is_feed() && ! ( defined( 'REST_REQUEST' ) && REST_REQUEST );
}

/** Use prepared responsive images without generating files on a public request. */
function fisar_cdj_gallery_image_data( int $id ): array {
	$full = wp_get_attachment_image_src( $id, 'full' );
	if ( ! $full || ! $full[1] || ! $full[2] ) { return array(); }
	$data = array( 'src' => $full[0], 'width' => $full[1], 'height' => $full[2] );
	if ( class_exists( 'Fisar_CDJ_Media_Variants' ) && Fisar_CDJ_Media_Variants::supported( $id ) ) {
		$variants = Fisar_CDJ_Media_Variants::web( $id, false );
		if ( ! is_wp_error( $variants ) && $variants ) {
			$largest = $variants[ count( $variants ) - 1 ];
			$data = array( 'src' => $largest['url'], 'width' => $largest['width'], 'height' => $largest['height'] );
			$data['srcset'] = implode( ', ', array_map( static fn( $image ) => $image['url'] . ' ' . $image['width'] . 'w', $variants ) );
		}
	}
	return $data;
}

/** Only images already configured to enlarge or link to their media file are eligible. */
function fisar_cdj_gallery_image_markup( string $html, array $block, WP_Block $instance ): string {
	$id = (int) ( $block['attrs']['id'] ?? 0 );
	if ( ! fisar_cdj_gallery_is_frontend() || ! $id ) { return $html; }
	$tags = new WP_HTML_Tag_Processor( $html );
	if ( ! $tags->next_tag( 'FIGURE' ) || ( ! $tags->has_class( 'wp-lightbox-container' ) && 'media' !== ( $block['attrs']['linkDestination'] ?? '' ) ) ) { return $html; }
	$data = fisar_cdj_gallery_image_data( $id );
	if ( ! $data ) { return $html; }
	$tags->set_attribute( 'data-fisar-photo', wp_json_encode( $data ) );
	if ( ! empty( $instance->context['galleryId'] ) ) {
		// PhotoSwipe loads responsive copies. Avoid also preloading the large native original.
		while ( $tags->next_tag() ) {
			foreach ( array( 'pointerdown', 'pointerenter', 'pointerleave' ) as $event ) {
				$attribute = 'data-wp-on--' . $event;
				if ( in_array( $tags->get_attribute( $attribute ), array( 'actions.preloadImage', 'actions.preloadImageWithDelay', 'actions.cancelPreload' ), true ) ) { $tags->remove_attribute( $attribute ); }
			}
		}
	}
	return $tags->get_updated_html();
}
add_filter( 'render_block_core/image', 'fisar_cdj_gallery_image_markup', 35, 3 );

/** Legacy [gallery] media links use the same viewer; attachment-page links remain links. */
function fisar_cdj_gallery_legacy_link( string $html, int $id, $size, bool $permalink ): string {
	if ( ! fisar_cdj_gallery_is_frontend() || $permalink ) { return $html; }
	$data = fisar_cdj_gallery_image_data( $id );
	if ( ! $data ) { return $html; }
	$tags = new WP_HTML_Tag_Processor( $html );
	if ( $tags->next_tag( 'A' ) ) { $tags->set_attribute( 'data-fisar-photo', wp_json_encode( $data ) ); }
	return $tags->get_updated_html();
}
add_filter( 'wp_get_attachment_link', 'fisar_cdj_gallery_legacy_link', 20, 4 );

/** The small loader is emitted only on pages that actually render a gallery. */
function fisar_cdj_gallery_assets( string $html ): string {
	if ( fisar_cdj_gallery_is_frontend() ) {
		wp_enqueue_script( 'fisar-cdj-gallery-lightbox', get_template_directory_uri() . '/assets/js/gallery-lightbox.js', array(), FISAR_CDJ_THEME_VERSION, true );
	}
	return $html;
}
add_filter( 'render_block_core/gallery', 'fisar_cdj_gallery_assets', 40 );
add_filter( 'post_gallery', 'fisar_cdj_gallery_assets' );
