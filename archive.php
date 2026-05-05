<?php
/**
 * Archive template.
 *
 * @package BlackCat_Blog
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

echo '<header class="mb-3 blackcat-archive-header">';

echo '<div class="blackcat-archive-tag-row">';
echo '<span class="blackcat-archive-tag">';
echo '<span class="blackcat-archive-signal" aria-hidden="true">';
echo '<span class="blackcat-archive-signal__tower"></span>';
echo '<span class="blackcat-archive-signal__ring"></span>';
echo '<span class="blackcat-archive-signal__ring"></span>';
echo '<span class="blackcat-archive-signal__ring"></span>';
echo '</span>';
echo 'NODE';
echo '</span>';

if ( is_category() ) {
	$cat_id     = get_queried_object_id();
	$cat_obj    = get_category( $cat_id );
	$post_count = 0;
	$total_views = 0;
	$read_time  = 0;

	if ( $cat_obj && ! is_wp_error( $cat_obj ) ) {
		$post_count  = (int) $cat_obj->count;
		$total_views = blackcat_blog_get_category_total_views( $cat_id );
		$read_time   = blackcat_blog_get_category_reading_time( $cat_id );
	}

	echo '<div class="blackcat-archive-stats">';
	echo '<span class="blackcat-archive-stat" title="' . esc_attr__( 'Total views', BLACKCAT_BLOG_TEXTDOMAIN ) . '">';
	echo '<span class="blackcat-archive-stat__label">' . esc_html__( 'VIEWS', BLACKCAT_BLOG_TEXTDOMAIN ) . '</span>';
	echo '<span class="blackcat-archive-stat__value">' . esc_html( number_format_i18n( $total_views ) ) . '</span>';
	echo '</span>';

	echo '<span class="blackcat-archive-stat" title="' . esc_attr__( 'Total posts', BLACKCAT_BLOG_TEXTDOMAIN ) . '">';
	echo '<span class="blackcat-archive-stat__label">' . esc_html__( 'POSTS', BLACKCAT_BLOG_TEXTDOMAIN ) . '</span>';
	echo '<span class="blackcat-archive-stat__value">' . esc_html( number_format_i18n( $post_count ) ) . '</span>';
	echo '</span>';

	echo '<span class="blackcat-archive-stat" title="' . esc_attr__( 'Estimated reading time', BLACKCAT_BLOG_TEXTDOMAIN ) . '">';
	echo '<span class="blackcat-archive-stat__label">' . esc_html__( 'READ', BLACKCAT_BLOG_TEXTDOMAIN ) . '</span>';
	echo '<span class="blackcat-archive-stat__value">' . esc_html( $read_time ) . '</span>';
	echo '</span>';
	echo '</div>';
}

echo '</div>';

echo '<h1 class="blackcat-archive-title"><span class="blackcat-archive-title__prefix">&gt;</span> ' . wp_kses_post( get_the_archive_title() ) . '</h1>';
echo '<div class="blackcat-archive-line"></div>';

if ( get_the_archive_description() ) {
	echo '<div class="blackcat-archive-desc">' . wp_kses_post( get_the_archive_description() ) . '</div>';
}

echo '</header>';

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
		$cat_attr      = '';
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

get_footer();
