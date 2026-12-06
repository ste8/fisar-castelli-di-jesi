<?php
/** Local integration: every content type, native/legacy settings and unchanged saved blocks. */
if ( ! defined( 'WP_CLI' ) || ! WP_CLI || 'local' !== wp_get_environment_type() ) { throw new RuntimeException( 'Local WP-CLI only.' ); }
$created = array();
$images = array();
$keep = false;
$original_query = $GLOBALS['wp_query'];
$original_main = $GLOBALS['wp_the_query'];
$original_post = $GLOBALS['post'] ?? null;
$check = static function ( bool $ok, string $message ): void { if ( ! $ok ) { throw new RuntimeException( $message ); } };
$photo_data = static function ( string $html ): array {
	$tags = new WP_HTML_Tag_Processor( $html ); $photos = array();
	while ( $tags->next_tag() ) {
		$value = $tags->get_attribute( 'data-fisar-photo' );
		if ( is_string( $value ) ) { $photos[] = json_decode( $value, true ); }
	}
	return $photos;
};
try {
	require_once ABSPATH . 'wp-admin/includes/image.php';
	foreach ( array( array( 1600, 1000 ), array( 900, 1200 ) ) as $dimensions ) {
		$picture = imagecreatetruecolor( ...$dimensions ); imagefill( $picture, 0, 0, imagecolorallocate( $picture, 60, 110, 150 ) );
		ob_start(); imagejpeg( $picture ); $bytes = ob_get_clean(); imagedestroy( $picture );
		$upload = wp_upload_bits( 'gallery-test-' . wp_generate_uuid4() . '.jpg', null, $bytes );
		$id = wp_insert_attachment( array( 'post_title' => 'Gallery fixture', 'post_mime_type' => 'image/jpeg' ), $upload['file'] ); $images[] = $id;
		wp_update_attachment_metadata( $id, wp_generate_attachment_metadata( $id, $upload['file'] ) );
		$check( ! is_wp_error( Fisar_CDJ_Media_Variants::web( $id ) ), 'Prepared web images exist.' );
	}
	$image_block = static function ( int $id, string $attributes = '"lightbox":{"enabled":true}' ): string {
		$url = wp_get_attachment_url( $id );
		return '<!-- wp:image {"id":' . $id . ',' . $attributes . '} --><figure class="wp-block-image"><img src="' . esc_url( $url ) . '" alt="Foto &quot;test&quot; &amp; dettagli" class="wp-image-' . $id . '"/></figure><!-- /wp:image -->';
	};
	$content = '<!-- wp:gallery {"linkTo":"lightbox"} --><figure class="wp-block-gallery has-nested-images">' . $image_block( $images[0] ) . $image_block( $images[1] ) . '</figure><!-- /wp:gallery -->';
	foreach ( array( 'post', 'fisar_evento', 'fisar_corso', 'page' ) as $type ) {
		$id = wp_insert_post( array( 'post_type' => $type, 'post_status' => 'publish', 'post_title' => 'GalleryLightboxFixture', 'post_content' => $content ) ); $created[] = $id;
		$q = new WP_Query( array( 'p' => $id, 'post_type' => $type ) ); $GLOBALS['wp_query'] = $q; $GLOBALS['wp_the_query'] = $q; $GLOBALS['post'] = get_post( $id );
		$before = get_post( $id, ARRAY_A );
		$html = do_blocks( $content ); $data = $photo_data( $html );
		$check( 2 === count( $data ), 'Both native gallery images are eligible in ' . $type );
		$check( $data[0]['width'] > $data[0]['height'] && $data[1]['height'] > $data[1]['width'], 'Landscape and portrait proportions are preserved.' );
		$check( str_contains( $data[0]['src'], '-web-' ) && str_contains( $data[0]['srcset'], '480w' ), 'Viewer uses responsive prepared copies.' );
		$check( str_contains( $html, 'lightbox-trigger' ) && str_contains( $html, 'actions.showLightbox' ), 'Native lightbox remains a working fallback.' );
		$check( ! str_contains( $html, 'actions.preloadImage' ), 'Hover/touch do not also preload the large original behind PhotoSwipe.' );
		$check( wp_script_is( 'fisar-cdj-gallery-lightbox', 'enqueued' ), 'Gallery loader is enqueued regardless of content type.' );
		$check( $before === get_post( $id, ARRAY_A ), 'Rendering never changes saved blocks or metadata.' );
	}
	$disabled = do_blocks( $image_block( $images[0], '"lightbox":{"enabled":false}' ) );
	$check( ! $photo_data( $disabled ), 'Explicitly disabled enlargement stays disabled.' );
	$custom = do_blocks( '<!-- wp:image {"id":' . $images[0] . ',"linkDestination":"custom"} --><figure class="wp-block-image"><a href="https://example.test/other"><img src="' . esc_url( wp_get_attachment_url( $images[0] ) ) . '" class="wp-image-' . $images[0] . '"/></a></figure><!-- /wp:image -->' );
	$check( ! $photo_data( $custom ) && str_contains( $custom, 'https://example.test/other' ), 'Custom destination links stay links.' );
	$legacy = gallery_shortcode( array( 'ids' => implode( ',', $images ), 'link' => 'file' ) );
	$check( 2 === count( $photo_data( $legacy ) ), 'Legacy shortcode media galleries use the same viewer.' );
	$check( ! $photo_data( gallery_shortcode( array( 'ids' => implode( ',', $images ), 'link' => 'none' ) ) ), 'Legacy galleries without links stay disabled.' );
	$check( ! $photo_data( wp_get_attachment_link( $images[0], 'thumbnail', true ) ), 'Attachment-page destinations are not replaced.' );
	$check( array() === fisar_cdj_gallery_image_data( 0 ), 'Unknown attachments have no invalid zoom payload.' );
	$screen = get_current_screen(); set_current_screen( 'edit-post' );
	$check( $disabled === fisar_cdj_gallery_image_markup( $disabled, array( 'attrs' => array( 'id' => $images[0], 'linkDestination' => 'media' ) ), new WP_Block( array( 'blockName' => 'core/image', 'attrs' => array() ) ) ), 'Editor rendering is untouched.' );
	$GLOBALS['current_screen'] = $screen;
	WP_CLI::success( 'PhotoSwipe: all four content types, native fallback, proportions, responsive sources, opt-outs, links, legacy galleries and stored content passed.' );
	$keep = in_array( 'fixtures', $args ?? array(), true );
	if ( $keep ) { WP_CLI::log( wp_json_encode( array( 'posts' => $created, 'images' => $images ) ) ); }
} finally {
	if ( ! $keep ) {
		foreach ( $created as $id ) { wp_delete_post( $id, true ); }
		foreach ( $images as $id ) { wp_delete_attachment( $id, true ); }
	}
	$GLOBALS['wp_query'] = $original_query; $GLOBALS['wp_the_query'] = $original_main; $GLOBALS['post'] = $original_post;
}
