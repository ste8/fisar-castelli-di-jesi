<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class Fisar_CDJ_Content_Slugs {
	private const FALLBACKS = array(
		'post' => 'articolo',
		'page' => 'pagina',
		Fisar_CDJ_Post_Types::EVENT => 'evento',
		Fisar_CDJ_Post_Types::COURSE => 'corso',
	);

	public static function init(): void {
		add_filter( 'wp_insert_post_data', array( self::class, 'prepare_slug' ), 20, 2 );
	}

	/** Normalize writes only: legacy URLs and WordPress's query sanitization stay intact. */
	public static function prepare_slug( array $data, array $postarr ): array {
		$type = $data['post_type'];
		if ( ! isset( self::FALLBACKS[ $type ] ) || in_array( $data['post_status'], array( 'auto-draft', 'trash' ), true ) || ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) ) {
			return $data;
		}

		$id = (int) ( $postarr['ID'] ?? 0 );
		$previous = $id ? get_post( $id ) : null;
		if ( $previous && '' !== $previous->post_name && $previous->post_name === $data['post_name'] ) {
			return $data; // A title or body edit must not silently change a shared URL.
		}

		$source = $data['post_name'];
		if ( '' === $source ) {
			$source = sanitize_title( wp_unslash( $data['post_title'] ) );
			if ( '' === $source && '' === trim( wp_unslash( $data['post_title'] ) ) ) {
				return $data;
			}
		}
		$slug = remove_accents( rawurldecode( $source ) );
		$slug = trim( preg_replace( '/[^a-z0-9]+/', '-', strtolower( $slug ) ), '-' );
		$slug = substr( $slug ?: self::FALLBACKS[ $type ], 0, 200 );

		// Core checked uniqueness before this filter, using the unnormalized slug.
		$data['post_name'] = wp_unique_post_slug( rtrim( $slug, '-' ), $id, $data['post_status'], $type, (int) $data['post_parent'] );
		return $data;
	}
}
