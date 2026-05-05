<?php
/**
 * Sidebar template with sticky TOC and ghost category bar.
 *
 * @package BlackCat_Blog
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<aside class="blackcat-sidebar" aria-label="<?php esc_attr_e( 'Sidebar', BLACKCAT_BLOG_TEXTDOMAIN ); ?>">

	<div class="blackcat-sticky-wrapper" data-blackcat-sticky-wrapper>
		<section class="blackcat-toc-container" data-blackcat-toc>
			<h3 class="widget-title"><?php esc_html_e( 'Contents', BLACKCAT_BLOG_TEXTDOMAIN ); ?></h3>
		</section>

		<div id="sticky-category-bar" data-sticky-category-bar>
			<button class="ghost-bar-toggle" aria-expanded="false" aria-controls="ghost-bar-list">
				<span class="ghost-bar-title">Category</span>
				<span class="ghost-bar-icon" aria-hidden="true">+</span>
			</button>
			<ul class="ghost-bar-list" id="ghost-bar-list" aria-hidden="true">
			</ul>
		</div>
	</div>

	<section class="blackcat-primary-cats" data-blackcat-cats>
		<h3 class="widget-title"><?php esc_html_e( 'Category', BLACKCAT_BLOG_TEXTDOMAIN ); ?></h3>
		<ul>
			<?php
			wp_list_categories(
				array(
					'title_li'     => '',
					'show_count'   => true,
					'hide_empty'   => true,
					'style'        => 'list',
				)
			);
			?>
		</ul>
	</section>

	<div class="blackcat-sidebar__ads">
		<?php
		$ad1 = blackcat_blog_get_ad_code( 'sidebar_1' );
		if ( ! empty( $ad1 ) ) :
			?>
			<div class="blackcat-ad blackcat-ad--sidebar-1">
				<?php echo $ad1; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</div>
		<?php endif; ?>

		<?php
		$ad2 = blackcat_blog_get_ad_code( 'sidebar_2' );
		if ( ! empty( $ad2 ) ) :
			?>
			<div class="blackcat-ad blackcat-ad--sidebar-2">
				<?php echo $ad2; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</div>
		<?php endif; ?>
	</div>

	<?php if ( is_active_sidebar( 'sidebar-1' ) ) : ?>
		<div class="blackcat-sidebar-widgets">
			<?php dynamic_sidebar( 'sidebar-1' ); ?>
		</div>
	<?php endif; ?>
</aside>
