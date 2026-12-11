<?php
/**
 * Archivi (categoria, tag, data, autore).
 *
 * @package Quaderno
 */

get_header();
?>

<div class="wrap" style="padding-bottom:100px">

	<header class="blog-head">
		<p class="meta" style="margin:0 0 12px"><?php esc_html_e( 'Archivio', 'quaderno' ); ?></p>
		<h1 class="page-title"><?php echo esc_html( wp_strip_all_tags( get_the_archive_title() ) ); ?></h1>
		<?php if ( get_the_archive_description() ) : ?>
			<div class="blog-count"><?php echo wp_kses_post( get_the_archive_description() ); ?></div>
		<?php endif; ?>
		<?php if ( is_category() ) : ?>
			<?php quaderno_cat_tabs(); ?>
		<?php endif; ?>
	</header>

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
		<p class="blog-count"><?php esc_html_e( 'Niente da mostrare.', 'quaderno' ); ?></p>
	<?php endif; ?>

</div>

<?php
get_footer();
