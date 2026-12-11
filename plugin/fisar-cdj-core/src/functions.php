<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function fisar_cdj_today(): string {
	return current_datetime()->format( 'Y-m-d' );
}

function fisar_cdj_is_event_past( int|WP_Post $event ): bool {
	$event_id = $event instanceof WP_Post ? $event->ID : $event;
	$date = Fisar_CDJ_Event_Calendar::last_date( Fisar_CDJ_Event_Calendar::for_event( $event_id ) );

	return '' !== $date && $date < fisar_cdj_today();
}

/** Meeting data is independent of the event's actual venue and start time. */
function fisar_cdj_sanitize_event_meeting_value( mixed $value, string $field ): string {
	if ( ! is_string( $value ) ) {
		return '';
	}
	$value = trim( $value );
	if ( 'time' === $field ) {
		return preg_match( '/^(?:[01]\d|2[0-3]):[0-5]\d$/', $value ) ? $value : '';
	}
	if ( 'maps_url' === $field ) {
		return esc_url_raw( $value, array( 'http', 'https' ) );
	}
	if ( 'province' === $field ) {
		return strtoupper( substr( preg_replace( '/[^a-z]/i', '', $value ), 0, 2 ) );
	}
	return 'notes' === $field ? sanitize_textarea_field( $value ) : sanitize_text_field( $value );
}

/** Read-only public meeting details; online-only events never expose a meeting. */
function fisar_cdj_get_event_meeting( int $event_id ): array {
	$meeting = array_fill_keys( Fisar_CDJ_Post_Types::EVENT_MEETING_FIELDS, '' );
	if ( 'online' !== get_post_meta( $event_id, '_fisar_event_mode', true ) ) {
		foreach ( Fisar_CDJ_Post_Types::EVENT_MEETING_FIELDS as $field ) {
			$meeting[ $field ] = fisar_cdj_sanitize_event_meeting_value( get_post_meta( $event_id, '_fisar_event_meeting_' . $field, true ), $field );
		}
	}
	$meeting['city'] = fisar_cdj_format_city( $meeting['city'], $meeting['province'] );
	$meeting['has_location'] = (bool) ( $meeting['venue'] || $meeting['address'] || $meeting['city'] || $meeting['maps_url'] );
	$meeting['has_details'] = (bool) ( $meeting['time'] || $meeting['has_location'] || $meeting['notes'] );
	return $meeting;
}

/** Hidden unless explicitly enabled; editorial exports may ignore elapsed dates. */
function fisar_cdj_get_event_online_access( int $event_id, bool $ignore_elapsed_dates = false ): array {
	$hidden = array( 'platform' => '', 'url' => '' );
	$enabled = in_array( get_post_meta( $event_id, '_fisar_event_online_access_public', true ), array( true, 1, '1' ), true );
	if ( ! $enabled || ! in_array( get_post_meta( $event_id, '_fisar_event_mode', true ), array( 'online', 'hybrid' ), true ) ) {
		return $hidden;
	}
	return array(
		'platform' => (string) get_post_meta( $event_id, '_fisar_event_platform', true ),
		'url'      => ! $ignore_elapsed_dates && fisar_cdj_is_event_past( $event_id ) ? '' : esc_url_raw( (string) get_post_meta( $event_id, '_fisar_event_online_url', true ), array( 'http', 'https' ) ),
	);
}

function fisar_cdj_is_course_cancelled( int|WP_Post $course ): bool {
	$course_id = $course instanceof WP_Post ? $course->ID : $course;
	return in_array( get_post_meta( $course_id, '_fisar_course_cancelled', true ), array( true, 1, '1' ), true );
}

function fisar_cdj_is_course_active( int|WP_Post $course ): bool {
	$course_id = $course instanceof WP_Post ? $course->ID : $course;
	$end_date  = (string) get_post_meta( $course_id, '_fisar_course_end_date', true );

	return ! fisar_cdj_is_course_cancelled( $course_id ) && ! get_post_meta( $course_id, '_fisar_course_archived', true ) && '' !== $end_date && $end_date >= fisar_cdj_today();
}

/** A year is a separate fact, never a fabricated first or last day. */
function fisar_cdj_sanitize_course_archive_year( mixed $year ): string {
	return is_string( $year ) && preg_match( '/^(?:19|20)\d{2}$/', $year ) ? $year : '';
}

function fisar_cdj_get_course_archive_year( int $course_id ): string {
	return fisar_cdj_sanitize_course_archive_year( get_post_meta( $course_id, '_fisar_course_archive_year', true ) );
}

function fisar_cdj_get_course_type_label( int $course_id ): string {
	return match ( get_post_meta( $course_id, '_fisar_course_type', true ) ) {
		'introductory' => 'Minicorso di avvicinamento al vino',
		'thematic'     => 'Corso tematico',
		default        => 'Percorso Sommelier',
	};
}

