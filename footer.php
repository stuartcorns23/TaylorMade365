<?php
/**
 * Site footer.
 *
 * @package TaylorMade365
 */

$tm365_info = tm365_site_info();
?>
</main>

<footer class="tm-footer">
	<div class="tm-container">
		<div class="tm-footer__grid">
			<div class="tm-footer__brand">
				<?php tm365_logo( 'inline' ); ?>
			</div>

			<ul class="tm-footer__contact">
				<li>
					<?php tm365_the_icon( 'phone' ); ?>
					<a href="<?php echo esc_attr( tm365_tel( $tm365_info['phone'] ) ); ?>"><strong><?php echo esc_html( $tm365_info['phone'] ); ?></strong></a>
				</li>
				<li>
					<?php tm365_the_icon( 'mail' ); ?>
					<a href="mailto:<?php echo esc_attr( $tm365_info['email'] ); ?>"><?php echo esc_html( $tm365_info['email'] ); ?></a>
				</li>
				<li>
					<?php tm365_the_icon( 'map-pin' ); ?>
					<span><?php echo esc_html( $tm365_info['location'] ); ?></span>
				</li>
			</ul>

			<div class="tm-footer__social">
				<p class="tm-footer__label"><?php esc_html_e( 'Follow Us', 'taylormade365' ); ?></p>
				<ul class="tm-social">
					<?php foreach ( $tm365_info['socials'] as $tm365_social ) : ?>
						<li>
							<a href="<?php echo esc_url( $tm365_social['url'] ); ?>" target="_blank" rel="noopener me" aria-label="<?php echo esc_attr( $tm365_social['label'] ); ?>">
								<?php tm365_the_icon( $tm365_social['icon'] ); ?>
							</a>
						</li>
					<?php endforeach; ?>
				</ul>
			</div>

			<div class="tm-footer__script">
				<p class="tm-script"><?php echo esc_html( $tm365_info['footer_script'] ); ?></p>
				<?php get_template_part( 'template-parts/swash' ); ?>
			</div>
		</div>

		<div class="tm-footer__bottom">
			<span>&copy; <?php echo esc_html( gmdate( 'Y' ) . ' ' . $tm365_info['copyright_name'] ); ?>. <?php esc_html_e( 'All rights reserved.', 'taylormade365' ); ?></span>
			<span><?php echo esc_html( $tm365_info['tagline'] ); ?></span>
			<?php foreach ( $tm365_info['legal_links'] as $tm365_link ) : ?>
				<a href="<?php echo esc_url( $tm365_link['url'] ); ?>"><?php echo esc_html( $tm365_link['label'] ); ?></a>
			<?php endforeach; ?>
		</div>
	</div>
	<div class="tm-rainbow-bar" aria-hidden="true"></div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
