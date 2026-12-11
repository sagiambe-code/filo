<?php
/**
 * Home page: apertura, indice, ultimi scritti, fotografie, contatti.
 *
 * Nel titolo grande (Personalizza › Home — Quaderno) le parole tra *asterischi*
 * vengono evidenziate in giallo.
 *
 * @package Quaderno
 */

get_header();

$quaderno_hero_title = get_theme_mod( 'quaderno_hero_title', __( "Un blog\no un quaderno.", 'quaderno' ) );
$quaderno_hero_text  = get_theme_mod( 'quaderno_hero_text', __( 'Con parole e fotografie, tra mari e monti. Dalla punta occidentale della Sicilia, dove si toccano con gli occhi le Egadi.', 'quaderno' ) );
$quaderno_hero_image = get_theme_mod( 'quaderno_hero_image' );
$quaderno_hero_cap   = get_theme_mod( 'quaderno_hero_caption' );
$quaderno_blog_url   = get_option( 'page_for_posts' ) ? get_permalink( get_option( 'page_for_posts' ) ) : home_url( '/' );
$quaderno_index      = quaderno_index_items( 'home-index' );
if ( ! $quaderno_index ) {
	$quaderno_index = quaderno_index_items( 'primary' );
}
$quaderno_contacts = has_nav_menu( 'home-contact' ) ? quaderno_index_items( 'home-contact' ) : array();

// Titolo: testo sicuro, a capo rispettati, *parole* evidenziate.
$quaderno_title_html = nl2br( esc_html( wptexturize( $quaderno_hero_title ) ) );
$quaderno_title_html = preg_replace( '/\*([^*]+)\*/u', '<span class="hl">$1</span>', $quaderno_title_html );

// Fotografie: la prima foto di ogni galleria; altrimenti le immagini della pagina.
$quaderno_photos = array();
$quaderno_photos_page = get_pages(
	array(
		'meta_key'   => '_wp_page_template', // phpcs:ignore WordPress.DB.SlowDBQuery
		'meta_value' => 'template-fotografie.php', // phpcs:ignore WordPress.DB.SlowDBQuery
		'number'     => 1,
	)
);
foreach ( quaderno_photo_galleries() as $quaderno_gal ) {
	$quaderno_photos[] = array( 'id' => $quaderno_gal['ids'][0], 'url' => $quaderno_gal['url'], 'label' => $quaderno_gal['title'] );
}
$quaderno_photos = array_slice( $quaderno_photos, 0, 4 );
if ( ! $quaderno_photos_page && get_page_by_path( 'fotografie' ) ) {
	$quaderno_photos_page = array( get_page_by_path( 'fotografie' ) );
}
if ( ! $quaderno_photos && $quaderno_photos_page ) {
	// Prima le immagini messe nel testo della pagina (con il loro link), poi quelle allegate.
	$quaderno_content = get_post_field( 'post_content', $quaderno_photos_page[0]->ID );
	if ( preg_match_all( '/(?:<a[^>]+href="([^"]+)"[^>]*>\s*)?<img[^>]+wp-image-(\d+)/', $quaderno_content, $quaderno_m, PREG_SET_ORDER ) ) {
		foreach ( array_slice( $quaderno_m, 0, 4 ) as $quaderno_hit ) {
			$quaderno_link = ! empty( $quaderno_hit[1] ) ? $quaderno_hit[1] : '';
			$quaderno_pid  = $quaderno_link ? url_to_postid( $quaderno_link ) : 0;
			$quaderno_photos[] = array(
				'id'    => (int) $quaderno_hit[2],
				'url'   => $quaderno_link,
				'label' => $quaderno_pid ? get_the_title( $quaderno_pid ) : wp_get_attachment_caption( (int) $quaderno_hit[2] ),
			);
		}
	}
	if ( ! $quaderno_photos ) {
		foreach ( array_slice( get_attached_media( 'image', $quaderno_photos_page[0]->ID ), 0, 4 ) as $quaderno_att ) {
			$quaderno_photos[] = array(
				'id'    => $quaderno_att->ID,
				'url'   => '',
				'label' => wp_get_attachment_caption( $quaderno_att->ID ) ? wp_get_attachment_caption( $quaderno_att->ID ) : get_the_title( $quaderno_att ),
			);
		}
	}
}
?>

