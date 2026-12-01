<?php
/** Local integration: optional, plain-text notes next to event times. */
if ( ! defined( 'WP_CLI' ) || ! WP_CLI || 'local' !== wp_get_environment_type() ) {
	throw new RuntimeException( 'Run only in local WordPress with WP-CLI.' );
}
$user = get_current_user_id();
$request = $_POST;
$created = array();
$keep = false;
$check = static function ( bool $condition, string $message ): void {
	if ( ! $condition ) { throw new RuntimeException( $message ); }
};
$render = static function ( array $times, string $note ): string {
	ob_start();
	get_template_part( 'template-parts/event-schedule', null, array( 'schedule' => $times, 'note' => $note ) );
	return ob_get_clean();
};
try {
	$admin = get_users( array( 'role' => 'administrator', 'number' => 1 ) )[0]->ID;
	wp_set_current_user( $admin ); $_POST = array();
	$id = wp_insert_post( array( 'post_type' => 'fisar_evento', 'post_status' => 'publish', 'post_title' => 'Collaudo nota orari', 'post_content' => '<p>Programma originale.</p>' ) );
	$created[] = $id;
	update_post_meta( $id, '_fisar_event_date', current_datetime()->modify( '+60 days' )->format( 'Y-m-d' ) );
	$before = get_post( $id, ARRAY_A );
	$note = "Banco d’assaggio aperto dalle 11:00 alle 13:00 circa.\nAccesso gratuito.";
	$valid = array( 'fisar_cdj_meta_nonce' => wp_create_nonce( 'fisar_cdj_save_meta' ), '_fisar_event_welcome_time' => '12:30', '_fisar_event_start_time' => '13:00', '_fisar_event_schedule_note' => wp_slash( '<b>' . $note . '</b>' ) );
	$_POST = $valid; Fisar_CDJ_Meta_Boxes::save_event( $id );
	$check( $note === get_post_meta( $id, '_fisar_event_schedule_note', true ), 'Save as multiline plain text, stripping markup.' );
	$check( '12:30' === get_post_meta( $id, '_fisar_event_welcome_time', true ) && '13:00' === get_post_meta( $id, '_fisar_event_start_time', true ), 'Notes do not replace structured times.' );
	ob_start(); Fisar_CDJ_Meta_Boxes::render_event_location( get_post( $id ) ); $editor = ob_get_clean();
	$check( str_contains( $editor, 'Nota sugli orari (facoltativa)' ) && substr_count( $editor, 'id="_fisar_event_schedule_note"' ) === 1 && str_contains( $editor, $note ), 'The saved note is editable once, in the time group.' );
	$times = array( 'Accoglienza' => '12:30', 'Inizio' => '13:00' );
	$html = $render( $times, $note );
	$check( substr_count( $html, '<time ' ) === 2 && strpos( $html, 'event-schedule__note' ) > strpos( $html, '</time>' ), 'Render the note below the existing time groups.' );
	$check( ! str_contains( $render( $times, '' ), 'event-schedule__note' ), 'Empty notes add no paragraph.' );
	$check( str_contains( $render( array(), $note ), 'event-schedule__note' ) && ! str_contains( $render( array(), $note ), '<time ' ), 'A note is usable without inventing a time.' );
	$check( str_contains( $render( $times, '<script>alert(1)</script>' ), '&lt;script&gt;' ), 'The shared template escapes note text.' );
	$list_note = "- Votazioni: 10:00–12:00.\n\n• Banco spumanti: 11:00–13:00.\n- Pranzo: 13:00.";
	$list_html = $render( array(), $list_note );
	$check( str_contains( $list_html, '<ul ' ) && substr_count( $list_html, '<li>' ) === 3 && ! str_contains( $list_html, '<time ' ), 'Explicit bullet lines render as a semantic list, without an invented start time.' );
	$check( ! str_contains( $render( $times, "- Un punto\nUna nota normale" ), '<ul ' ), 'Mixed prose and list markers preserve the original plain-text note.' );
	$check( str_contains( $render( array(), '- <script>alert(1)</script>' ), '&lt;script&gt;' ), 'List items escape markup too.' );
	$check( ! str_contains( $render( array(), " \n\t" ), 'event-schedule__note' ), 'Whitespace-only notes add no paragraph or list.' );
	$bold_note = "- *Votazioni*: *10:00–12:00*.\n- *Banco spumanti*: *11:00–13:00*.\n- *Pranzo: accoglienza dalle 12:30*, inizio alle 13:00.";
	$bold_html = $render( array(), $bold_note );
	$check( substr_count( $bold_html, '<strong>' ) === 5 && str_contains( $bold_html, '<strong>Pranzo: accoglienza dalle 12:30</strong>, inizio alle 13:00.' ), 'Single asterisks mark only the requested labels and times as bold.' );
	$check( str_contains( $render( array(), '*<script>alert(1)</script>*' ), '<strong>&lt;script&gt;alert(1)&lt;/script&gt;</strong>' ), 'Bold formatting still escapes supplied HTML.' );
	$check( ! str_contains( $render( array(), "*Aperto\nsenza chiusura* **doppio**" ), '<strong>' ), 'Unmatched, multiline and double asterisks remain literal text.' );
	$meta_before = get_post_meta( $id );
	$message = Fisar_CDJ_Event_WhatsApp_Message::generate( get_post( $id ) )['message'];
	$check( str_contains( $message, 'Accoglienza dalle 12:30 · Inizio ore 13:00' ) && str_contains( $message, 'Banco d’assaggio aperto dalle 11:00 alle 13:00 circa.' ), 'WhatsApp includes the same note with the times.' );
	$check( $meta_before === get_post_meta( $id ), 'Rendering and generation never write data.' );
	$_POST = $valid; unset( $_POST['_fisar_event_schedule_note'] );
	Fisar_CDJ_Meta_Boxes::save_event( $id );
	$check( $note === get_post_meta( $id, '_fisar_event_schedule_note', true ), 'Older editors preserve the note.' );
	$_POST['_fisar_event_schedule_note'] = array( 'invalid' ); Fisar_CDJ_Meta_Boxes::save_event( $id );
	$check( $note === get_post_meta( $id, '_fisar_event_schedule_note', true ), 'Malformed values preserve the note.' );
	$_POST = $valid; $_POST['_fisar_event_schedule_note'] = ''; $_POST['fisar_cdj_meta_nonce'] = 'invalid';
	Fisar_CDJ_Meta_Boxes::save_event( $id );
	$check( $note === get_post_meta( $id, '_fisar_event_schedule_note', true ), 'A missing valid nonce cannot clear the note.' );
	$_POST = $valid; $_POST['_fisar_event_schedule_note'] = '';
	wp_set_current_user( 0 ); Fisar_CDJ_Meta_Boxes::save_event( $id );
	$check( $note === get_post_meta( $id, '_fisar_event_schedule_note', true ), 'Unauthorized saves cannot clear the note.' );
	wp_set_current_user( $admin ); Fisar_CDJ_Meta_Boxes::save_event( $id );
	$check( '' === get_post_meta( $id, '_fisar_event_schedule_note', true ), 'Explicitly empty notes are removed.' );
	$check( $before === get_post( $id, ARRAY_A ), 'Metadata saves preserve title, content, status, date and URL.' );
	$_POST = $valid; $_POST['_fisar_event_schedule_note'] = wp_slash( $note ); Fisar_CDJ_Meta_Boxes::save_event( $id );
	$_POST = array();
	$note_only = wp_insert_post( array( 'post_type' => 'fisar_evento', 'post_status' => 'publish', 'post_title' => 'Collaudo sola nota orari' ) );
	$created[] = $note_only;
	update_post_meta( $note_only, '_fisar_event_schedule_note', $note );
	$check( '' === get_post_meta( $note_only, '_fisar_event_start_time', true ), 'The note-only fixture has no structured time.' );
	$check( str_contains( Fisar_CDJ_Event_WhatsApp_Message::generate( get_post( $note_only ) )['message'], 'Banco d’assaggio aperto dalle 11:00' ), 'WhatsApp also exports notes without structured times.' );
	update_post_meta( $note_only, '_fisar_event_schedule_note', $bold_note );
	$check( str_contains( Fisar_CDJ_Event_WhatsApp_Message::generate( get_post( $note_only ) )['message'], '- *Votazioni*: *10:00–12:00*.' ), 'WhatsApp keeps bullet lines and its native bold markers.' );
	WP_CLI::success( 'Schedule notes: native saves, permissions, legacy editors, sanitization, optional times and WhatsApp passed.' );
	$keep = 'fixtures' === ( $args[0] ?? '' );
	if ( $keep ) { foreach ( $created as $fixture ) { WP_CLI::line( $fixture . ' ' . get_permalink( $fixture ) ); } }
} finally {
	$_POST = $request; wp_set_current_user( $user );
	if ( ! $keep ) { foreach ( $created as $fixture ) { wp_delete_post( $fixture, true ); } }
}
