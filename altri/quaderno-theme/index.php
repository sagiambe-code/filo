<?php
/**
 * Elenco articoli, raggruppati per mese.
 *
 * @package Quaderno
 */

get_header();
?>

<div class="wrap" style="padding-bottom:100px">

	<header class="blog-head">
		<?php if ( is_search() ) : ?>
			<h1 class="page-title"><?php esc_html_e( 'Ricerca', 'quaderno' ); ?></h1>
			<p class="blog-count">
				<?php
				printf(
					/* translators: %s: termine cercato */
					esc_html__( 'Risultati per «%s».', 'quaderno' ),
					esc_html( get_search_query() )
				);
				?>
			</p>
		<?php else : ?>
			<h1 class="page-title"><?php echo esc_html( is_home() && ! is_front_page() ? single_post_title( '', false ) : __( 'Scritti', 'quaderno' ) ); ?></h1>
			<?php
			$quaderno_total  = (int) wp_count_posts( 'post' )->publish;
			$quaderno_oldest = get_posts( array( 'numberposts' => 1, 'order' => 'ASC', 'post_status' => 'publish', 'fields' => 'ids' ) );
			?>
			<p class="blog-count">
				<?php
				echo esc_html(
					sprintf(
						/* translators: 1: numero di scritti, 2: anno */
						__( '%1$s scritti dal %2$s', 'quaderno' ),
						number_format_i18n( $quaderno_total ),
						$quaderno_oldest ? get_the_date( 'Y', $quaderno_oldest[0] ) : wp_date( 'Y' )
					)
				);
				?>
			</p>
			<?php quaderno_cat_tabs(); ?>
		<?php endif; ?>
	</header>

	<?php
	$quaderno_line = ( ! is_search() && ! is_paged() ) ? quaderno_random_line() : null;
	if ( $quaderno_line ) :
		?>
		<figure class="quaderno-line reveal">
			<p class="meta"><?php esc_html_e( 'Dal quaderno', 'quaderno' ); ?></p>
			<blockquote><p><span class="hl"><?php echo esc_html( $quaderno_line['text'] ); ?></span></p></blockquote>
			<figcaption><?php esc_html_e( 'da', 'quaderno' ); ?> <a href="<?php echo esc_url( get_permalink( $quaderno_line['id'] ) ); ?>"><span class="hover-hl"><?php echo esc_html( get_the_title( $quaderno_line['id'] ) ); ?></span></a></figcaption>
		</figure>
	<?php endif; ?>

	<?php if ( have_posts() ) : ?>

		<div class="months"><?php quaderno_month_loop(); ?></div>

		<?php
		the_posts_pagination(
			array(
				'class'     => 'pagination',
				'mid_size'  => 1,
				'prev_text' => __( '← Più recenti', 'quaderno' ),
				'next_text' => __( 'Più vecchi →', 'quaderno' ),
			)
		);
		?>

	<?php else : ?>
		<p class="blog-count"><?php esc_html_e( 'Non c\'è ancora niente scritto qui.', 'quaderno' ); ?></p>
		<div style="margin-top:24px"><?php get_search_form(); ?></div>
	<?php endif; ?>

</div>

<?php
get_footer();
