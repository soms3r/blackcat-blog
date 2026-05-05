<?php
/**
 * Template Name: About (BlackCat)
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
				<div class="blackcat-page-tag">NODE: ABOUT</div>
				<h1 class="blackcat-title"><span class="blackcat-title__prefix">&gt;</span> <?php the_title(); ?></h1>
				<div class="blackcat-title-line"></div>
			</header>

			<div class="row g-4 align-items-start">
				<div class="col-12 col-md-4">
					<div class="blackcat-card p-3">
						<?php echo get_avatar( get_the_author_meta( 'ID' ), 140, '', '', array( 'class' => 'rounded-circle mb-3' ) ); ?>
						<h2 class="h5 mb-1"><?php echo esc_html( get_bloginfo( 'name' ) ); ?></h2>
						<p class="blackcat-meta mb-0"><?php echo esc_html( get_bloginfo( 'description' ) ); ?></p>
					</div>
				</div>
				<div class="col-12 col-md-8">
					<div class="entry-content">
						<?php the_content(); ?>
					</div>
				</div>
			</div>
		</article>
		<?php
	}
}

get_footer();
