<?php
/**
 * Fallback template.
 *
 * @package Litter_Pickup_Service
 */

if (!defined('ABSPATH')) {
	exit;
}

get_header();
?>

<main id="main" class="lps-page">
	<div class="lps-container lps-page__inner">
		<?php if (have_posts()) : ?>
			<?php while (have_posts()) : ?>
				<?php the_post(); ?>
				<article <?php post_class('lps-page__article'); ?>>
					<h1 class="lps-page__title"><?php the_title(); ?></h1>
					<div class="lps-page__content">
						<?php the_content(); ?>
					</div>
				</article>
			<?php endwhile; ?>
		<?php else : ?>
			<article class="lps-page__article">
				<h1 class="lps-page__title"><?php esc_html_e('Nothing found', 'litter-pickup-service'); ?></h1>
				<p><?php esc_html_e('No content is available on this page.', 'litter-pickup-service'); ?></p>
			</article>
		<?php endif; ?>
	</div>
</main>

<?php
get_footer();
