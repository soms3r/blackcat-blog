<?php
/**
 * Template Name: Terms & Conditions (BlackCat)
 *
 * @package BlackCat_Blog
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

if ( have_posts() ) {
	while ( have_posts() ) {
		the_post();
		?>
		<article <?php post_class( 'blackcat-article blackcat-page' ); ?>>
			<?php blackcat_blog_breadcrumbs(); ?>
			<header class="mb-3">
				<div class="blackcat-page-tag">NODE: TERMS</div>
				<h1 class="blackcat-title"><span class="blackcat-title__prefix">&gt;</span> <?php the_title(); ?></h1>
				<div class="blackcat-title-line"></div>
			</header>
			<div class="entry-content">
				<?php the_content(); ?>
			</div>
		</article>
		<?php
	}
}

get_footer();
