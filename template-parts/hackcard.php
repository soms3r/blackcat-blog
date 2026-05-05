<?php
/**
 * Hackcard template part (reusable card for magazine layout).
 *
 * @package BlackCat_Blog
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div class="blackcat-hackcard">
	<div class="blackcat-hackcard__header">
		<span class="blackcat-hackcard__date"><?php echo esc_html( get_the_date( 'Y.m.d' ) ); ?></span>
		<span class="blackcat-hackcard__author"><?php echo esc_html( get_the_author() ); ?></span>
	</div>
	<a class="blackcat-hackcard__thumb" href="<?php the_permalink(); ?>">
		<?php if ( has_post_thumbnail() ) : ?>
			<?php the_post_thumbnail( 'medium', array( 'loading' => 'lazy', 'class' => 'w-100', 'alt' => esc_attr( get_the_title() ) ) ); ?>
		<?php else : ?>
			<div class="blackcat-hackcard__placeholder">[no-img]</div>
		<?php endif; ?>
	</a>
	<div class="blackcat-hackcard__body">
		<h3 class="blackcat-hackcard__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
		<p class="blackcat-hackcard__excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 15, '…' ) ); ?></p>
		<a class="blackcat-hackcard__link" href="<?php the_permalink(); ?>">read_more →</a>
	</div>
</div>
