<?php
/**
 * Front page — Litter Pickup Service landing.
 *
 * @package Litter_Pickup_Service
 */

if (!defined('ABSPATH')) {
	exit;
}

get_header();

$quote_status = isset($_GET['quote']) ? sanitize_key(wp_unslash($_GET['quote'])) : '';

$can_do = array(
	'Mapped walk routes for parks, lots, and tenant frontage',
	'Bagged debris removed before peak guest hours',
	'Bar-tenant curb lines kept camera-ready',
	'Photo log of cleared zones after each visit',
	'One invoice lane for multi-site property managers',
);

$cannot_do = array(
	'Interior suite or restroom janitorial cleaning',
	'Landscaping, mowing, or hardscape repair',
	'Hazardous or regulated waste removal',
	'Same-hour emergency sweeps outside booked windows',
	'Unofficial cash work without a documented route',
);
?>

<main id="main" class="lps-quote" data-lps-ready="false">
	<section class="lps-quote__hero lps-container lps-quote__motion" style="--lps-delay: 0ms;" aria-label="<?php esc_attr_e('Litter Pickup Service', 'litter-pickup-service'); ?>">
		<div class="lps-quote__hero-panel">
			<figure class="lps-quote__hero-media">
				<img
					src="<?php echo esc_url(lps_asset('images/hero.jpg')); ?>"
					alt="<?php esc_attr_e('Clean commercial property parking lot', 'litter-pickup-service'); ?>"
					width="912"
					height="451"
					decoding="async"
					fetchpriority="high"
				>
			</figure>
			<div class="lps-quote__hero-copy">
				<h1 class="lps-quote__title"><?php esc_html_e('Litter Pickup Service', 'litter-pickup-service'); ?></h1>
				<p class="lps-quote__lede">
					<?php esc_html_e('Cleaning up litter around parking lots so properties are clean and professionals or client that come to those offices with a smile.', 'litter-pickup-service'); ?>
				</p>
			</div>
		</div>
	</section>

	<section class="lps-quote__section lps-container lps-quote__motion" style="--lps-delay: 80ms;" aria-labelledby="lps-can-heading">
		<h2 id="lps-can-heading" class="lps-quote__heading">
			<?php esc_html_e('What Can SUPER NINETY FOUR Do For You?', 'litter-pickup-service'); ?>
		</h2>
		<ul class="lps-quote__list lps-quote__list--odd">
			<?php foreach ($can_do as $item) : ?>
				<li class="lps-quote__item"><?php echo esc_html($item); ?></li>
			<?php endforeach; ?>
		</ul>
	</section>

	<section class="lps-quote__section lps-container lps-quote__motion" style="--lps-delay: 160ms;" aria-labelledby="lps-cannot-heading">
		<h2 id="lps-cannot-heading" class="lps-quote__heading">
			<?php esc_html_e('What SUPER NINETY FOUR Can Not Do For You?', 'litter-pickup-service'); ?>
		</h2>
		<ul class="lps-quote__list lps-quote__list--odd">
			<?php foreach ($cannot_do as $item) : ?>
				<li class="lps-quote__item"><?php echo esc_html($item); ?></li>
			<?php endforeach; ?>
		</ul>
	</section>

	<section class="lps-quote__pricing lps-container lps-quote__motion" style="--lps-delay: 240ms;" aria-labelledby="lps-pricing-heading">
		<h2 id="lps-pricing-heading" class="lps-quote__heading">
			<?php esc_html_e('Service Pricing Is', 'litter-pickup-service'); ?>
		</h2>
		<article class="lps-quote__card">
			<h3 class="lps-quote__plan"><?php esc_html_e('4X/Weekly Overnight (Sun-Wed)', 'litter-pickup-service'); ?></h3>
			<p class="lps-quote__price">$400.00/mo</p>
			<p class="lps-quote__card-desc">
				<?php esc_html_e('Exterior litter pickup on a fixed overnight route for business-park grounds and bar-tenant frontage — bagged, logged, and cleared to a photographed standard.', 'litter-pickup-service'); ?>
			</p>
			<button
				class="lps-quote__button"
				type="button"
				data-lps-quote-open
				aria-haspopup="dialog"
				aria-controls="lps-quote-dialog"
			>
				<?php esc_html_e('Get Quote Now', 'litter-pickup-service'); ?>
			</button>
		</article>
	</section>

	<dialog
		id="lps-quote-dialog"
		class="lps-quote__dialog"
		aria-labelledby="lps-quote-heading"
		<?php echo $quote_status !== '' ? 'data-lps-quote-open-on-load="true"' : ''; ?>
	>
		<div class="lps-quote__dialog-panel">
			<button class="lps-quote__dialog-close" type="button" data-lps-quote-close aria-label="<?php esc_attr_e('Close quote form', 'litter-pickup-service'); ?>">
				<span aria-hidden="true">&times;</span>
			</button>

			<h2 id="lps-quote-heading" class="lps-quote__heading">
				<?php esc_html_e('Request a Quote', 'litter-pickup-service'); ?>
			</h2>

			<?php if ($quote_status === 'sent') : ?>
				<p class="lps-quote__notice lps-quote__notice--success" role="status">
					<?php esc_html_e('Thanks — your quote request was sent. We will follow up shortly.', 'litter-pickup-service'); ?>
				</p>
			<?php elseif ($quote_status === 'invalid' || $quote_status === 'error') : ?>
				<p class="lps-quote__notice lps-quote__notice--error" role="alert">
					<?php esc_html_e('Please check your name and email, then try again.', 'litter-pickup-service'); ?>
				</p>
			<?php endif; ?>

			<form class="lps-quote__form" method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
				<input type="hidden" name="action" value="lps_quote">
				<?php wp_nonce_field('lps_quote_submit', 'lps_quote_nonce'); ?>

				<label class="lps-quote__field">
					<span><?php esc_html_e('Name', 'litter-pickup-service'); ?></span>
					<input type="text" name="lps_name" required autocomplete="name">
				</label>

				<label class="lps-quote__field">
					<span><?php esc_html_e('Email', 'litter-pickup-service'); ?></span>
					<input type="email" name="lps_email" required autocomplete="email">
				</label>

				<label class="lps-quote__field">
					<span><?php esc_html_e('Phone', 'litter-pickup-service'); ?></span>
					<input type="tel" name="lps_phone" autocomplete="tel">
				</label>

				<label class="lps-quote__field">
					<span><?php esc_html_e('Property / site address', 'litter-pickup-service'); ?></span>
					<input type="text" name="lps_site" autocomplete="street-address">
				</label>

				<label class="lps-quote__field lps-quote__field--full">
					<span><?php esc_html_e('Notes', 'litter-pickup-service'); ?></span>
					<textarea name="lps_message" rows="4" placeholder="<?php esc_attr_e('Route windows, gate codes, multi-site needs…', 'litter-pickup-service'); ?>"></textarea>
				</label>

				<button class="lps-quote__button" type="submit">
					<?php esc_html_e('Get Quote Now', 'litter-pickup-service'); ?>
				</button>
			</form>
		</div>
	</dialog>
</main>

<?php
get_footer();