/** Optional promotion deadline, validated independently of registration deadlines. */
function fisar_cdj_sanitize_course_offer_end_date( mixed $value ): string {
	if ( ! is_string( $value ) || ! preg_match( '/^(\d{4})-(\d{2})-(\d{2})$/', $value, $parts ) ) {
		return '';
	}
	return checkdate( (int) $parts[2], (int) $parts[3], (int) $parts[1] ) ? $value : '';
}

/** Read-only offer state: no scheduled writes, price calculation or booking changes. */
function fisar_cdj_get_course_offer( int $course_id ): array {
	$hidden = array( 'active' => false, 'end_date' => '' );
	$enabled = in_array( get_post_meta( $course_id, '_fisar_course_offer_enabled', true ), array( true, 1, '1' ), true );
	if ( ! $enabled || 'available' !== fisar_cdj_get_course_booking_status( $course_id ) ) {
		return $hidden;
	}
	$raw_date = get_post_meta( $course_id, '_fisar_course_offer_end_date', true );
	$end_date = fisar_cdj_sanitize_course_offer_end_date( $raw_date );
	if ( ( '' !== $raw_date && '' === $end_date ) || ( $end_date && $end_date < fisar_cdj_today() ) ) {
		return $hidden;
	}
	return array( 'active' => true, 'end_date' => $end_date );
}

/** Normalized locality parts, with no orphan province when the city is absent. */
function fisar_cdj_normalize_locality( string $city, string $province = '' ): array {
	$city = trim( sanitize_text_field( $city ) );
	$province = strtoupper( substr( preg_replace( '/[^a-z]/i', '', $province ), 0, 2 ) );
	return array( 'city' => $city, 'province' => '' === $city ? '' : $province );
}

/** Locality used in course identities and public card locations. */
function fisar_cdj_format_city( string $city, string $province = '' ): string {
	$locality = fisar_cdj_normalize_locality( $city, $province );
	return $locality['city'] . ( '' !== $locality['province'] ? ' (' . $locality['province'] . ')' : '' );
}

function fisar_cdj_sanitize_course_title_mode( mixed $value ): string {
	return 'automatic' === $value ? 'automatic' : 'custom';
}

function fisar_cdj_get_course_title_mode( int $course_id ): string {
	if ( metadata_exists( 'post', $course_id, '_fisar_course_title_mode' ) ) {
		return fisar_cdj_sanitize_course_title_mode( get_post_meta( $course_id, '_fisar_course_title_mode', true ) );
	}
	// No migration: standard courses get a structured card, not a database rewrite.
	if ( 'auto-draft' === get_post_status( $course_id ) || in_array( get_post_meta( $course_id, '_fisar_course_level', true ), array( '1', '2', '3' ), true ) ) {
		return 'automatic';
	}
	return 'custom';
}

function fisar_cdj_compose_course_title( string $level, string $city, string $province = '' ): string {
	$title = 'Corso Sommelier';
	if ( in_array( $level, array( '1', '2', '3' ), true ) ) {
		$title .= ' ' . $level . '° livello';
	}
	$locality = fisar_cdj_format_city( $city, $province );
	return $title . ( '' !== $locality ? ' – ' . $locality : '' );
}

function fisar_cdj_get_course_identity( int $course_id ): array {
	$level = (string) get_post_meta( $course_id, '_fisar_course_level', true );
	$city = (string) get_post_meta( $course_id, '_fisar_course_city', true );
	$province = (string) get_post_meta( $course_id, '_fisar_course_province', true );
	$locality = fisar_cdj_normalize_locality( $city, $province );
	$automatic = 'automatic' === fisar_cdj_get_course_title_mode( $course_id );
	return array(
		'automatic' => $automatic,
		'name'      => $automatic ? 'Corso Sommelier' : get_the_title( $course_id ),
		'level'     => in_array( $level, array( '1', '2', '3' ), true ) ? $level . '° livello' : '',
		'city'      => fisar_cdj_format_city( $city, $province ),
		'city_name' => $locality['city'],
		'province'  => $locality['province'],
		'title'     => $automatic ? fisar_cdj_compose_course_title( $level, $city, $province ) : get_the_title( $course_id ),
	);
}

function fisar_cdj_get_upcoming_events( int $limit = -1, int $page = 1, array $filters = array() ): WP_Query {
	return new WP_Query( Fisar_CDJ_Archive_Filters::event_query_args( array(
		'post_type' => Fisar_CDJ_Post_Types::EVENT,
		'post_status' => 'publish',
		'posts_per_page' => $limit,
		'paged' => max( 1, $page ),
	), $filters, 'upcoming' ) );
}

function fisar_cdj_get_past_events( int $limit = -1, int $page = 1, array $filters = array() ): WP_Query {
	return new WP_Query( Fisar_CDJ_Archive_Filters::event_query_args( array(
		'post_type' => Fisar_CDJ_Post_Types::EVENT,
		'post_status' => 'publish',
		'posts_per_page' => $limit,
		'paged' => max( 1, $page ),
	), $filters, 'past' ) );
}

