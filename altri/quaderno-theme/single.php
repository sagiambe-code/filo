<?php
/**
 * Articolo singolo — colonna dei dati a sinistra, lettura a destra.
 *
 * @package Quaderno
 */

get_header();

$quaderno_blog_url = get_option( 'page_for_posts' ) ? get_permalink( get_option( 'page_for_posts' ) ) : home_url( '/' );
?>

<?php while ( have_posts() ) : the_post(); ?>

	<div class="read-bar" aria-hidden="true"><span></span></div>

	<article id="post-<?php the_ID(); ?>" <?php post_class( 'wrap wrap--reading article' ); ?>>

		<aside class="article__aside">
			<div><a class="article__back" href="<?php echo esc_url( $quaderno_blog_url ); ?>"><?php esc_html_e( '← Tutti gli scritti', 'quaderno' ); ?></a></div>
			<div>
				<div class="meta"><?php esc_html_e( 'Data', 'quaderno' ); ?></div>
				<div class="value"><time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date( 'j F Y' ) ); ?></time></div>
			</div>
			<?php
			$quaderno_cats = get_the_category();
			$quaderno_tags = get_the_tags();
			if ( $quaderno_cats || $quaderno_tags ) :
				?>
				<div>
					<div class="meta"><?php esc_html_e( 'Archiviato in', 'quaderno' ); ?></div>
					<div class="terms">
						<?php foreach ( (array) $quaderno_cats as $quaderno_k => $quaderno_cat ) : ?>
							<a class="tag<?php echo 0 === $quaderno_k ? ' tag--on' : ''; ?>" href="<?php echo esc_url( get_category_link( $quaderno_cat ) ); ?>"><?php echo esc_html( $quaderno_cat->name ); ?></a>
						<?php endforeach; ?>
						<?php if ( $quaderno_tags ) : ?>
							<?php foreach ( $quaderno_tags as $quaderno_tag ) : ?>
								<a class="tag" href="<?php echo esc_url( get_tag_link( $quaderno_tag ) ); ?>"><?php echo esc_html( $quaderno_tag->name ); ?></a>
							<?php endforeach; ?>
						<?php endif; ?>
					</div>
				</div>
			<?php endif; ?>
			<div>
				<div class="meta"><?php esc_html_e( 'Lettura', 'quaderno' ); ?></div>
				<div class="value">
					<?php
					$quaderno_min = quaderno_reading_time();
					/* translators: %d: minuti */
					echo esc_html( sprintf( _n( '%d minuto', '%d minuti', $quaderno_min, 'quaderno' ), $quaderno_min ) );
					?>
				</div>
			</div>
		</aside>

		<div class="article__main">
			<h1 class="article__title"><?php the_title(); ?></h1>

			<?php if ( has_post_thumbnail() ) : ?>
				<figure class="photo-frame photo-frame--tilt-a">
					<?php the_post_thumbnail( 'quaderno-wide' ); ?>
					<?php $quaderno_cap = wp_get_attachment_caption( get_post_thumbnail_id() ); ?>
					<?php if ( $quaderno_cap ) : ?>
						<figcaption><?php echo esc_html( $quaderno_cap ); ?></figcaption>
					<?php endif; ?>
				</figure>
			<?php endif; ?>

			<div class="entry-content">
				<?php
				the_content();

				wp_link_pages(
					array(
						'before' => '<div class="pagination">',
						'after'  => '</div>',
					)
				);
				?>
			</div>

			<?php $quaderno_more = quaderno_related( get_the_ID() ); ?>
			<?php if ( $quaderno_more ) : ?>
				<aside class="also" aria-labelledby="leggi-anche">
					<h2 id="leggi-anche" class="meta"><?php esc_html_e( 'Leggi anche', 'quaderno' ); ?></h2>
					<div class="also__grid">
						<?php foreach ( $quaderno_more as $quaderno_p ) : ?>
							<a class="also__item" href="<?php echo esc_url( get_permalink( $quaderno_p ) ); ?>">
								<span class="meta"><?php echo esc_html( get_the_date( 'j F Y', $quaderno_p ) ); ?></span>
								<span class="also__title"><span class="hover-hl"><?php echo esc_html( get_the_title( $quaderno_p ) ); ?></span></span>
							</a>
						<?php endforeach; ?>
					</div>
				</aside>
			<?php endif; ?>

			<?php
			$quaderno_newsletter = get_theme_mod( 'quaderno_newsletter_url' );
			if ( $quaderno_newsletter ) :
				?>
				<footer class="entry-footer">
					<span class="entry-footer__title"><?php esc_html_e( 'Telegrammi, ogni sabato', 'quaderno' ); ?></span>
					<a class="link-mono" href="<?php echo esc_url( $quaderno_newsletter ); ?>"><?php esc_html_e( 'Iscriviti →', 'quaderno' ); ?></a>
				</footer>
			<?php endif; ?>

			<?php
			if ( comments_open() || get_comments_number() ) {
				comments_template();
			}
			?>
		</div>

	</article>

<?php endwhile; ?>

<?php
get_footer();
