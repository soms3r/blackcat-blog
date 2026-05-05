<?php
/**
 * No content template.
 *
 * @package BlackCat_Blog
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<section class="blackcat-article">
	<h1 class="blackcat-title"><?php esc_html_e( 'Nothing found', BLACKCAT_BLOG_TEXTDOMAIN ); ?></h1>
	<p class="blackcat-meta"><?php esc_html_e( 'Try a different search or browse categories.', BLACKCAT_BLOG_TEXTDOMAIN ); ?></p>
	<?php get_search_form(); ?>
</section>
