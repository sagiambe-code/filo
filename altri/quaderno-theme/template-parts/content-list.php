<?php
/**
 * Una voce nell'elenco degli scritti.
 *
 * @package Quaderno
 */

$quaderno_thumb = has_post_thumbnail() ? get_the_post_thumbnail_url( null, 'medium' ) : '';
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'post-item' ); ?><?php echo $quaderno_thumb ? ' data-thumb="' . esc_url( $quaderno_thumb ) . '"' : ''; ?>>
	<div class="post-item__date meta"><?php echo esc_html( get_the_date( 'j F' ) ); ?></div>

	<h3 class="post-item__title">
		<a href="<?php the_permalink(); ?>"><span class="hover-hl"><?php the_title(); ?></span></a>
	</h3>

	<?php if ( has_excerpt() || get_the_excerpt() ) : ?>
		<div class="post-item__excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 28, '…' ) ); ?></div>
	<?php endif; ?>
</article>
