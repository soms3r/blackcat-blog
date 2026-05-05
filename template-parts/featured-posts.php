<?php
/**
 * Featured posts single item template part.
 * Expects $post to be set up by the caller.
 * @package BlackCat_Blog
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
?>
<div class="col-md-4">
	<a href="<?php the_permalink(); ?>" class="text-decoration-none">
	<?php if ( has_post_thumbnail() ) : ?>
		<?php the_post_thumbnail( 'medium', array( 'class' => 'img-fluid rounded mb-2' ) ); ?>
	<?php endif; ?>
	<h5 class="blackcat-title"><?php the_title(); ?></h5>
	</a>
</div>
