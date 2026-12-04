<?php
/** Actual pixel tests and rendered markup; no external requests or production fixtures. */
if ( ! defined( 'WP_CLI' ) || ! WP_CLI || 'local' !== wp_get_environment_type() ) { throw new RuntimeException( 'Local WP-CLI only.' ); }
$ids = array();
$check = static function ( bool $ok, string $message ): void { if ( ! $ok ) { throw new RuntimeException( $message ); } };
$near = static function ( array $color, int $r, int $g, int $b ): bool { return abs( $color['red'] - $r ) < 15 && abs( $color['green'] - $g ) < 15 && abs( $color['blue'] - $b ) < 15; };
try {
	foreach ( array( array( 5712, 4284 ), array( 1200, 1600 ), array( 2000, 300 ), array( 90, 120 ), array( 1025, 564 ) ) as $dimensions ) {
		list( $width, $height ) = $dimensions;
		$picture = imagecreatetruecolor( $width, $height );
		imagefill( $picture, 0, 0, imagecolorallocate( $picture, 30, 150, 60 ) );
		$edge = max( 10, (int) ( $width / 10 ) );
		imagefilledrectangle( $picture, 0, 0, $edge, $height, imagecolorallocate( $picture, 240, 30, 30 ) );
		imagefilledrectangle( $picture, $width - $edge, 0, $width - 1, $height - 1, imagecolorallocate( $picture, 30, 30, 240 ) );
		ob_start(); imagejpeg( $picture, null, 90 ); $jpg = ob_get_clean(); imagedestroy( $picture );
		$upload = wp_upload_bits( 'fisar-media-test-' . wp_generate_uuid4() . '.jpg', null, $jpg );
		$id = wp_insert_attachment( array( 'post_title' => 'FisarMediaFixture', 'post_mime_type' => 'image/jpeg' ), $upload['file'] ); $ids[] = $id;
		// Deliberately mismatched metadata reproduces the original-file/scaled-file regression.
		wp_update_attachment_metadata( $id, array( 'width' => 2560, 'height' => 1920, 'original_image' => 'other-original.jpg' ) );
		$hash = hash_file( 'sha256', $upload['file'] );
		$pending = Fisar_CDJ_Media_Variants::web( $id, false );
		$check( is_wp_error( $pending ) && wp_next_scheduled( 'fisar_cdj_prepare_web_image', array( $id ) ) && ! get_post_meta( $id, '_fisar_media_variants', true ), 'A first public visit queues web preparation without processing images or blocking the page.' );
		$social = Fisar_CDJ_Media_Variants::social( $id );
		$check( ! is_wp_error( $social ) && 1080 === $social['width'] && 1080 === $social['height'] && $social['bytes'] < MB_IN_BYTES, 'Social JPEG is bounded and lightweight regardless of source dimensions/metadata. ' . ( is_wp_error( $social ) ? $social->get_error_message() : wp_json_encode( $social ) ) );
		$path = dirname( $upload['file'] ) . '/' . wp_basename( $social['url'] );
		$decoded = imagecreatefromjpeg( $path );
		$scale = min( 1, 1080 / $width, 1080 / $height );
		$left = (int) floor( ( 1080 - round( $width * $scale ) ) / 2 );
		$sample = max( 2, (int) round( $edge * $scale / 2 ) );
		$check( $near( imagecolorsforindex( $decoded, imagecolorat( $decoded, $left + $sample, 540 ) ), 240, 30, 30 ), 'Left edge of photograph survives without cropping.' );
		$check( $near( imagecolorsforindex( $decoded, imagecolorat( $decoded, 1080 - $left - $sample - 1, 540 ) ), 30, 30, 240 ), 'Right edge of photograph survives without cropping.' );
		$check( $near( imagecolorsforindex( $decoded, imagecolorat( $decoded, 0, 0 ) ), 255, 255, 255 ), 'Padding is white, never black or stretched image content.' ); imagedestroy( $decoded );
		$check( $social === Fisar_CDJ_Media_Variants::social( $id ), 'Repeated preparation reuses the same derivative URL.' );
		$facebook = Fisar_CDJ_Media_Variants::social( $id, 'facebook' );
		$check( ! is_wp_error( $facebook ) && max( $facebook['width'], $facebook['height'] ) <= 1440 && abs( $facebook['width'] / $facebook['height'] - $width / $height ) < 0.02 && $facebook['url'] !== $social['url'], 'Facebook uses a separate bounded file with original proportions and no square canvas.' );
		$facebook_path = dirname( $upload['file'] ) . '/' . wp_basename( $facebook['url'] );
		$facebook_pixels = imagecreatefromjpeg( $facebook_path );
		$check( $near( imagecolorsforindex( $facebook_pixels, imagecolorat( $facebook_pixels, 0, 0 ) ), 240, 30, 30 ), 'Facebook photograph reaches the canvas corner without added white margins.' ); imagedestroy( $facebook_pixels );
		$check( $social === Fisar_CDJ_Media_Variants::social( $id, 'instagram' ), 'Preparing Facebook cannot change the cached Instagram square or URL.' );
		$web = Fisar_CDJ_Media_Variants::web( $id );
		$check( ! is_wp_error( $web ) && count( $web ) > 0, 'Responsive web derivatives generated. ' . ( is_wp_error( $web ) ? $web->get_error_message() : '' ) );
		foreach ( $web as $variant ) { $check( $variant['width'] <= 2048 && $variant['height'] <= 2560 && abs( $variant['height'] - $variant['width'] * $height / $width ) <= 1, 'Web derivatives keep original proportions within one rounding pixel and bounded dimensions: ' . wp_json_encode( $variant ) ); }
		$media = Fisar_CDJ_Social_Publishing::media( $id );
		$check( $social['url'] === $media['url'] && $social['url'] === $media['preview'] && 1080 === $media['width'], 'Preview, validation metadata and payload use the actual social file.' );
		$check( $hash === hash_file( 'sha256', $upload['file'] ), 'Original attachment file remains byte-identical.' );
		$attributes = fisar_cdj_theme_optimized_image_attributes( $id, '246px' );
		$check( str_contains( $attributes['src'], '-web-' ) && str_contains( $attributes['srcset'], 'w' ) && '246px' === $attributes['sizes'], 'Website uses responsive derivatives with supplied display width.' );
		$html = wp_get_attachment_image( $id, 'large', false, array( 'sizes' => '333px', 'alt' => 'Test & image', 'class' => 'fixture', 'loading' => 'eager' ) );
		$check( str_contains( $html, '-web-' ) && str_contains( $html, '333px' ) && str_contains( $html, 'Test &amp; image' ) && str_contains( $html, 'class="fixture"' ), 'All native covers/cards use derivatives and preserve sizes, escaped alt and class.' );
		$source_url = wp_get_attachment_url( $id );
		$block_html = '<figure><a href="' . esc_url( $source_url ) . '"><img src="' . esc_url( $source_url ) . '" alt="Fixture" /></a></figure>';
		$optimized = fisar_cdj_theme_optimize_content_image( $block_html, array( 'attrs' => array( 'id' => $id ) ) );
		$check( str_contains( $optimized, '-web-' ) && str_contains( $optimized, 'href="' . esc_url( $source_url ) . '"' ) && str_contains( $optimized, 'alt="Fixture"' ), 'Content images use web copies without changing original links or alt.' );
		// Exercise the GD fallback even when Imagick is installed.
		$gd_path = dirname( $path ) . '/fisar-gd-test-' . $id . '.jpg';
		try {
			$gd = new ReflectionMethod( Fisar_CDJ_Media_Variants::class, 'social_gd' ); $gd->invoke( null, $upload['file'], $gd_path );
			$size = wp_getimagesize( $gd_path ); $check( 1080 === $size[0] && 1080 === $size[1], 'GD fallback produces the same canvas size.' );
		} finally { wp_delete_file( $gd_path ); }
		$files = get_post_meta( $id, '_fisar_media_variants', true )['history'];
		wp_delete_attachment( $id, true );
		$check( ! array_filter( $files, 'file_exists' ), 'Attachment deletion cleans its derivative files.' );
	}
	// An authenticated upload must finish without waiting for cron on staging.
	$old_user = get_current_user_id();
	$admin = get_users( array( 'role' => 'administrator', 'number' => 1 ) )[0];
	try {
		wp_set_current_user( $admin->ID );
		$image = imagecreatetruecolor( 1254, 1254 );
		imagefill( $image, 0, 0, imagecolorallocate( $image, 245, 245, 245 ) );
		imagefilledrectangle( $image, 100, 100, 900, 600, imagecolorallocate( $image, 150, 20, 50 ) );
		ob_start(); imagepng( $image ); $png = ob_get_clean(); imagedestroy( $image );
		$upload = wp_upload_bits( 'fisar-cover-test-' . wp_generate_uuid4() . '.png', null, $png );
		$id = wp_insert_attachment( array( 'post_title' => 'Cover fixture', 'post_mime_type' => 'image/png' ), $upload['file'] ); $ids[] = $id;
		$metadata = array( 'width' => 1254, 'height' => 1254 );
		wp_update_attachment_metadata( $id, $metadata );
		$web = Fisar_CDJ_Media_Variants::web( $id, false );
		$check( ! is_wp_error( $web ) && 'image/webp' === $web[0]['mime'], 'PNG upload has WebP copies immediately, without a cron request.' );
		$check( $png === file_get_contents( $upload['file'] ) && $metadata === wp_get_attachment_metadata( $id ), 'Upload preparation preserves original PNG bytes and native metadata.' );
		$screen = get_current_screen();
		set_current_screen( 'upload' );
		$check( ! str_contains( wp_get_attachment_image( $id, 'large' ), '-web-' ), 'Admin media retains native images.' );
		$GLOBALS['current_screen'] = $screen;
		wp_delete_attachment( $id, true );
	} finally { wp_set_current_user( $old_user ); }
	WP_CLI::success( 'Media: 5712px, portrait, panorama and small sources; uncropped colored edges, white padding, responsive dimensions, preview/payload consistency, caching, source preservation, cleanup and GD fallback passed.' );
} finally { foreach ( $ids as $id ) { wp_delete_attachment( $id, true ); } }
