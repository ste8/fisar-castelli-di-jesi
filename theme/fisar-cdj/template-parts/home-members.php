<?php
/** Membership destinations share the site's native pages and menu URLs. */
$membership_pages = array(
	'unisciti-a-noi' => array(
		'title' => 'Vantaggi e iscrizione',
		'text'  => 'Scopri cosa offre la tessera FISAR e come associarti alla Delegazione o rinnovare la tua adesione.',
		'link'  => 'Scopri i vantaggi e come iscriverti',
	),
	'convenzioni' => array(
		'title' => 'Convenzioni per i soci',
		'text'  => 'I locali associati FISAR in tutta Italia e gli accordi della Delegazione con le realtà del territorio.',
		'link'  => 'Scopri le convenzioni',
	),
);
$membership_cards = array();
foreach ( $membership_pages as $slug => $card ) {
	$page = get_page_by_path( $slug );
	if ( $page && is_post_publicly_viewable( $page ) && ! $page->post_password ) {
		$card['url'] = get_permalink( $page );
		$membership_cards[] = $card;
	}
}
if ( ! $membership_cards ) { return; }
?>
<section class="section home-members" aria-labelledby="home-members-title">
	<div class="container">
		<div class="section-heading section-heading--compact">
			<p class="eyebrow">La passione per il vino, insieme</p>
			<h2 id="home-members-title">Essere soci FISAR</h2>
			<p>Partecipare alla vita dell’associazione, incontrare altri appassionati e coltivare la propria curiosità: scopri le opportunità dedicate ai soci.</p>
		</div>
		<div class="home-members__grid">
			<?php foreach ( $membership_cards as $card ) : ?>
				<article class="home-members__card">
					<h3><?php echo esc_html( $card['title'] ); ?></h3>
					<p><?php echo esc_html( $card['text'] ); ?></p>
					<a class="text-link" href="<?php echo esc_url( $card['url'] ); ?>"><?php echo esc_html( $card['link'] ); ?> <span aria-hidden="true">→</span></a>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>
