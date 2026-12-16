<?php
/**
 * Piè di pagina.
 *
 * @package Quaderno
 */
?>
</main>

<footer class="site-footer">
	<div class="wrap">
		<div class="site-footer__inner">
			<p class="site-footer__motto">
				<?php
				$quaderno_motto = get_theme_mod( 'quaderno_motto', __( 'Un blog o un quaderno. Con parole e fotografie, tra mari e monti.', 'quaderno' ) );
				echo esc_html( $quaderno_motto );
				?>
			</p>

			<p class="site-footer__credit"><?php esc_html_e( 'Sito costruito a mano da', 'quaderno' ); ?> <a href="https://www.filobottega.it/">Filo</a></p>

			<?php if ( has_nav_menu( 'social' ) ) : ?>
				<nav aria-label="<?php esc_attr_e( 'Link sociali', 'quaderno' ); ?>">
					<?php
					wp_nav_menu(
						array(
							'theme_location' => 'social',
							'container'      => '',
							'depth'          => 1,
							'menu_class'     => 'site-footer__links',
							'fallback_cb'    => false,
						)
					);
					?>
				</nav>
			<?php endif; ?>
		</div>

		<?php if ( is_active_sidebar( 'footer-1' ) ) : ?>
			<div style="padding-bottom:40px"><?php dynamic_sidebar( 'footer-1' ); ?></div>
		<?php endif; ?>
	</div>
</footer>

<button type="button" class="totop" aria-label="<?php esc_attr_e( 'Torna su', 'quaderno' ); ?>" tabindex="-1" data-totop>
	<svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M12 19V5M6 11l6-6 6 6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
</button>
<?php wp_footer(); ?>
</body>
</html>
