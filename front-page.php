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
		</article>
	</section>
</main>

<?php
get_footer();
