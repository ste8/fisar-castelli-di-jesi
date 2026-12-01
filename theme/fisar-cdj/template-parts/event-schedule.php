<?php
/**
 * One shared presentation of event times for the summary and practical details.
 * Missing optional times are omitted by the calling template.
 */
$schedule = $args['schedule'] ?? array();
$note = trim( $args['note'] ?? '' );
$format_note = static function ( string $text ): string {
	$escaped = esc_html( $text );
	return preg_replace( '/(?<!\*)\*([^*\r\n]+)\*(?!\*)/u', '<strong>$1</strong>', $escaped ) ?? $escaped;
};
$note_items = array();
foreach ( preg_split( '/\R/u', $note ) as $line ) {
	if ( '' === trim( $line ) ) { continue; }
	if ( ! preg_match( '/^\s*[-•]\s+(.+)$/u', $line, $matches ) ) {
		$note_items = array();
		break;
	}
	$note_items[] = trim( $matches[1] );
}
?>
<div class="event-schedule-block">
	<?php if ( $schedule ) : ?>
		<div class="event-schedule">
			<?php foreach ( $schedule as $label => $time ) : ?>
				<div class="event-schedule__item">
					<span class="event-schedule__label"><?php echo esc_html( $label ); ?></span>
					<time class="event-schedule__time" datetime="<?php echo esc_attr( $time ); ?>"><?php echo esc_html( $time ); ?></time>
				</div>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>
	<?php if ( $note_items ) : ?>
		<ul class="event-schedule__note event-schedule__note--list">
			<?php foreach ( $note_items as $item ) : ?><li><?php echo $format_note( $item ); ?></li><?php endforeach; ?>
		</ul>
	<?php elseif ( '' !== $note ) : ?>
		<p class="event-schedule__note"><?php echo $format_note( $note ); ?></p>
	<?php endif; ?>
</div>
