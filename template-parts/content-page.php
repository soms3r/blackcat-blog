<?php
/**
 * Page content template.
 *
 * @package BlackCat_Blog
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<article <?php post_class( 'blackcat-article blackcat-page' ); ?>>
	<?php blackcat_blog_breadcrumbs(); ?>

	<header class="mb-3">
		<div class="blackcat-page-tag">PAGE</div>
		<h1 class="blackcat-title"><span class="blackcat-title__prefix">&gt;</span> <?php the_title(); ?></h1>
		<div class="blackcat-title-line"></div>
	</header>

	<div class="entry-content">
		<?php the_content(); ?>
	</div>
</article>
