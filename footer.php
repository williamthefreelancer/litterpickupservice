<?php
/**
 * Theme footer.
 *
 * @package Litter_Pickup_Service
 */

if (!defined('ABSPATH')) {
	exit;
}

$policy_links = array(
	'privacy-policy'   => __('Privacy Policy', 'litter-pickup-service'),
	'terms-of-service' => __('Terms of Service', 'litter-pickup-service'),
	'cookie-policy'    => __('Cookie Policy', 'litter-pickup-service'),
	'refund-returns'   => __('Refund & Returns', 'litter-pickup-service'),
);
?>

<footer class="lps-footer" role="contentinfo">
	<div class="lps-container lps-footer__inner">
		<div class="lps-footer__brand">
			<a class="lps-footer__logo" href="<?php echo esc_url(home_url('/')); ?>">
				<img
					src="<?php echo esc_url(lps_asset('images/logo-white.svg')); ?>"
					alt="<?php echo esc_attr(get_bloginfo('name')); ?>"
					width="180"
					height="17"
					decoding="async"
				>
			</a>
			<p class="lps-footer__tagline">
				<?php esc_html_e('The Super Ninety Four App is a club platform of SUPR XCIV PLATFORM HOLDINGS LLC & the SUPER NINETY FOUR EVENTS COMPANY. A registered limited liability holding company.', 'litter-pickup-service'); ?>
			</p>
		</div>

		<nav class="lps-footer__nav" aria-label="<?php esc_attr_e('Legal and policies', 'litter-pickup-service'); ?>">
			<p class="lps-footer__nav-label"><?php esc_html_e('Policies', 'litter-pickup-service'); ?></p>
			<ul class="lps-footer__list">
				<?php foreach ($policy_links as $slug => $label) : ?>
					<li class="lps-footer__item">
						<a class="lps-footer__link" href="<?php echo esc_url(home_url('/' . $slug . '/')); ?>">
							<?php echo esc_html($label); ?>
						</a>
					</li>
				<?php endforeach; ?>
			</ul>
		</nav>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
