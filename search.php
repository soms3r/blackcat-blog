<?php
/**
 * Search results template.
 *
 * @package BlackCat_Blog
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

echo '<header class="mb-3">';
printf(
	'<h1 class="blackcat-section-title">%s</h1>',
	esc_html( sprintf( __( 'Search results for: %s', BLACKCAT_BLOG_TEXTDOMAIN ), get_search_query() ) )
);
echo '</header>';

$col_class = blackcat_blog_get_col_class();

if ( have_posts() ) {
	echo '<div class="row g-3">';
	while ( have_posts() ) {
		the_post();
		echo '<div class="' . esc_attr( $col_class ) . '">';
		get_template_part( 'template-parts/content', 'excerpt' );
		echo '</div>';
	}
	echo '</div>';
} else {
	get_template_part( 'template-parts/content', 'none' );
}

get_footer();