function fisar_cdj_get_active_courses( int $limit = -1 ): WP_Query {
	return new WP_Query(
		array(
			'post_type'      => Fisar_CDJ_Post_Types::COURSE,
			'post_status'    => 'publish',
			'posts_per_page' => $limit,
			'fisar_cdj_active_courses' => true,
			'meta_key'       => '_fisar_course_start_date',
			'orderby'        => 'meta_value',
			'order'          => 'ASC',
			'meta_query'     => array(
				array( 'relation' => 'OR',
					array( 'key' => '_fisar_course_cancelled', 'compare' => 'NOT EXISTS' ),
					array( 'key' => '_fisar_course_cancelled', 'value' => '1', 'compare' => '!=' ),
				),
				array( 'relation' => 'OR',
					array( 'key' => '_fisar_course_archived', 'compare' => 'NOT EXISTS' ),
					array( 'key' => '_fisar_course_archived', 'value' => '1', 'compare' => '!=' ),
				),
				array(
					'key'     => '_fisar_course_end_date',
					'value'   => fisar_cdj_today(),
					'compare' => '>=',
					'type'    => 'DATE',
				),
			),
		)
	);
}

function fisar_cdj_get_past_courses( int $limit = -1, int $page = 1, array $filters = array() ): WP_Query {
	return new WP_Query(
		Fisar_CDJ_Course_Filters::query_args( array(
			'post_type'      => Fisar_CDJ_Post_Types::COURSE,
			'post_status'    => 'publish',
			'posts_per_page' => $limit,
			'fisar_cdj_course_archive' => true,
			'paged' => max( 1, $page ),
		), $filters )
	);
}

/** Promote future courses before LIMIT, reusing the existing start-date join. */
function fisar_cdj_active_courses_orderby( string $orderby, WP_Query $query ): string {
	if ( ! $query->get( 'fisar_cdj_active_courses' ) || Fisar_CDJ_Post_Types::COURSE !== $query->get( 'post_type' ) || 'none' === $query->get( 'orderby' ) ) {
		return $orderby;
	}
	global $wpdb;
	foreach ( $query->meta_query->get_clauses() as $clause ) {
		if ( '_fisar_course_start_date' === $clause['key'] ) {
			$start = $clause['alias'] . '.meta_value';
			return $wpdb->prepare( "CASE WHEN {$start} > %s THEN 0 ELSE 1 END ASC, {$start} ASC, {$wpdb->posts}.ID ASC", fisar_cdj_today() );
		}
	}
	return $orderby;
}
add_filter( 'posts_orderby', 'fisar_cdj_active_courses_orderby', 10, 2 );

/** Scoped ordering also includes courses whose exact start/end dates are unknown. */
function fisar_cdj_course_archive_orderby( string $orderby, WP_Query $query ): string {
	if ( ! $query->get( 'fisar_cdj_course_archive' ) || Fisar_CDJ_Post_Types::COURSE !== $query->get( 'post_type' ) || 'none' === $query->get( 'orderby' ) ) {
		return $orderby;
	}
	global $wpdb;
	$start = "(SELECT NULLIF(MAX(meta_value), '') FROM {$wpdb->postmeta} WHERE post_id = {$wpdb->posts}.ID AND meta_key = '_fisar_course_start_date')";
	$year  = "(SELECT CONCAT(NULLIF(MAX(meta_value), ''), '-00-00') FROM {$wpdb->postmeta} WHERE post_id = {$wpdb->posts}.ID AND meta_key = '_fisar_course_archive_year')";
	$end   = "(SELECT NULLIF(MAX(meta_value), '') FROM {$wpdb->postmeta} WHERE post_id = {$wpdb->posts}.ID AND meta_key = '_fisar_course_end_date')";
	return "COALESCE({$start}, {$year}, {$end}, LEFT({$wpdb->posts}.post_date, 10)) DESC, {$wpdb->posts}.ID DESC";
}
add_filter( 'posts_orderby', 'fisar_cdj_course_archive_orderby', 10, 2 );

function fisar_cdj_get_course_events( int $course_id ): WP_Query {
	return new WP_Query(
		Fisar_CDJ_Event_Calendar::query_args( array(
			'post_type'      => Fisar_CDJ_Post_Types::EVENT,
			'post_status'    => 'publish',
			'posts_per_page' => -1,
			'meta_query'     => array(
				array(
					'key'     => '_fisar_event_course_id',
					'value'   => $course_id,
					'compare' => '=',
					'type'    => 'NUMERIC',
				),
			),
		), 'all' )
	);
}

function fisar_cdj_get_course_calendar( int $course_id ): array {
	return Fisar_CDJ_Calendar_Importer::sanitize_rows( get_post_meta( $course_id, '_fisar_course_calendar', true ) );
}

/** Optional fee choices: ignore incomplete rows and never infer amounts or conditions. */
function fisar_cdj_sanitize_event_fee_options( mixed $options ): array {
	if ( ! is_array( $options ) ) {
		return array();
	}

	$clean_options = array();
	foreach ( $options as $option ) {
		if ( ! is_array( $option ) ) {
			continue;
		}
		$label  = is_string( $option['label'] ?? null ) ? sanitize_text_field( $option['label'] ) : '';
		$amount = is_string( $option['amount'] ?? null ) ? sanitize_text_field( $option['amount'] ) : '';
		$note   = is_string( $option['note'] ?? null ) ? sanitize_textarea_field( $option['note'] ) : '';
		if ( '' === $label || '' === $amount ) {
			continue;
		}
		$clean_options[] = array( 'label' => $label, 'amount' => $amount, 'note' => $note );
	}

	return $clean_options;
}

