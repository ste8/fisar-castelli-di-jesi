<?php
/** Local integration: the member fee can explicitly include companions. */
if ( ! defined( 'WP_CLI' ) || ! WP_CLI || 'local' !== wp_get_environment_type() ) {
	throw new RuntimeException( 'Run only in local WordPress with WP-CLI.' );
}
$user = get_current_user_id();
$request = $_POST;
$id = 0;
$keep = false;
$check = static function ( bool $condition, string $message ): void {
	if ( ! $condition ) { throw new RuntimeException( $message ); }
};
$render = static function ( int $id ): string {
	ob_start();
	get_template_part( 'template-parts/event-fees', null, array( 'fees' => fisar_cdj_get_event_fees( $id ) ) );
	return ob_get_clean();
};
try {
	$admin = get_users( array( 'role' => 'administrator', 'number' => 1 ) )[0]->ID;
	wp_set_current_user( $admin );
	$_POST = array();
	$id = wp_insert_post( array( 'post_type' => 'fisar_evento', 'post_status' => 'publish', 'post_title' => 'Collaudo quote soci FISAR', 'post_content' => '<p>Testo originale.</p>' ) );
	foreach ( array( 'member_price' => '55', 'non_member_price' => '60', 'participation' => 'all', 'date' => current_datetime()->modify( '+60 days' )->format( 'Y-m-d' ), 'registration_required' => '1' ) as $key => $value ) {
		update_post_meta( $id, '_fisar_event_' . $key, $value );
	}
	$before = get_post( $id, ARRAY_A );
	$check( 'Soci FISAR' === fisar_cdj_get_event_fees( $id )['member_label'], 'Existing events use the explicit FISAR label without implying a companion discount.' );
	$check( str_contains( $render( $id ), '>Soci FISAR</span>' ), 'The default frontend label includes FISAR.' );
	$valid = array( 'fisar_cdj_meta_nonce' => wp_create_nonce( 'fisar_cdj_save_meta' ), '_fisar_event_member_price' => '55', '_fisar_event_non_member_price' => '60', '_fisar_event_participation' => 'all', '_fisar_event_registration_required' => '1', '_fisar_event_member_price_companions_present' => '1', '_fisar_event_member_price_companions' => '1' );
	$_POST = $valid;
	Fisar_CDJ_Meta_Boxes::save_event( $id );
	$check( (bool) get_post_meta( $id, '_fisar_event_member_price_companions', true ), 'Authorized saves enable the companion fee.' );
	$fees = fisar_cdj_get_event_fees( $id );
	$check( 'Soci FISAR e accompagnatori' === $fees['member_label'] && '55' === $fees['member'] && '60' === $fees['nonmember'], 'The option changes the label without changing prices.' );
	$check( str_contains( $render( $id ), '>Soci FISAR e accompagnatori</span>' ), 'The frontend uses the same label.' );
	$message = Fisar_CDJ_Event_WhatsApp_Message::generate( get_post( $id ) )['message'];
	$check( str_contains( $message, 'Soci FISAR e accompagnatori: 55 €' ) && str_contains( $message, 'Non soci: 60 €' ), 'WhatsApp has matching fee labels and values.' );
	$check( 'all' === get_post_meta( $id, '_fisar_event_participation', true ), 'Companion pricing does not restrict who can attend.' );
	ob_start(); Fisar_CDJ_Meta_Boxes::render_event_participation( get_post( $id ) ); $editor = ob_get_clean();
	$check( str_contains( $editor, 'Quota soci FISAR valida anche per gli accompagnatori' ) && str_contains( $editor, '_fisar_event_member_price_companions_present' ), 'The editor exposes a dedicated, versioned checkbox.' );
	$check( preg_match( '/id="_fisar_event_member_price_companions"[^>]*checked/', $editor ) === 1, 'Reopening reflects the saved choice.' );
	$_POST = array_diff_key( $valid, array_flip( array( '_fisar_event_member_price_companions_present', '_fisar_event_member_price_companions' ) ) );
	Fisar_CDJ_Meta_Boxes::save_event( $id );
	$check( (bool) get_post_meta( $id, '_fisar_event_member_price_companions', true ), 'Older editors preserve the option.' );
	$_POST = array_diff_key( $valid, array( '_fisar_event_member_price_companions' => true ) );
	$_POST['fisar_cdj_meta_nonce'] = 'invalid'; Fisar_CDJ_Meta_Boxes::save_event( $id );
	$check( (bool) get_post_meta( $id, '_fisar_event_member_price_companions', true ), 'Invalid nonces cannot clear the option.' );
	$_POST = $valid; unset( $_POST['_fisar_event_member_price_companions'] );
	wp_set_current_user( 0 ); Fisar_CDJ_Meta_Boxes::save_event( $id );
	$check( (bool) get_post_meta( $id, '_fisar_event_member_price_companions', true ), 'Unauthorized saves cannot clear the option.' );
	wp_set_current_user( $admin ); Fisar_CDJ_Meta_Boxes::save_event( $id );
	$check( ! (bool) get_post_meta( $id, '_fisar_event_member_price_companions', true ), 'Unchecking explicitly restores the standard label.' );
	$_POST = $valid; $_POST['_fisar_event_member_price_companions'] = array( '1' );
	Fisar_CDJ_Meta_Boxes::save_event( $id );
	$check( ! (bool) get_post_meta( $id, '_fisar_event_member_price_companions', true ), 'Malformed checkbox values cannot enable the option.' );
	$check( $before === get_post( $id, ARRAY_A ), 'Metadata saves preserve title, content, status, date and slug.' );
	update_post_meta( $id, '_fisar_event_member_price_companions', true );
	update_post_meta( $id, '_fisar_event_is_free', true );
	$check( str_contains( $render( $id ), 'Gratuito' ) && ! str_contains( $render( $id ), 'Soci FISAR' ), 'Free events still hide paid fees.' );
	update_post_meta( $id, '_fisar_event_is_free', false );
	WP_CLI::success( 'Member/companion fees: native saves, permissions, legacy editors, frontend and WhatsApp passed.' );
	$keep = 'fixtures' === ( $args[0] ?? '' );
	if ( $keep ) { WP_CLI::line( $id . ' ' . get_permalink( $id ) ); }
} finally {
	$_POST = $request;
	wp_set_current_user( $user );
	if ( $id && ! $keep ) { wp_delete_post( $id, true ); }
}
