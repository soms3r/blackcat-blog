<?php
/**
 * Single post content.
 *
 * @package BlackCat_Blog
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<article <?php post_class( 'blackcat-article' ); ?>>
	<?php blackcat_blog_breadcrumbs(); ?>

	<header class="mb-3">
		<div class="blackcat-post-tag">POST</div>
		<h1 class="blackcat-title"><span class="blackcat-title__prefix">&gt;</span> <?php the_title(); ?></h1>
		<div class="blackcat-title-line"></div>
		<div class="blackcat-meta">
			<span><?php echo esc_html( get_the_date() ); ?></span>
			<span aria-hidden="true"> · </span>
			<?php
			$cats = get_the_category();
			if ( ! empty( $cats ) ) {
				echo '<span>' . esc_html( $cats[0]->name ) . '</span>';
			}
			?>
		</div>
	</header>

	<?php if ( has_post_thumbnail() ) : ?>
		<div class="mb-3">
			<?php
			the_post_thumbnail(
				'large',
				array(
					'loading' => 'lazy',
					'class'   => 'img-fluid',
					'alt'     => esc_attr( get_the_title() ),
				)
			);
			?>
		</div>
	<?php endif; ?>

	<div class="entry-content">
		<?php
		the_content();

		$incontent_ad = blackcat_blog_get_ad_code( 'incontent' );
		if ( ! empty( $incontent_ad ) ) {
			echo '<div class="blackcat-ad blackcat-ad--incontent">' . $incontent_ad . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		}
		?>
	</div>

	<footer class="mt-4">
		<div class="d-flex flex-wrap gap-2 align-items-center">
			<span class="blackcat-meta"><?php esc_html_e( 'Share:', BLACKCAT_BLOG_TEXTDOMAIN ); ?></span>
			<?php
			$url   = urlencode( get_permalink() );
			$title = urlencode( html_entity_decode( get_the_title(), ENT_QUOTES, 'UTF-8' ) );
			?>
			<a class="blackcat-btn" rel="noopener noreferrer" target="_blank" href="<?php echo esc_url( 'https://www.facebook.com/sharer/sharer.php?u=' . $url ); ?>"><?php esc_html_e( 'Facebook', BLACKCAT_BLOG_TEXTDOMAIN ); ?></a>
			<a class="blackcat-btn" rel="noopener noreferrer" target="_blank" href="<?php echo esc_url( 'https://twitter.com/intent/tweet?url=' . $url . '&text=' . $title ); ?>"><?php esc_html_e( 'X', BLACKCAT_BLOG_TEXTDOMAIN ); ?></a>
			<a class="blackcat-btn" rel="noopener noreferrer" target="_blank" href="<?php echo esc_url( 'https://www.linkedin.com/sharing/share-offsite/?url=' . $url ); ?>"><?php esc_html_e( 'LinkedIn', BLACKCAT_BLOG_TEXTDOMAIN ); ?></a>
		</div>
	</footer>
</article>
