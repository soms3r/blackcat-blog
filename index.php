<?php
/**
 * Main index template.
 *
 * @package BlackCat_Blog
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

if ( is_home() && ! is_front_page() ) {
	echo '<header class="mb-3">';
	echo '<h1 class="blackcat-section-title">' . esc_html( single_post_title( '', false ) ) . '</h1>';
	echo '</header>';
}

// Magazine homepage on front/home.
if ( is_home() || is_front_page() ) {
	get_template_part( 'template-parts/home', 'magazine' );
} else {
		$col_class = blackcat_blog_get_col_class();

		if ( have_posts() ) {
			echo '<div id="blackcat-posts" class="row g-3">';
			while ( have_posts() ) {
				the_post();
				echo '<div class="' . esc_attr( $col_class ) . '">';
				get_template_part( 'template-parts/content', 'excerpt' );
				echo '</div>';
			}
			echo '</div>';

		if ( get_next_posts_link() ) {
			$cat_attr   = '';
			$current_paged = max( 1, (int) get_query_var( 'paged' ) );
			if ( is_category() ) {
				$cat_attr = ' data-cat="' . esc_attr( get_queried_object_id() ) . '"';
			}
			echo '<div class="mt-4 d-flex justify-content-center">';
			echo '<button class="blackcat-btn primary" data-blackcat-loadmore data-target="#blackcat-posts" data-paged="' . esc_attr( $current_paged ) . '"' . $cat_attr . '>' . esc_html__( 'Load more', BLACKCAT_BLOG_TEXTDOMAIN ) . '</button>';
			echo '</div>';
		}
	} else {
		get_template_part( 'template-parts/content', 'none' );
	}
}

get_footer();
