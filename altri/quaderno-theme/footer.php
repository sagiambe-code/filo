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

<?php wp_footer(); ?>
</body>
</html>
