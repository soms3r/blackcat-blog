<?php
/**
 * Post card excerpt template with clean no-image fallback.
 *
 * @package BlackCat_Blog
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$permalink = get_permalink();
$title     = get_the_title();
?>
<article <?php post_class( 'blackcat-card' ); ?>>
	<a class="blackcat-thumb" href="<?php echo esc_url( $permalink ); ?>" aria-label="<?php echo esc_attr( $title ); ?>">
		<?php
		if ( has_post_thumbnail() ) {
			the_post_thumbnail(
				'large',
				array(
					'loading' => 'lazy',
					'class'   => 'w-100 h-100 object-fit-cover',
					'alt'     => $title ? esc_attr( $title ) : esc_attr__( 'Post thumbnail', BLACKCAT_BLOG_TEXTDOMAIN ),
				)
			);
		} else {
			// No-image fallback: keep clean, no placeholder image.
			echo '<span class="visually-hidden">' . esc_html__( 'No featured image', BLACKCAT_BLOG_TEXTDOMAIN ) . '</span>';
		}
		?>
	</a>

	<div class="blackcat-card-body">
		<div class="blackcat-meta">
			<span><?php echo esc_html( get_the_date() ); ?></span>
			<span aria-hidden="true"> · </span>
			<span><?php echo esc_html( get_the_author() ); ?></span>
		</div>

		<h3 class="blackcat-title h5">
			<a href="<?php echo esc_url( $permalink ); ?>"><?php echo esc_html( $title ); ?></a>
		</h3>

		<p class="blackcat-excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 22, '…' ) ); ?></p>
	</div>
</article>
