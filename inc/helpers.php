<?php
/**
 * Helper functions (breadcrumbs, schema, TOC, etc.)
 *
 * @package BlackCat_Blog
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Custom excerpt more string.
 */
function blackcat_blog_excerpt_more( $more ) {
	return '…';
}
add_filter( 'excerpt_more', 'blackcat_blog_excerpt_more' );

/**
 * Remove "Category:", "Tag:", etc. from archive titles.
 */
function blackcat_blog_clean_archive_title( $title ) {
	if ( is_category() ) {
		$title = single_cat_title( '', false );
	} elseif ( is_tag() ) {
		$title = single_tag_title( '', false );
	} elseif ( is_author() ) {
		$title = '<span class="vcard">' . esc_html( get_the_author() ) . '</span>';
	}
	return $title;
}
add_filter( 'get_the_archive_title', 'blackcat_blog_clean_archive_title' );

/**
 * Get total views for all posts in a category.
 */
function blackcat_blog_get_category_total_views( $cat_id ) {
	global $wpdb;
	$total = $wpdb->get_var( $wpdb->prepare(
		"SELECT SUM(pm.meta_value) FROM {$wpdb->term_relationships} tr
		INNER JOIN {$wpdb->postmeta} pm ON tr.object_id = pm.post_id
		INNER JOIN {$wpdb->posts} p ON tr.object_id = p.ID
		WHERE tr.term_taxonomy_id = %d
		AND p.post_status = 'publish'
		AND p.post_type = 'post'
		AND pm.meta_key = 'blackcat_post_views'",
		$cat_id
	) );

	return (int) $total;
}

/**
 * Get estimated total reading time for all posts in a category.
 * Assumes ~200 words per minute.
 */
function blackcat_blog_get_category_reading_time( $cat_id ) {
	global $wpdb;
	$total_words = (int) $wpdb->get_var( $wpdb->prepare(
		"SELECT SUM(LENGTH(p.post_content) - LENGTH(REPLACE(p.post_content, ' ', '')) + 1)
		FROM {$wpdb->term_relationships} tr
		INNER JOIN {$wpdb->posts} p ON tr.object_id = p.ID
		WHERE tr.term_taxonomy_id = %d
		AND p.post_status = 'publish'
		AND p.post_type = 'post'",
		$cat_id
	) );

	$minutes = $total_words > 0 ? ceil( $total_words / 200 ) : 0;

	if ( $minutes < 1 ) {
		return '<1m';
	} elseif ( $minutes >= 60 ) {
		$hours = floor( $minutes / 60 );
		$mins  = $minutes % 60;
		return $mins > 0 ? $hours . 'h' . $mins . 'm' : $hours . 'h';
	}

	return $minutes . 'm';
}

/**
 * Breadcrumbs (simple, SEO-friendly).
 * Outputs HTML + JSON-LD schema.
 */
function blackcat_blog_breadcrumbs() {
	if ( is_front_page() ) {
		return;
	}

	$items = array();
	$items[] = array(
		'label' => __( 'Home', BLACKCAT_BLOG_TEXTDOMAIN ),
		'url'   => home_url( '/' ),
	);

	if ( is_single() ) {
		$cats = get_the_category();
		if ( ! empty( $cats ) ) {
			$primary = $cats[0];
			$items[] = array(
				'label' => $primary->name,
				'url'   => get_category_link( $primary->term_id ),
			);
		}
		$items[] = array(
			'label' => get_the_title(),
			'url'   => get_permalink(),
		);
	} elseif ( is_page() ) {
		$items[] = array(
			'label' => get_the_title(),
			'url'   => get_permalink(),
		);
	} elseif ( is_category() ) {
		$items[] = array(
			'label' => single_cat_title( '', false ),
			'url'   => get_category_link( get_queried_object_id() ),
		);
	} elseif ( is_tag() ) {
		$items[] = array(
			'label' => single_tag_title( '', false ),
			'url'   => get_tag_link( get_queried_object_id() ),
		);
	} elseif ( is_search() ) {
		$items[] = array(
			/* translators: %s: search query */
			'label' => sprintf( __( 'Search: %s', BLACKCAT_BLOG_TEXTDOMAIN ), get_search_query() ),
			'url'   => '',
		);
	} elseif ( is_archive() ) {
		$items[] = array(
			'label' => get_the_archive_title(),
			'url'   => '',
		);
	}

	echo '<nav class="blackcat-breadcrumbs" aria-label="' . esc_attr__( 'Breadcrumb', BLACKCAT_BLOG_TEXTDOMAIN ) . '">';
	echo '<ol class="blackcat-breadcrumbs__list">';

	foreach ( $items as $i => $item ) {
		$is_last = ( $i === ( count( $items ) - 1 ) );
		echo '<li class="blackcat-breadcrumbs__item">';
		if ( ! $is_last && ! empty( $item['url'] ) ) {
			echo '<a class="blackcat-breadcrumbs__link" href="' . esc_url( $item['url'] ) . '">' . esc_html( $item['label'] ) . '</a>';
		} else {
			echo '<span class="blackcat-breadcrumbs__current" aria-current="page">' . esc_html( $item['label'] ) . '</span>';
		}
		echo '</li>';
	}
	echo '</ol>';
	echo '</nav>';

	// JSON-LD Breadcrumb schema.
	$list_items = array();
	foreach ( $items as $idx => $item ) {
		$pos = $idx + 1;
		$list_items[] = array(
			'@type'    => 'ListItem',
			'position' => $pos,
			'name'     => wp_strip_all_tags( $item['label'] ),
			'item'     => ! empty( $item['url'] ) ? esc_url_raw( $item['url'] ) : esc_url_raw( home_url( add_query_arg( array(), $GLOBALS['wp']->request ) ) ),
		);
	}

	$schema = array(
		'@context'        => 'https://schema.org',
		'@type'           => 'BreadcrumbList',
		'itemListElement' => $list_items,
	);

	echo '<script type="application/ld+json">' . wp_json_encode( $schema ) . '</script>';
}

