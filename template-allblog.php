<?php
/**
 * Template Name: All Blog
 *
 * Displays all published posts with pagination.
 *
 * @package BlackCat_Blog
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$paged = max( 1, (int) get_query_var( 'paged' ) );

$all_posts = new WP_Query( array(
	'post_type'           => 'post',
	'post_status'         => 'publish',
	'posts_per_page'      => get_option( 'posts_per_page' ),
	'paged'               => $paged,
	'ignore_sticky_posts' => true,
) );

echo '<header class="mb-3 blackcat-archive-header">';
echo '<div class="blackcat-archive-tag-row">';
echo '<span class="blackcat-archive-tag">';
echo '<span class="blackcat-archive-signal" aria-hidden="true">';
echo '<span class="blackcat-archive-signal__tower"></span>';
echo '<span class="blackcat-archive-signal__ring"></span>';
echo '<span class="blackcat-archive-signal__ring"></span>';
echo '<span class="blackcat-archive-signal__ring"></span>';
echo '</span>';
echo 'ALL POSTS';
echo '</span>';
echo '<div class="blackcat-archive-stats">';
echo '<span class="blackcat-archive-stat">';
echo '<span class="blackcat-archive-stat__label">TOTAL</span>';
echo '<span class="blackcat-archive-stat__value">' . esc_html( wp_count_posts( 'post' )->publish ) . '</span>';
echo '</span>';
echo '</div>';
echo '</div>';

echo '<h1 class="blackcat-archive-title"><span class="blackcat-archive-title__prefix">&gt;</span> All Blog</h1>';
echo '<div class="blackcat-archive-line"></div>';
echo '</header>';

$col_class = blackcat_blog_get_col_class();

if ( $all_posts->have_posts() ) {
	echo '<div id="blackcat-posts" class="row g-3">';
	while ( $all_posts->have_posts() ) {
		$all_posts->the_post();
		echo '<div class="' . esc_attr( $col_class ) . '">';
		get_template_part( 'template-parts/content', 'excerpt' );
		echo '</div>';
	}
	echo '</div>';
	wp_reset_postdata();

	if ( get_next_posts_link( '', null, $all_posts->max_num_pages ) ) {
		echo '<div class="mt-4 d-flex justify-content-center">';
		echo '<button class="blackcat-btn primary" data-blackcat-loadmore data-target="#blackcat-posts" data-paged="' . esc_attr( $paged ) . '">' . esc_html__( 'Load more', BLACKCAT_BLOG_TEXTDOMAIN ) . '</button>';
		echo '</div>';
	}
} else {
	get_template_part( 'template-parts/content', 'none' );
}

get_footer();
