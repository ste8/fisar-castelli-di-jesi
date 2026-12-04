<?php
/** Recover existing web copies in bounded, authenticated batches, independently of cron. */
final class Fisar_CDJ_Media_Optimization {
	public static function init(): void {
		add_action( 'admin_menu', static function (): void {
			add_management_page( 'Ottimizzazione immagini', 'Ottimizzazione immagini', 'manage_options', 'fisar-media', array( self::class, 'render' ) );
		} );
		add_action( 'admin_enqueue_scripts', static function ( string $hook ): void {
			if ( 'tools_page_fisar-media' !== $hook ) { return; }
			wp_enqueue_script( 'fisar-media-optimization', FISAR_CDJ_CORE_URL . 'assets/js/media-optimization.js', array(), FISAR_CDJ_CORE_VERSION, true );
			wp_localize_script( 'fisar-media-optimization', 'fisarMediaOptimization', array( 'url' => admin_url( 'admin-ajax.php' ), 'nonce' => wp_create_nonce( 'fisar_media_optimization' ) ) );
		} );
		add_action( 'wp_ajax_fisar_media_optimization', array( self::class, 'ajax' ) );
	}

	/** Newest first; the cursor makes a stopped run resumable without a growing queue option. */
	public static function batch( int $before = 0 ): array {
		global $wpdb;
		$limit = $before > 0 ? $before : PHP_INT_MAX;
		$ids = $wpdb->get_col( $wpdb->prepare(
			"SELECT ID FROM {$wpdb->posts} WHERE post_type = 'attachment' AND post_mime_type IN ('image/jpeg','image/png','image/webp','image/avif') AND ID < %d ORDER BY ID DESC LIMIT 10",
			$limit
		) );
		$started = microtime( true );
		$result = array( 'cursor' => $before, 'processed' => 0, 'errors' => array(), 'done' => ! $ids );
		foreach ( $ids as $id ) {
			$id = (int) $id;
			$copies = Fisar_CDJ_Media_Variants::web( $id );
			$result['cursor'] = $id;
			++$result['processed'];
			if ( is_wp_error( $copies ) ) {
				// Retry a temporarily locked file on the next request, rather than silently skipping it.
				if ( 'social_media_busy' === $copies->get_error_code() ) {
					$result['cursor'] = $id + 1;
					--$result['processed'];
					break;
				}
				$result['errors'][] = 'Immagine ' . $id . ': ' . $copies->get_error_message();
			}
			if ( microtime( true ) - $started > 8 ) { break; }
		}
		return $result;
	}

	public static function ajax(): void {
		if ( ! current_user_can( 'manage_options' ) ) { wp_send_json_error( array( 'message' => 'Accesso non consentito.' ), 403 ); }
		check_ajax_referer( 'fisar_media_optimization', 'nonce' );
		$before = isset( $_POST['before'] ) && is_scalar( $_POST['before'] ) ? absint( $_POST['before'] ) : 0;
		wp_send_json_success( self::batch( $before ) );
	}

	public static function render(): void {
		if ( ! current_user_can( 'manage_options' ) ) { return; }
		?>
		<div class="wrap" id="fisar-media-optimization">
			<h1>Ottimizzazione immagini</h1>
			<p>Le nuove immagini vengono preparate automaticamente durante il caricamento. Qui puoi preparare le copie leggere anche per le immagini già nella libreria.</p>
			<p>Gli originali restano conservati. Le copie mantengono le proporzioni dell’immagine; quelle già pronte vengono riutilizzate.</p>
			<p><button type="button" class="button button-primary" data-start>Ottimizza immagini esistenti</button> <button type="button" class="button hidden" data-stop hidden>Interrompi</button></p>
			<p data-status role="status" aria-live="polite">Lascia aperta questa pagina fino al completamento.</p>
			<ul data-errors></ul>
		</div>
		<?php
	}
}