/**
 * Article schema for single posts.
 */
function blackcat_blog_article_schema() {
	if ( ! is_single() ) {
		return;
	}

	$author_id = get_post_field( 'post_author', get_the_ID() );
	$schema    = array(
		'@context'        => 'https://schema.org',
		'@type'           => 'Article',
		'headline'        => wp_strip_all_tags( get_the_title() ),
		'datePublished'   => get_the_date( DATE_W3C ),
		'dateModified'    => get_the_modified_date( DATE_W3C ),
		'mainEntityOfPage'=> get_permalink(),
		'author'          => array(
			'@type' => 'Person',
			'name'  => get_the_author_meta( 'display_name', $author_id ),
		),
		'publisher'       => array(
			'@type' => 'Organization',
			'name'  => wp_strip_all_tags( get_bloginfo( 'name' ) ),
		),
	);

	if ( has_post_thumbnail() ) {
		$img = wp_get_attachment_image_src( get_post_thumbnail_id(), 'full' );
		if ( ! empty( $img[0] ) ) {
			$schema['image'] = esc_url_raw( $img[0] );
		}
	}

	echo '<script type="application/ld+json">' . wp_json_encode( $schema ) . '</script>';
}
add_action( 'wp_footer', 'blackcat_blog_article_schema', 5 );

/**
 * Related posts by tags.
 */
function blackcat_blog_get_related_posts( $post_id, $limit = 4 ) {
	$tags = wp_get_post_tags( $post_id, array( 'fields' => 'ids' ) );
	if ( empty( $tags ) ) {
		return new WP_Query();
	}

	return new WP_Query(
		array(
			'post_type'           => 'post',
			'post_status'         => 'publish',
			'posts_per_page'      => absint( $limit ),
			'post__not_in'        => array( absint( $post_id ) ),
			'ignore_sticky_posts' => true,
			'tag__in'             => $tags,
		)
	);
}

/**
 * Get grid column class based on Customizer setting.
 */
function blackcat_blog_get_col_class() {
	$columns = absint( get_theme_mod( 'blackcat_grid_columns_desktop', 4 ) );
	$columns = max( 2, min( 6, $columns ) );
	
	// Handle 5 columns with custom CSS (Bootstrap doesn't support 5 equal cols natively)
	if ( 5 === $columns ) {
		return 'col-6 col-md-2 col-lg-custom-5';
	}
	
	return 'col-6 col-md-' . floor( 12 / $columns );
}

/**
 * Terminal-style comment callback for wp_list_comments().
 */
function blackcat_blog_terminal_comment( $comment, $args, $depth ) {
	$GLOBALS['comment'] = $comment;
	?>
	<li <?php comment_class( 'blackcat-terminal-comment' ); ?> id="comment-<?php comment_ID(); ?>">
		<div class="blackcat-terminal-comment-header">
			<span class="blackcat-terminal-comment-user">[<?php echo esc_html( get_comment_author() ); ?>]</span>
			<span class="blackcat-terminal-comment-date"><?php echo esc_html( get_comment_date( 'Y.m.d H:i' ) ); ?></span>
		</div>
		<div class="blackcat-terminal-comment-body">
			<?php comment_text(); ?>
		</div>
		<?php if ( '0' === $comment->comment_approved ) : ?>
			<p class="blackcat-terminal-comment-awaiting"><?php esc_html_e( 'Awaiting moderation...', BLACKCAT_BLOG_TEXTDOMAIN ); ?></p>
		<?php endif; ?>
		<div class="blackcat-terminal-comment-reply">
			<?php
			comment_reply_link(
				array_merge(
					$args,
					array(
						'reply_text' => 'reply →',
						'depth'      => $depth,
						'max_depth'  => $args['max_depth'],
					)
				)
			);
			?>
		</div>
	<?php
}

/**
 * Customizer ad slot helper.
 */
function blackcat_blog_get_ad_code( $slot_key ) {
	$allowed = array( 'header', 'sidebar_1', 'sidebar_2', 'incontent', 'footer' );
	if ( ! in_array( $slot_key, $allowed, true ) ) {
		return '';
	}

	$mod = get_theme_mod( 'blackcat_ads_' . $slot_key, '' );
	if ( empty( $mod ) ) {
		return '';
	}

	// Allow limited HTML (AdSense scripts/ins tags). Still prevents common XSS vectors.
	$allowed_tags = array(
		'a'      => array( 'href' => true, 'rel' => true, 'target' => true, 'class' => true, 'title' => true ),
		'div'    => array( 'class' => true, 'id' => true, 'style' => true ),
		'span'   => array( 'class' => true, 'id' => true, 'style' => true ),
		'ins'    => array( 'class' => true, 'style' => true, 'data-ad-client' => true, 'data-ad-slot' => true, 'data-ad-format' => true, 'data-full-width-responsive' => true ),
		'script' => array( 'src' => true, 'async' => true, 'crossorigin' => true ),
	);

	return wp_kses( $mod, $allowed_tags );
}