/** Keep legacy fees compatible while exposing optional, editorially defined choices. */
function fisar_cdj_get_event_fees( int $event_id ): array {
	$is_free = (bool) get_post_meta( $event_id, '_fisar_event_is_free', true );
	$note    = get_post_meta( $event_id, '_fisar_event_fee_note', true );
	$fees    = array(
		'free'      => $is_free,
		'member'    => $is_free ? '' : (string) get_post_meta( $event_id, '_fisar_event_member_price', true ),
		'member_label' => get_post_meta( $event_id, '_fisar_event_member_price_companions', true ) ? 'Soci FISAR e accompagnatori' : 'Soci FISAR',
		'nonmember' => $is_free ? '' : (string) get_post_meta( $event_id, '_fisar_event_non_member_price', true ),
		'options'   => $is_free ? array() : fisar_cdj_sanitize_event_fee_options( get_post_meta( $event_id, '_fisar_event_fee_options', true ) ),
		'note'      => ! $is_free && is_string( $note ) ? sanitize_textarea_field( $note ) : '',
	);
	$fees['has_fees'] = $is_free || '' !== $fees['member'] || '' !== $fees['nonmember'] || ! empty( $fees['options'] ) || '' !== $fees['note'];

	return $fees;
}

/** A strict date is inclusive in the site's timezone; invalid/missing dates never close bookings. */
function fisar_cdj_has_event_registration_deadline_passed( int $event_id ): bool {
	return (bool) get_post_meta( $event_id, '_fisar_event_registration_required', true ) && fisar_cdj_has_registration_deadline_passed( $event_id, 'event' );
}

function fisar_cdj_has_registration_deadline_passed( int $post_id, string $prefix ): bool {
	if ( ! in_array( $prefix, array( 'event', 'course' ), true ) || 'strict' !== get_post_meta( $post_id, "_fisar_{$prefix}_deadline_type", true ) ) {
		return false;
	}
	$deadline = (string) get_post_meta( $post_id, "_fisar_{$prefix}_deadline", true );
	$date     = DateTimeImmutable::createFromFormat( '!Y-m-d', $deadline, wp_timezone() );
	return $date && $date->format( 'Y-m-d' ) === $deadline && $deadline < fisar_cdj_today();
}

/** One enum prevents contradictory sold-out/waiting-list flags. */
function fisar_cdj_sanitize_event_booking_status( mixed $status ): string {
	return fisar_cdj_sanitize_booking_status( $status );
}

function fisar_cdj_sanitize_booking_status( mixed $status ): string {
	return in_array( $status, array( 'available', 'sold_out', 'waitlist' ), true ) ? $status : 'available';
}

/** A course remains active during lessons, independently of booking availability. */
function fisar_cdj_get_course_booking_status( int $course_id ): string {
	if ( fisar_cdj_is_course_cancelled( $course_id ) ) {
		return 'cancelled';
	}
	if ( ! fisar_cdj_is_course_active( $course_id ) ) {
		return 'concluded';
	}
	if ( fisar_cdj_has_registration_deadline_passed( $course_id, 'course' ) ) {
		return 'closed';
	}
	return fisar_cdj_sanitize_booking_status( get_post_meta( $course_id, '_fisar_course_booking_status', true ) );
}

function fisar_cdj_get_course_registration_details( int $course_id ): array {
	$status = fisar_cdj_get_course_booking_status( $course_id );
	$deadline = (string) get_post_meta( $course_id, '_fisar_course_deadline', true );
	$date = DateTimeImmutable::createFromFormat( '!Y-m-d', $deadline, wp_timezone() );
	$deadline = $date && $date->format( 'Y-m-d' ) === $deadline ? $deadline : '';
	return array(
		'status' => $status,
		'closed' => in_array( $status, array( 'closed', 'sold_out', 'concluded', 'cancelled' ), true ),
		'waiting_list' => 'waitlist' === $status,
		'status_notice' => match ( $status ) {
			'closed' => 'Iscrizioni chiuse',
			'sold_out' => 'Sold-out',
			'waitlist' => 'Sold-out — lista d’attesa',
			default => '',
		},
		'availability_notice' => match ( $status ) {
			'sold_out' => 'I posti disponibili sono esauriti.',
			'waitlist' => 'I posti disponibili sono esauriti. Puoi contattarci per chiedere di essere inserito in lista d’attesa. L’inserimento non garantisce la partecipazione al corso.',
			default => '',
		},
		'deadline' => $deadline,
		'deadline_notice' => 'available' === $status && $deadline && 'flexible' === get_post_meta( $course_id, '_fisar_course_deadline_type', true )
			? 'Dopo tale termine sarà comunque possibile contattarci per iscriversi, ma non potremo garantire la disponibilità.' : '',
		'limited_seats_notice' => 'available' === $status && get_post_meta( $course_id, '_fisar_course_limited_seats', true )
			? 'Ti consigliamo di contattarci prima che esauriscano.' : '',
	);
}

