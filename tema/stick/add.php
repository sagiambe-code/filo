

/**
 * Pulsante fisso «Scrivi alla bottega» sul telefono: compare dopo l'apertura
 * e sparisce vicino al modulo e al piè di pagina. Non c'è nella pagina Contatti.
 */
function filo_pulsante_fisso() {
	if ( is_admin() || is_page( 'contatti' ) || is_404() ) {
		return;
	}
	$href = is_front_page() ? '#scrivimi' : home_url( '/contatti/' );
	echo '<div class="stick" data-stick><a href="' . esc_url( $href ) . '">' . esc_html__( 'Scrivi alla bottega', 'filo' ) . ' <span aria-hidden="true">&rarr;</span></a></div>' . "\n";
}
add_action( 'wp_footer', 'filo_pulsante_fisso', 5 );
