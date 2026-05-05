<?php
/**
 * Template Name: Contact (BlackCat)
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
				<div class="blackcat-page-tag">NODE: CONTACT</div>
				<h1 class="blackcat-title"><span class="blackcat-title__prefix">&gt;</span> <?php the_title(); ?></h1>
				<div class="blackcat-title-line"></div>
			</header>

			<div class="row g-4">
				<div class="col-12 col-lg-6">
					<div class="entry-content">
						<?php the_content(); ?>
					</div>

					<form class="mt-3 blackcat-contact-form" method="post" action="#" onsubmit="return false;">
						<div class="mb-2">
							<label class="form-label" for="bc-name"><?php esc_html_e( 'Name', BLACKCAT_BLOG_TEXTDOMAIN ); ?></label>
							<input id="bc-name" class="form-control" type="text" required>
						</div>
						<div class="mb-2">
							<label class="form-label" for="bc-email"><?php esc_html_e( 'Email', BLACKCAT_BLOG_TEXTDOMAIN ); ?></label>
							<input id="bc-email" class="form-control" type="email" required>
						</div>
						<div class="mb-2">
							<label class="form-label" for="bc-message"><?php esc_html_e( 'Message', BLACKCAT_BLOG_TEXTDOMAIN ); ?></label>
							<textarea id="bc-message" class="form-control" rows="5" required></textarea>
						</div>
						<button class="blackcat-btn hack" type="submit"><?php esc_html_e( 'Send', BLACKCAT_BLOG_TEXTDOMAIN ); ?></button>
						<p class="blackcat-meta mt-2 mb-0"><?php esc_html_e( 'This is a theme-styled form layout. Connect it to a form handler or plugin.', BLACKCAT_BLOG_TEXTDOMAIN ); ?></p>
					</form>
				</div>

				<div class="col-12 col-lg-6">
					<div class="blackcat-card p-3">
						<h2 class="h5"><?php esc_html_e( 'Map', BLACKCAT_BLOG_TEXTDOMAIN ); ?></h2>
						<p class="blackcat-meta"><?php esc_html_e( 'Embed a map iframe here (Google Maps, OpenStreetMap, etc.).', BLACKCAT_BLOG_TEXTDOMAIN ); ?></p>
						<div style="aspect-ratio: 16/9; border-radius: 14px; background: var(--blackcat-border-soft);"></div>
					</div>
				</div>
			</div>
		</article>
		<?php
	}
}

get_footer();