/** A strict expired deadline takes priority, except in editorial exports. */
function fisar_cdj_get_event_booking_status( int $event_id, bool $ignore_elapsed_dates = false ): string {
	if ( ! $ignore_elapsed_dates && fisar_cdj_has_event_registration_deadline_passed( $event_id ) ) {
		return 'closed';
	}
	if ( ! get_post_meta( $event_id, '_fisar_event_registration_required', true ) ) {
		return 'available';
	}
	return fisar_cdj_sanitize_event_booking_status( get_post_meta( $event_id, '_fisar_event_booking_status', true ) );
}

function fisar_cdj_is_event_registration_closed( int $event_id ): bool {
	return in_array( fisar_cdj_get_event_booking_status( $event_id ), array( 'closed', 'sold_out' ), true );
}

/** Registration data shared by summaries and booking panels. */
function fisar_cdj_get_event_registration_details( int $event_id, bool $ignore_elapsed_dates = false ): array {
	$is_free      = (bool) get_post_meta( $event_id, '_fisar_event_is_free', true );
	$is_required  = (bool) get_post_meta( $event_id, '_fisar_event_registration_required', true );
	$deadline     = (string) get_post_meta( $event_id, '_fisar_event_deadline', true );
	$deadline_type = (string) get_post_meta( $event_id, '_fisar_event_deadline_type', true );
	$status       = fisar_cdj_get_event_booking_status( $event_id, $ignore_elapsed_dates );
	$closed       = in_array( $status, array( 'closed', 'sold_out' ), true );
	$waiting_list = 'waitlist' === $status;
	$status_notice = match ( $status ) {
		'closed'   => 'Iscrizioni chiuse',
		'sold_out' => 'Sold-out',
		'waitlist' => 'Sold-out — lista d’attesa',
		default   => '',
	};
	$lines        = array();
	$open_participation_notice = '';

	if ( 'all' === get_post_meta( $event_id, '_fisar_event_participation', true ) ) {
		$lines[] = 'La partecipazione è aperta a tutti, anche a chi non è socio FISAR.';
	}

	if ( $is_free && $is_required ) {
		$lines[] = 'INGRESSO GRATUITO, PRENOTAZIONE OBBLIGATORIA';
	} elseif ( $is_free ) {
		$open_participation_notice = 'La partecipazione è libera, non è richiesta la prenotazione.';
		$lines[] = $open_participation_notice;
	}

	$timestamp = $deadline ? strtotime( $deadline ) : false;
	return array(
		'status'          => $status,
		'status_notice'   => $status_notice,
		'waiting_list'    => $waiting_list,
		'availability_notice' => match ( $status ) {
			'sold_out' => 'I posti disponibili sono esauriti.',
			'waitlist' => 'I posti disponibili sono esauriti. Puoi contattarci per chiedere di essere inserito in lista d’attesa. L’inserimento non garantisce la partecipazione all’evento.',
			default   => '',
		},
		'closed'          => $closed,
		'closed_notice'   => $closed ? $status_notice : '',
		'lines'           => $closed || $waiting_list ? array() : $lines,
		'open_participation_notice' => $open_participation_notice,
		'limited_seats_notice' => ! $closed && ! $waiting_list && get_post_meta( $event_id, '_fisar_event_limited_seats', true )
			? 'Ti consigliamo di prenotare prima che esauriscano.' : '',
		'deadline'        => false !== $timestamp ? $deadline : '',
		'deadline_label'  => false !== $timestamp ? wp_date( 'j F Y', $timestamp ) : '',
		'deadline_notice' => ! $closed && ! $waiting_list && false !== $timestamp && 'flexible' === $deadline_type
			? 'Dopo tale termine sarà comunque possibile contattarci per iscriversi, ma non potremo garantire la disponibilità.' : '',
	);
}

/** Preserve the original text API for callers that do not need structured data. */
function fisar_cdj_get_event_registration_copy( int $event_id ): array {
	$details = fisar_cdj_get_event_registration_details( $event_id );
	if ( $details['closed'] ) {
		return array( $details['closed_notice'] );
	}
	$lines   = $details['lines'];
	if ( $details['waiting_list'] ) {
		$lines = array( $details['status_notice'], $details['availability_notice'] );
	}
	if ( $details['deadline'] ) {
		$lines[] = sprintf( $details['waiting_list'] ? 'Richieste di lista d’attesa entro il %s.' : 'Prenotazioni entro il %s.', $details['deadline_label'] );
		if ( $details['deadline_notice'] ) {
			$lines[] = $details['deadline_notice'];
		}
	}
	return $lines;
}

/**
 * Keep a readable contact even when an international chat link cannot be built.
 * National numbers use a default country code only when the caller supplies it.
 */