<div class="wrap">

	<section class="hero">
		<div class="hero__body">
			<h1 class="hero__title"><?php echo $quaderno_title_html; // phpcs:ignore WordPress.Security.EscapeOutput -- escapato sopra. ?></h1>
			<?php if ( $quaderno_hero_text ) : ?>
				<p class="hero__text"><?php echo esc_html( wptexturize( $quaderno_hero_text ) ); ?></p>
			<?php endif; ?>
		</div>
		<?php if ( $quaderno_hero_image ) : ?>
			<figure class="photo-frame hero__photo">
				<img src="<?php echo esc_url( $quaderno_hero_image ); ?>" alt="<?php echo esc_attr( $quaderno_hero_cap ); ?>">
				<?php if ( $quaderno_hero_cap ) : ?>
					<figcaption><?php echo esc_html( $quaderno_hero_cap ); ?></figcaption>
				<?php endif; ?>
			</figure>
		<?php endif; ?>
	</section>

	<?php if ( $quaderno_index ) : ?>
		<section class="home-sec toc" aria-labelledby="indice">
			<h2 id="indice" class="meta toc__label"><?php esc_html_e( 'Indice', 'quaderno' ); ?></h2>
			<ol class="toc__list">
				<?php foreach ( $quaderno_index as $quaderno_i => $quaderno_item ) : ?>
					<li>
						<a class="toc__row" href="<?php echo esc_url( $quaderno_item['url'] ); ?>">
							<span class="toc__name"><span class="hover-hl"><?php echo esc_html( $quaderno_item['name'] ); ?></span></span>
							<?php if ( '' !== $quaderno_item['line'] ) : ?>
								<span class="toc__line"><?php echo esc_html( $quaderno_item['line'] ); ?></span>
							<?php endif; ?>
							<span class="toc__lead" aria-hidden="true"></span>
							<span class="toc__n"><?php echo esc_html( str_pad( (string) ( $quaderno_i + 1 ), 2, '0', STR_PAD_LEFT ) ); ?></span>
						</a>
					</li>
				<?php endforeach; ?>
			</ol>
		</section>
	<?php endif; ?>

	<?php
	$quaderno_recent = new WP_Query(
		array(
			'post_type'           => 'post',
			'posts_per_page'      => 4,
			'ignore_sticky_posts' => true,
			'no_found_rows'       => true,
		)
	);
	?>

	<?php if ( $quaderno_recent->have_posts() ) : ?>
		<section class="home-sec recent" aria-labelledby="scritti">
			<div class="home-sec__head">
				<h2 id="scritti" class="meta" style="margin:0"><?php esc_html_e( 'Ultimi scritti', 'quaderno' ); ?></h2>
				<a class="link-mono" href="<?php echo esc_url( $quaderno_blog_url ); ?>"><?php esc_html_e( 'Tutti gli scritti →', 'quaderno' ); ?></a>
			</div>
			<?php $quaderno_n = 0; ?>
			<?php while ( $quaderno_recent->have_posts() ) : $quaderno_recent->the_post(); $quaderno_n++; ?>
				<?php if ( 1 === $quaderno_n ) : ?>
					<article <?php post_class( 'lead-post' ); ?>>
						<?php if ( has_post_thumbnail() ) : ?>
							<figure class="lead-post__img"><a href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true"><?php the_post_thumbnail( 'quaderno-wide' ); ?></a></figure>
						<?php endif; ?>
						<div class="lead-post__body">
							<p class="meta lead-post__meta">
								<?php
								$quaderno_cat = get_the_category();
								$quaderno_min = quaderno_reading_time();
								echo esc_html( get_the_date( 'j F Y' ) );
								if ( $quaderno_cat ) {
									echo ' · ' . esc_html( $quaderno_cat[0]->name );
								}
								/* translators: %d: minuti */
								echo ' · ' . esc_html( sprintf( _n( '%d minuto', '%d minuti', $quaderno_min, 'quaderno' ), $quaderno_min ) );
								?>
							</p>
							<h3 class="lead-post__title"><a href="<?php the_permalink(); ?>"><span class="hl"><?php the_title(); ?></span></a></h3>
							<p class="lead-post__excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 40, '…' ) ); ?></p>
							<?php if ( get_the_author() ) : ?>
								<p class="lead-post__by"><?php echo esc_html( sprintf( /* translators: %s: autore */ __( 'di %s', 'quaderno' ), get_the_author() ) ); ?></p>
							<?php endif; ?>
						</div>
					</article>
					<div class="more-posts">
				<?php else : ?>
						<article <?php post_class( 'more-post' ); ?>>
							<p class="meta more-post__date"><?php echo esc_html( get_the_date( 'j F Y' ) ); ?></p>
							<h3 class="more-post__title"><a href="<?php the_permalink(); ?>"><span class="hover-hl"><?php the_title(); ?></span></a></h3>
							<p class="more-post__excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 22, '…' ) ); ?></p>
						</article>
				<?php endif; ?>
			<?php endwhile; ?>
					</div>
		</section>
		<?php wp_reset_postdata(); ?>
	<?php endif; ?>

	<section class="filo-band reveal" aria-labelledby="bottega">
		<svg class="filo-band__thread" aria-hidden="true" focusable="false"><path pathLength="1"></path></svg>
		<div class="filo-band__body">
		<p class="meta filo-band__kicker"><?php esc_html_e( 'Nel frattempo', 'quaderno' ); ?></p>
		<h2 id="bottega" class="filo-band__title"><?php esc_html_e( 'Ho aperto', 'quaderno' ); ?> <span class="hl filo-band__mark"><?php esc_html_e( 'una bottega.', 'quaderno' ); ?></span></h2>
		<p class="filo-band__text"><?php esc_html_e( 'Si chiama', 'quaderno' ); ?> <span class="filo-band__word">Filo</span><?php esc_html_e( ', costruisce siti a mano per professionisti e piccole attività, con le parole giuste e la scheda Google in ordine. Anche questo l’ha fatto lei.', 'quaderno' ); ?></p>
		<a class="filo-logo" href="https://www.filobottega.it/" aria-label="Filo, bottega creativa">
			<span class="filo-logo__word" aria-hidden="true">F<svg class="filo-logo__bulb" viewBox="0 0 24 74"><path class="glass" d="M12 0 C 20 0 24 7 24 15 C 24 23 19 28 17.5 33 L 17.5 38 L 6.5 38 L 6.5 33 C 5 28 0 23 0 15 C 0 7 4 0 12 0 Z"></path><path class="shine" d="M6 13 C 6 8.5 8 5.5 11 4.5"></path><rect class="sock" x="6.5" y="39.5" width="11" height="34.5"></rect><rect class="ring" x="6.5" y="44" width="11" height="1.6"></rect><rect class="ring" x="6.5" y="49" width="11" height="1.6"></rect><rect class="ring" x="6.5" y="54" width="11" height="1.6"></rect></svg><span class="filo-logo__l">l</span>o</span>
			<span class="filo-logo__sub meta" aria-hidden="true"><?php esc_html_e( 'Bottega creativa', 'quaderno' ); ?></span>
		</a>
		<a class="filo-band__link link-mono" href="https://www.filobottega.it/"><?php esc_html_e( 'Entra in bottega →', 'quaderno' ); ?></a>
		</div>
	</section>

	<?php if ( $quaderno_photos ) : ?>
		<section class="home-sec" aria-labelledby="foto">
			<div class="home-sec__head">
				<h2 id="foto" class="meta" style="margin:0"><?php esc_html_e( 'Fotografie', 'quaderno' ); ?></h2>
				<a class="link-mono" href="<?php echo esc_url( get_permalink( $quaderno_photos_page[0] ) ); ?>"><?php esc_html_e( 'Tutte le fotografie →', 'quaderno' ); ?></a>
			</div>
			<div class="photo-row">
				<?php $quaderno_p = 0; ?>
				<?php foreach ( $quaderno_photos as $quaderno_photo ) : $quaderno_p++; ?>
					<figure>
						<?php if ( $quaderno_photo['url'] ) : ?><a href="<?php echo esc_url( $quaderno_photo['url'] ); ?>"><?php endif; ?>
						<?php echo wp_get_attachment_image( $quaderno_photo['id'], 'medium_large', false, array( 'loading' => 'lazy', 'alt' => $quaderno_photo['label'] ) ); ?>
						<figcaption>
							<span class="meta"><?php echo esc_html( str_pad( (string) $quaderno_p, 2, '0', STR_PAD_LEFT ) ); ?></span>
							<span class="hover-hl"><?php echo esc_html( $quaderno_photo['label'] ); ?></span>
						</figcaption>
						<?php if ( $quaderno_photo['url'] ) : ?></a><?php endif; ?>
					</figure>
				<?php endforeach; ?>
			</div>
		</section>
	<?php endif; ?>


	<?php
	$quaderno_tele_page = get_page_by_path( 'telegrammi' );
	$quaderno_tele_url  = get_theme_mod( 'quaderno_newsletter_url' ) ? get_theme_mod( 'quaderno_newsletter_url' ) : ( $quaderno_tele_page ? get_permalink( $quaderno_tele_page ) : '' );
	$quaderno_mail_page = get_page_by_path( 'scrivimi' );
	$quaderno_form      = shortcode_exists( 'mc4wp_form' ) ? do_shortcode( '[mc4wp_form]' ) : '';
	?>
	<?php if ( $quaderno_tele_url || $quaderno_mail_page ) : ?>
		<section class="keep" aria-labelledby="contatto">
			<h2 id="contatto" class="meta keep__label"><?php esc_html_e( 'Restiamo in contatto', 'quaderno' ); ?></h2>
			<div class="keep__grid">
				<?php if ( $quaderno_tele_url ) : ?>
					<div class="keep-card keep-card--wire">
						<p class="keep-card__kicker meta"><?php esc_html_e( 'Telegramma · ogni sabato mattina', 'quaderno' ); ?></p>
						<p class="keep-card__name"><a href="<?php echo esc_url( $quaderno_tele_url ); ?>"><span class="hover-hl"><?php esc_html_e( 'Telegrammi', 'quaderno' ); ?></span></a></p>
						<p class="keep-card__wire"><?php esc_html_e( 'Breve stop intima e garbata stop arriva il sabato stop', 'quaderno' ); ?></p>
						<?php if ( $quaderno_form && false !== strpos( $quaderno_form, '<form' ) ) : ?>
							<div class="keep-card__form"><?php echo $quaderno_form; // phpcs:ignore WordPress.Security.EscapeOutput -- modulo del plugin. ?></div>
						<?php else : ?>
							<a class="keep-card__go link-mono" href="<?php echo esc_url( $quaderno_tele_url ); ?>"><?php esc_html_e( 'Iscriviti stop →', 'quaderno' ); ?></a>
						<?php endif; ?>
					</div>
				<?php endif; ?>
				<?php if ( $quaderno_mail_page ) : ?>
					<a class="keep-card keep-card--letter" href="<?php echo esc_url( get_permalink( $quaderno_mail_page ) ); ?>">
						<p class="keep-card__kicker meta"><?php esc_html_e( 'Scrivimi', 'quaderno' ); ?></p>
						<p class="keep-card__name"><span class="hover-hl"><?php esc_html_e( 'Due righe', 'quaderno' ); ?></span></p>
						<span class="mini-tw" aria-hidden="true">
							<span class="mini-tw__paper"><span class="mini-tw__line"><?php esc_html_e( 'Caro Salvatore,', 'quaderno' ); ?></span><span class="mini-tw__caret"></span></span>
							<span class="mini-tw__roll"></span>
						</span>
						<span class="keep-card__go link-mono"><?php esc_html_e( 'Scrivi una lettera →', 'quaderno' ); ?></span>
					</a>
				<?php endif; ?>
			</div>
		</section>
	<?php endif; ?>

</div>

<?php
get_footer();
