<?php
/**
 * Header template.
 *
 * @package BlackCat_Blog
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="pingback" href="<?php bloginfo( 'pingback_url' ); ?>">
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<div class="blackcat-reading-progress" aria-hidden="true"></div>

<header class="blackcat-header" role="banner">
	<div class="blackcat-container py-2">
		<div class="d-flex align-items-center justify-content-between gap-3">

			<a class="blackcat-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>">
				<?php if ( has_custom_logo() ) : ?>
					<span class="blackcat-logo"><?php the_custom_logo(); ?></span>
				<?php else : ?>
					<h1 class="blackcat-site-title"><?php echo esc_html( get_bloginfo( 'name' ) ); ?></h1>
				<?php endif; ?>
			</a>

			<nav class="blackcat-nav d-none d-lg-block" aria-label="<?php esc_attr_e( 'Primary menu', BLACKCAT_BLOG_TEXTDOMAIN ); ?>">
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'primary',
						'container'      => false,
						'menu_class'     => 'nav align-items-center',
						'fallback_cb'    => '__return_false',
						'depth'          => 2,
						'walker'         => new Walker_Nav_Menu(),
					)
				);
				?>
			</nav>

			<div class="d-flex align-items-center gap-2">
				<button class="blackcat-search-toggle" type="button" data-blackcat-toggle="search" aria-label="<?php esc_attr_e( 'Search', BLACKCAT_BLOG_TEXTDOMAIN ); ?>">
					<span aria-hidden="true">🔎</span>
				</button>
			</div>
		</div>

		<div class="blackcat-searchbar mt-2" role="search">
			<?php get_search_form(); ?>
		</div>

		<?php
		$header_ad = blackcat_blog_get_ad_code( 'header' );
		if ( ! empty( $header_ad ) ) :
			?>
			<div class="blackcat-ad blackcat-ad--header mt-3">
				<?php echo $header_ad; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</div>
		<?php endif; ?>
	</div>
</header>

<main id="content" class="blackcat-boxed" role="main">
	<div class="blackcat-container py-4">