function fisar_cdj_get_whatsapp_contact( string $value, string $default_country_code = '' ): array {
	$reference = trim( $value );
	$parts     = wp_parse_url( $reference );
	$host      = strtolower( $parts['host'] ?? '' );

	// Older URL inputs may have stored a national number as http://3351234567.
	if ( preg_match( '/^[0-9]{7,15}$/', $host ) && empty( $parts['query'] ) && empty( $parts['fragment'] ) && in_array( $parts['path'] ?? '', array( '', '/' ), true ) ) {
		$reference = $host;
	}

	if ( preg_match( '/^\+?[0-9\s().-]+$/', $reference ) ) {
		$number        = preg_replace( '/[^0-9]/', '', $reference );
		$international = str_starts_with( $reference, '+' ) || str_starts_with( $number, '00' );
		if ( str_starts_with( $number, '00' ) ) {
			$number = substr( $number, 2 );
		}
		if ( ! $international && preg_match( '/^[1-9][0-9]{0,2}$/', $default_country_code ) && preg_match( '/^[0-9]{7,13}$/', $number ) ) {
			$number        = $default_country_code . $number;
			$international = true;
		}
		return array(
			'reference' => $reference,
			'url'       => $international && preg_match( '/^[1-9][0-9]{6,14}$/', $number ) ? 'https://wa.me/' . $number : '',
		);
	}

	if ( 'wa.me' === $host && preg_match( '#^/([1-9][0-9]{6,14})/?$#', $parts['path'] ?? '', $matches ) ) {
		$reference = '+' . $matches[1];
	} elseif ( in_array( $host, array( 'api.whatsapp.com', 'web.whatsapp.com', 'whatsapp.com', 'www.whatsapp.com' ), true ) && '/send' === ( $parts['path'] ?? '' ) ) {
		parse_str( $parts['query'] ?? '', $query );
		$number = is_string( $query['phone'] ?? null ) ? ltrim( trim( $query['phone'] ), '+' ) : '';
		if ( preg_match( '/^[1-9][0-9]{6,14}$/', $number ) ) {
			$reference = '+' . $number;
		}
	}

	return array( 'reference' => $reference, 'url' => esc_url_raw( $value, array( 'http', 'https' ) ) );
}

/** Ordered WhatsApp contacts; a name alone is not a usable booking destination. */
function fisar_cdj_sanitize_event_whatsapp_contacts( mixed $contacts ): array {
	return fisar_cdj_sanitize_whatsapp_contacts( $contacts );
}

function fisar_cdj_sanitize_whatsapp_contacts( mixed $contacts ): array {
	if ( ! is_array( $contacts ) ) {
		return array();
	}
	$clean = array();
	foreach ( $contacts as $contact ) {
		if ( ! is_array( $contact ) || ! is_string( $contact['value'] ?? null ) ) {
			continue;
		}
		$raw_value = trim( $contact['value'] );
		$value = preg_match( '#^https?://#i', $raw_value )
			? esc_url_raw( $raw_value, array( 'http', 'https' ) ) : sanitize_text_field( $raw_value );
		if ( '' === $value ) {
			continue;
		}
		$clean[] = array(
			'name'  => is_string( $contact['name'] ?? null ) ? sanitize_text_field( $contact['name'] ) : '',
			'value' => $value,
		);
	}
	return $clean;
}

/** Read legacy contacts without writing; an explicitly empty new list stays empty. */
function fisar_cdj_get_event_whatsapp_contacts( int $event_id ): array {
	return fisar_cdj_get_registration_whatsapp_contacts( $event_id, 'event' );
}

function fisar_cdj_get_registration_whatsapp_contacts( int $post_id, string $prefix ): array {
	if ( ! in_array( $prefix, array( 'event', 'course' ), true ) ) {
		return array();
	}
	if ( metadata_exists( 'post', $post_id, "_fisar_{$prefix}_whatsapp_contacts" ) ) {
		return fisar_cdj_sanitize_whatsapp_contacts( get_post_meta( $post_id, "_fisar_{$prefix}_whatsapp_contacts", true ) );
	}
	return fisar_cdj_sanitize_whatsapp_contacts( array(
		array( 'name' => '', 'value' => get_post_meta( $post_id, "_fisar_{$prefix}_whatsapp", true ) ),
	) );
}

