<?php
/**
 * Pagina statica (Chi sono, Scrivimi…) — una colonna centrata.
 *
 * @package Quaderno
 */

get_header();
?>

<?php while ( have_posts() ) : the_post(); ?>

	<article id="post-<?php the_ID(); ?>" <?php post_class( 'page-single' ); ?>>

		<header class="page-single__head">
			<h1 class="page-title"><?php the_title(); ?></h1>
			<?php if ( has_excerpt() ) : ?>
				<p class="page-intro"><?php echo esc_html( get_the_excerpt() ); ?></p>
			<?php endif; ?>
		</header>

		<?php if ( has_post_thumbnail() ) : ?>
			<figure class="photo-frame photo-frame--tilt-b">
				<?php the_post_thumbnail( 'quaderno-card' ); ?>
				<?php $quaderno_cap = wp_get_attachment_caption( get_post_thumbnail_id() ); ?>
				<?php if ( $quaderno_cap ) : ?>
					<figcaption><?php echo esc_html( $quaderno_cap ); ?></figcaption>
				<?php endif; ?>
			</figure>
		<?php endif; ?>

		<?php if ( 'scrivimi' === get_post_field( 'post_name' ) ) { quaderno_typewriter(); } ?>

		<?php $quaderno_galleries = ( 'fotografie' === get_post_field( 'post_name' ) ) ? quaderno_photo_galleries() : array(); ?>
		<?php if ( $quaderno_galleries ) : ?>
			<div class="piles">
				<?php foreach ( $quaderno_galleries as $quaderno_g => $quaderno_gal ) : ?>
					<a class="pile reveal" href="<?php echo esc_url( $quaderno_gal['url'] ); ?>">
						<span class="pile__stack" aria-hidden="true">
							<?php foreach ( array_reverse( array_slice( $quaderno_gal['ids'], 0, 3 ) ) as $quaderno_id ) : ?>
								<span class="pile__print"><?php echo wp_get_attachment_image( $quaderno_id, 'medium_large', false, array( 'loading' => 'lazy', 'alt' => '' ) ); ?></span>
							<?php endforeach; ?>
						</span>
						<span class="pile__label">
							<span class="meta"><?php echo esc_html( str_pad( (string) ( $quaderno_g + 1 ), 2, '0', STR_PAD_LEFT ) ); ?></span>
							<span class="pile__name"><span class="hover-hl"><?php echo esc_html( $quaderno_gal['title'] ); ?></span></span>
							<span class="pile__count">
								<?php
								$quaderno_cnt = count( $quaderno_gal['ids'] );
								/* translators: %d: numero di fotografie */
								echo esc_html( sprintf( _n( '%d fotografia', '%d fotografie', $quaderno_cnt, 'quaderno' ), $quaderno_cnt ) );
								?>
							</span>
						</span>
					</a>
				<?php endforeach; ?>
			</div>
		<?php elseif ( in_array( get_post_field( 'post_name' ), array( 'libreria', 'libri-consigliati' ), true ) && quaderno_libreria( get_the_ID() ) ) : ?>
			<?php // La libreria di casa è già disegnata. ?>
		<?php else : ?>
			<div class="entry-content"><?php the_content(); ?></div>
		<?php endif; ?>

		<?php
		if ( comments_open() || get_comments_number() ) {
			comments_template();
		}
		?>

	</article>

<?php endwhile; ?>

<?php
get_footer();
