<?php
/**
 * Page template — policy and interior pages.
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
		<?php while (have_posts()) : ?>
			<?php the_post(); ?>
			<article <?php post_class('lps-page__article'); ?>>
				<h1 class="lps-page__title"><?php the_title(); ?></h1>
				<div class="lps-page__content">
					<?php the_content(); ?>
				</div>
			</article>
		<?php endwhile; ?>
	</div>
</main>

<?php
get_footer();