/** The elapsed-date override is event-only and reserved for editorial exports. */
function fisar_cdj_get_registration_channels( int $post_id, string $prefix, bool $ignore_elapsed_dates = false ): array {
	if ( 'event' === $prefix && in_array( fisar_cdj_get_event_booking_status( $post_id, $ignore_elapsed_dates ), array( 'closed', 'sold_out' ), true ) ) {
		return array();
	}
	if ( 'course' === $prefix && in_array( fisar_cdj_get_course_booking_status( $post_id ), array( 'closed', 'sold_out', 'concluded', 'cancelled' ), true ) ) {
		return array();
	}
	$definitions = array(
		'whatsapp'     => array( 'label' => 'Prenota su WhatsApp', 'reference_label' => 'WhatsApp', 'type' => 'url' ),
		'email'        => array( 'label' => 'Scrivi una email', 'reference_label' => 'Email', 'type' => 'email' ),
		'phone'        => array( 'label' => 'Chiama per informazioni', 'reference_label' => 'Telefono', 'type' => 'phone' ),
		'form_url'     => array( 'label' => 'Compila il modulo di iscrizione', 'reference_label' => 'Modulo online', 'type' => 'url' ),
		'other_channel'=> array( 'label' => 'Altro canale di iscrizione', 'reference_label' => 'Altro canale', 'type' => 'text' ),
	);
	if ( in_array( $prefix, array( 'event', 'course' ), true ) ) {
		$definitions['whatsapp']['label'] = 'course' === $prefix ? 'Contattaci via WhatsApp' : 'Prenota via WhatsApp';
		$definitions['email']['label']    = 'course' === $prefix ? 'Contattaci via mail' : 'Prenota via mail';
		if ( 'course' === $prefix ) {
			$definitions['form_url']['label'] = 'Apri il modulo';
			$definitions['other_channel']['label'] = 'Altro contatto';
		}
		$status = 'course' === $prefix ? fisar_cdj_get_course_booking_status( $post_id ) : fisar_cdj_get_event_booking_status( $post_id, $ignore_elapsed_dates );
		if ( 'waitlist' === $status ) {
			$definitions['whatsapp']['label'] = 'Lista d’attesa via WhatsApp';
			$definitions['email']['label'] = 'Lista d’attesa via mail';
			$definitions['phone']['label'] = 'Chiama per la lista d’attesa';
			$definitions['form_url']['label'] = 'Richiedi la lista d’attesa';
			$definitions['other_channel']['label'] = 'Altro contatto per la lista d’attesa';
		}
	}
	$channels = array();

	foreach ( $definitions as $suffix => $definition ) {
		if ( in_array( $prefix, array( 'event', 'course' ), true ) && 'whatsapp' === $suffix ) {
			foreach ( fisar_cdj_get_registration_whatsapp_contacts( $post_id, $prefix ) as $entry ) {
				$contact = fisar_cdj_get_whatsapp_contact( $entry['value'], '39' );
				$channels[] = array(
					'label'           => $definition['label'],
					'value'           => $entry['value'],
					'url'             => $contact['url'],
					'reference_label' => $definition['reference_label'],
					'reference'       => $contact['reference'],
					'name'            => $entry['name'],
				);
			}
			continue;
		}
		$value = trim( (string) get_post_meta( $post_id, "_fisar_{$prefix}_{$suffix}", true ) );
		if ( '' === $value ) {
			continue;
		}

		$url       = '';
		$reference = $value;
		if ( 'whatsapp' === $suffix ) {
			$contact   = fisar_cdj_get_whatsapp_contact( $value );
			$url       = $contact['url'];
			$reference = $contact['reference'];
		} elseif ( 'email' === $definition['type'] ) {
			$url = 'mailto:' . sanitize_email( $value );
		} elseif ( 'phone' === $definition['type'] ) {
			$url = 'tel:' . preg_replace( '/[^0-9+]/', '', $value );
		} elseif ( 'url' === $definition['type'] ) {
			$url = esc_url_raw( $value );
		}

		$channels[] = array(
			'label'           => $definition['label'],
			'value'           => $value,
			'url'             => $url,
			'reference_label' => $definition['reference_label'],
			'reference'       => $reference,
		);
	}

	return $channels;
}

/**
 * Restituisce la configurazione pubblica del modulo newsletter Mailchimp.
 *
 * Gli identificativi del form non sono credenziali: servono esclusivamente a
 * indirizzare l'iscrizione verso l'Audience corretta. Nessuna API key viene
 * esposta o richiesta dal frontend.
 */
function fisar_cdj_get_newsletter_signup_config(): array {
	$config = array(
		'action'         => 'https://fisarcastellidijesi.us18.list-manage.com/subscribe/post?u=5a46e5d06783143549e3d9323&id=d1d5b0068e&f_id=00beade6f0',
		'honeypot_name' => 'b_5a46e5d06783143549e3d9323_d1d5b0068e',
	);

	/**
	 * Permette di sostituire la configurazione senza modificare il tema.
	 *
	 * @param array{action:string,honeypot_name:string} $config Configurazione del form.
	 */
	return apply_filters( 'fisar_cdj_newsletter_signup_config', $config );
}

/**
 * Dati associativi e recapiti ufficiali condivisi da footer e pagina Contatti.
 */
function fisar_cdj_get_delegation_details(): array {
	return array(
		'name'           => 'Delegazione F.I.S.A.R. Federazione Italiana Sommelier Albergatori Ristoratori Castelli di Jesi A.P.S.',
		'short_name'     => 'Delegazione F.I.S.A.R. Castelli di Jesi A.P.S.',
		'street'         => 'Via dei Faggi, 9',
		'locality'       => '60019 Montemarciano (AN)',
		'tax_code'       => '92024530427',
		'vat_number'     => '02460560424',
		'sdi_code'       => 'M5UXCR1',
		'runts_number'   => '147380',
		'emails'         => array( 'info@fisarcastellidijesi.it', 'jesi@fisar.com' ),
		'delegate_name'  => 'Corrado De Michelis',
		'delegate_phone' => '3388510934',
		'services_name'  => 'Nicola Merli',
		'services_email' => 'servizi@fisarcastellidijesi.it',
	);
}

