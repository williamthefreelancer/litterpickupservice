<?php
/**
 * Theme header.
 *
 * @package Litter_Pickup_Service
 */

if (!defined('ABSPATH')) {
	exit;
}
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo('charset'); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="theme-color" content="#815b5a">
	<?php wp_head(); ?>
</head>
<body <?php body_class('lps-body'); ?>>
<?php wp_body_open(); ?>

<a class="lps-skip-link" href="#main"><?php esc_html_e('Skip to content', 'litter-pickup-service'); ?></a>

<header class="lps-header" role="banner">
	<div class="lps-container lps-header__inner">
		<a class="lps-header__brand" href="<?php echo esc_url(home_url('/')); ?>">
			<img
				src="<?php echo esc_url(lps_asset('images/logo-white.svg')); ?>"
				alt="<?php echo esc_attr(get_bloginfo('name')); ?>"
				width="180"
				height="17"
				decoding="async"
			>
		</a>
		<a class="lps-header__phone" href="tel:9804619980">980-461-9980</a>
	</div>
</header>
