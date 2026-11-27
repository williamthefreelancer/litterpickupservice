<?php
/**
 * Litter Pickup Service theme functions.
 *
 * @package Litter_Pickup_Service
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
	exit;
}

define('LPS_THEME_VERSION', '1.0.0');
define('LPS_THEME_DIR', get_template_directory());
define('LPS_THEME_URI', get_template_directory_uri());

/**
 * Theme setup.
 */
function lps_theme_setup(): void {
	add_theme_support('title-tag');
	add_theme_support('post-thumbnails');
	add_theme_support('html5', array('search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script'));

	register_nav_menus(
		array(
			'footer' => __('Footer Policies', 'litter-pickup-service'),
		)
	);
}
add_action('after_setup_theme', 'lps_theme_setup');

/**
 * Enqueue styles and scripts.
 */
function lps_enqueue_assets(): void {
	wp_enqueue_style(
		'lps-fonts',
		'https://fonts.googleapis.com/css2?family=League+Gothic&family=Open+Sans:wght@400;500;600;700&display=swap',
		array(),
		null
	);

	wp_enqueue_style(
		'lps-main',
		LPS_THEME_URI . '/assets/css/main.css',
		array('lps-fonts'),
		LPS_THEME_VERSION
	);

	wp_enqueue_script(
		'lps-main',
		LPS_THEME_URI . '/assets/js/main.js',
		array(),
		LPS_THEME_VERSION,
		true
	);
}
add_action('wp_enqueue_scripts', 'lps_enqueue_assets');

/**
 * Create default policy pages on theme activation.
 */
function lps_theme_activate(): void {
	$pages = array(
		'privacy-policy'   => 'Privacy Policy',
		'terms-of-service' => 'Terms of Service',
		'cookie-policy'    => 'Cookie Policy',
		'refund-returns'   => 'Refund & Returns',
	);

	foreach ($pages as $slug => $title) {
		$existing = get_page_by_path($slug);
		if ($existing) {
			continue;
		}

		wp_insert_post(
			array(
				'post_title'   => $title,
				'post_name'    => $slug,
				'post_status'  => 'publish',
				'post_type'    => 'page',
				'post_content' => lps_default_policy_content($slug),
			)
		);
	}

	$front = get_option('page_on_front');
	if (!$front) {
		$home = get_page_by_path('home');
		if (!$home) {
			$home_id = wp_insert_post(
				array(
					'post_title'  => 'Litter Pickup Service',
					'post_name'   => 'home',
					'post_status' => 'publish',
					'post_type'   => 'page',
					'post_content'=> '',
				)
			);
		} else {
			$home_id = $home->ID;
		}

		update_option('show_on_front', 'page');
		update_option('page_on_front', $home_id);
	}
}
add_action('after_switch_theme', 'lps_theme_activate');

/**
 * Default policy page body copy.
 */
function lps_default_policy_content(string $slug): string {
	$map = array(
		'privacy-policy'   => "This Privacy Policy explains how Litter Pickup Service at Super Ninety Four collects, uses, and protects information when you request a quote or use this site.\n\nWe collect only what you submit through our quote form (name, email, phone, and property details) so we can respond to service inquiries. We do not sell personal information.\n\nContact us at 980-461-9980 with privacy questions.",
		'terms-of-service' => "By using litterpickupserviceatsuperninetyfour.com you agree to these terms.\n\nService descriptions and pricing on this site are for exterior litter pickup on scheduled overnight routes. Bookings are confirmed in writing. Work outside the stated scope requires a separate agreement.\n\nSUPR XCIV PLATFORM HOLDINGS LLC & the SUPER NINETY FOUR EVENTS COMPANY operate this offering.",
		'cookie-policy'    => "This site may use essential cookies required for WordPress to function. We do not use advertising trackers on this landing page by default.\n\nYou can control cookies through your browser settings.",
		'refund-returns'   => "Litter Pickup Service is a scheduled exterior maintenance service, not a physical product.\n\nIf a booked visit is missed due to our error, we will reschedule at no extra charge or credit the period on your next invoice. Cancellations must be received before the route window begins.\n\nCall 980-461-9980 for billing questions.",
	);

	return $map[$slug] ?? '';
}

/**
 * Handle quote form submissions without plugins.
 */
function lps_handle_quote_request(): void {
	if (!isset($_POST['lps_quote_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['lps_quote_nonce'])), 'lps_quote_submit')) {
		wp_safe_redirect(add_query_arg('quote', 'error', home_url('/')));
		exit;
	}

	$name    = isset($_POST['lps_name']) ? sanitize_text_field(wp_unslash($_POST['lps_name'])) : '';
	$email   = isset($_POST['lps_email']) ? sanitize_email(wp_unslash($_POST['lps_email'])) : '';
	$phone   = isset($_POST['lps_phone']) ? sanitize_text_field(wp_unslash($_POST['lps_phone'])) : '';
	$site    = isset($_POST['lps_site']) ? sanitize_text_field(wp_unslash($_POST['lps_site'])) : '';
	$message = isset($_POST['lps_message']) ? sanitize_textarea_field(wp_unslash($_POST['lps_message'])) : '';

	if ($name === '' || $email === '' || !is_email($email)) {
		wp_safe_redirect(add_query_arg('quote', 'invalid', home_url('/')));
		exit;
	}

	$to      = get_option('admin_email');
	$subject = sprintf('[Litter Pickup Quote] %s', $name);
	$body    = "New litter pickup quote request\n\n";
	$body   .= "Name: {$name}\n";
	$body   .= "Email: {$email}\n";
	$body   .= "Phone: {$phone}\n";
	$body   .= "Property / site: {$site}\n\n";
	$body   .= "Message:\n{$message}\n";

	$headers = array(
		'Content-Type: text/plain; charset=UTF-8',
		'Reply-To: ' . $name . ' <' . $email . '>',
	);

	wp_mail($to, $subject, $body, $headers);

	wp_safe_redirect(add_query_arg('quote', 'sent', home_url('/#quote')));
	exit;
}
add_action('admin_post_nopriv_lps_quote', 'lps_handle_quote_request');
add_action('admin_post_lps_quote', 'lps_handle_quote_request');

/**
 * Helper: theme asset URL.
 */
function lps_asset(string $path): string {
	return LPS_THEME_URI . '/assets/' . ltrim($path, '/');
}
