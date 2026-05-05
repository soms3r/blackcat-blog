<?php
/**
 * Single post template.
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

		echo '<div class="row g-4">';
		echo '<div class="col-12 col-lg-8">';
		get_template_part( 'template-parts/content', 'single' );

		// Related posts.
		$related   = blackcat_blog_get_related_posts( get_the_ID(), 4 );
		$col_class = blackcat_blog_get_col_class();
		if ( $related && $related->have_posts() ) {
			echo '<section class="mt-4">';
			echo '<div class="blackcat-section-head d-flex align-items-center justify-content-between">';
			echo '<h2 class="blackcat-section-title m-0">' . esc_html__( 'Related posts', BLACKCAT_BLOG_TEXTDOMAIN ) . '</h2>';
			echo '</div>';
			echo '<div class="row g-3 mt-1">';
			while ( $related->have_posts() ) {
				$related->the_post();
				echo '<div class="' . esc_attr( $col_class ) . '">';
				get_template_part( 'template-parts/content', 'excerpt' );
				echo '</div>';
			}
			echo '</div></section>';
			wp_reset_postdata();
		}

		// Comments (terminal style).
		if ( comments_open() || get_comments_number() ) {
			echo '<div class="mt-4">';
			comments_template( '/comments.php' );
			echo '</div>';
		}

		echo '</div>'; // col

		echo '<div class="col-12 col-xl-3">';
		get_template_part( 'template-parts/sidebar' );
		echo '</div>';

		echo '</div>'; // row
	}
}

get_footer();