/** Destinazione del link breve pubblico, indipendente dal tema e dal menu. */
function fisar_cdj_get_whatsapp_group_url(): string {
	return 'https://chat.whatsapp.com/BYeE6Jg3LcYDvnmkr1X1xY';
}

/** Destinazioni fisse dei link brevi; Newsletter richiede una pagina pubblicata. */
function fisar_cdj_get_follow_redirects(): array {
	$redirects = array(
		'whatsapp'  => fisar_cdj_get_whatsapp_group_url(),
		'facebook'  => 'https://www.facebook.com/FISAR.Castelli.di.Jesi',
		'instagram' => 'https://www.instagram.com/fisarcastellidijesi/',
	);
	$follow_page = get_page_by_path( 'seguici' );
	if ( $follow_page && 'publish' === $follow_page->post_status ) {
		$redirects['newsletter'] = get_permalink( $follow_page ) . '#newsletter-page';
	}
	return $redirects;
}

/** Link brevi dei canali e dei documenti pubblici della delegazione. */
function fisar_cdj_get_short_link_redirects(): array {
	return array_merge(
		fisar_cdj_get_follow_redirects(),
		array( 'statuto' => 'https://drive.google.com/file/d/167hX1txyjUhg5AZmzwZNbrrHG8odwr1D/view?usp=sharing' )
	);
}

/**
 * Link brevi condivisibili: niente pagine vuote, parametri di destinazione o cache.
 */
function fisar_cdj_redirect_short_links(): void {
	if ( is_admin() || ! is_404() ) {
		return;
	}

	$request_method = isset( $_SERVER['REQUEST_METHOD'] ) ? strtoupper( sanitize_text_field( wp_unslash( $_SERVER['REQUEST_METHOD'] ) ) ) : '';
	if ( ! in_array( $request_method, array( 'GET', 'HEAD' ), true ) ) {
		return;
	}

	$request_uri  = isset( $_SERVER['REQUEST_URI'] ) ? esc_url_raw( wp_unslash( $_SERVER['REQUEST_URI'] ) ) : '';
	$request_path = (string) wp_parse_url( $request_uri, PHP_URL_PATH );
	foreach ( fisar_cdj_get_short_link_redirects() as $slug => $destination ) {
		$short_path = (string) wp_parse_url( home_url( '/' . $slug . '/' ), PHP_URL_PATH );
		if ( untrailingslashit( $request_path ) !== untrailingslashit( $short_path ) ) {
			continue;
		}
		nocache_headers();
		if ( wp_redirect( $destination, 302, 'FISAR Castelli di Jesi' ) ) {
			exit;
		}
		return;
	}
}
add_action( 'template_redirect', 'fisar_cdj_redirect_short_links', 0 );

/**
 * Conserva i collegamenti alle pagine native rinominate.
 */
function fisar_cdj_redirect_legacy_pages(): void {
	if ( is_admin() || ! is_404() ) {
		return;
	}

	$request_method = isset( $_SERVER['REQUEST_METHOD'] ) ? strtoupper( sanitize_text_field( wp_unslash( $_SERVER['REQUEST_METHOD'] ) ) ) : '';
	if ( ! in_array( $request_method, array( 'GET', 'HEAD' ), true ) ) {
		return;
	}

	$request_uri  = isset( $_SERVER['REQUEST_URI'] ) ? esc_url_raw( wp_unslash( $_SERVER['REQUEST_URI'] ) ) : '';
	$request_path = (string) wp_parse_url( $request_uri, PHP_URL_PATH );
	$redirects = array( 'resta-aggiornato' => 'seguici', 'chi-siamo' => 'la-nostra-delegazione', 'cookie-policy' => 'privacy-policy' );
	foreach ( $redirects as $legacy_slug => $current_slug ) {
		$legacy_path = (string) wp_parse_url( home_url( '/' . $legacy_slug . '/' ), PHP_URL_PATH );
		if ( untrailingslashit( $request_path ) !== untrailingslashit( $legacy_path ) ) {
			continue;
		}
		$page = 'cookie-policy' === $legacy_slug ? get_post( (int) get_option( 'wp_page_for_privacy_policy' ) ) : get_page_by_path( $current_slug );
		if ( $page && 'publish' === $page->post_status ) {
			$destination = get_permalink( $page ) . ( 'cookie-policy' === $legacy_slug ? '#navigazione-e-cookie' : '' );
			wp_safe_redirect( $destination, 301, 'FISAR Castelli di Jesi' );
			exit;
		}
	}
}
add_action( 'template_redirect', 'fisar_cdj_redirect_legacy_pages', 1 );
